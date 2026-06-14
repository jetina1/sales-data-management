<?php

namespace App\Services;

use App\Enums\DataEntryQueueStatus;
use App\Enums\UserRole;
use App\Models\DataEntryQueueItem;
use App\Models\SalesRegistration;
use App\Models\User;

class AgentShortCodeService
{
    public function min(): int
    {
        return (int) config('fdcms.short_code.min', 405900);
    }

    public function max(): int
    {
        return (int) config('fdcms.short_code.max', 405924);
    }

    public function lowThreshold(): int
    {
        return (int) config('fdcms.short_code.low_quota_threshold', 10);
    }

    public function isInRange(string $code): bool
    {
        $code = trim($code);

        if ($code === '' || ! ctype_digit($code)) {
            return false;
        }

        $numeric = (int) $code;

        return $numeric >= $this->min() && $numeric <= $this->max();
    }

    public function totalQuota(): int
    {
        return $this->max() - $this->min() + 1;
    }

    /** @return list<string> */
    public function usedCodes(?int $ignoreRegistrationId = null): array
    {
        $min = (string) $this->min();
        $max = (string) $this->max();

        $fromRegistrations = SalesRegistration::query()
            ->whereNotNull('cbe_short_code')
            ->whereBetween('cbe_short_code', [$min, $max])
            ->when($ignoreRegistrationId, fn ($query, $id) => $query->where('id', '!=', $id))
            ->pluck('cbe_short_code');

        $fromQueue = DataEntryQueueItem::query()
            ->where('status', DataEntryQueueStatus::Submitted)
            ->whereNotNull('external_reference')
            ->whereBetween('external_reference', [$min, $max])
            ->when($ignoreRegistrationId, function ($query, $registrationId) {
                $query->where(function ($inner) use ($registrationId) {
                    $inner->whereNull('sales_registration_id')
                        ->orWhere('sales_registration_id', '!=', $registrationId);
                });
            })
            ->pluck('external_reference');

        return $fromRegistrations
            ->merge($fromQueue)
            ->map(fn ($code) => trim((string) $code))
            ->filter()
            ->unique()
            ->values()
            ->all();
    }

    public function usedCount(?int $ignoreRegistrationId = null): int
    {
        return count($this->usedCodes($ignoreRegistrationId));
    }

    public function availableCount(?int $ignoreRegistrationId = null): int
    {
        return max(0, $this->totalQuota() - $this->usedCount($ignoreRegistrationId));
    }

    public function isLowQuota(?int $ignoreRegistrationId = null): bool
    {
        return $this->availableCount($ignoreRegistrationId) < $this->lowThreshold();
    }

    public function nextAvailable(?int $ignoreRegistrationId = null): ?string
    {
        $used = array_flip($this->usedCodes($ignoreRegistrationId));

        for ($code = $this->min(); $code <= $this->max(); $code++) {
            $value = (string) $code;

            if (! isset($used[$value])) {
                return $value;
            }
        }

        return null;
    }

    public function rangeMessage(): string
    {
        return "Operator ID must be between {$this->min()} and {$this->max()}.";
    }

    /** @return array{min:int,max:int,total:int,used:int,available:int,low_quota:bool,threshold:int,range_label:string} */
    public function quotaSummary(?int $ignoreRegistrationId = null): array
    {
        $used = $this->usedCount($ignoreRegistrationId);
        $available = $this->availableCount($ignoreRegistrationId);

        return [
            'min' => $this->min(),
            'max' => $this->max(),
            'total' => $this->totalQuota(),
            'used' => $used,
            'available' => $available,
            'low_quota' => $available < $this->lowThreshold(),
            'threshold' => $this->lowThreshold(),
            'range_label' => "{$this->min()} – {$this->max()}",
        ];
    }

    public function notifyAdminsIfQuotaCrossedLowThreshold(int $availableBefore, NotificationService $notificationService): bool
    {
        $availableAfter = $this->availableCount();

        if ($availableAfter >= $this->lowThreshold() || $availableBefore < $this->lowThreshold()) {
            return false;
        }

        $admins = User::query()
            ->where('role', UserRole::Admin)
            ->get();

        $quota = $this->quotaSummary();

        foreach ($admins as $admin) {
            $notificationService->notifyShortCodeQuotaLow($admin, $availableAfter, $quota);
        }

        return true;
    }

    public function lowQuotaWarningMessage(?array $quota = null): string
    {
        $quota ??= $this->quotaSummary();

        return "CBE short code quota is running low: only {$quota['available']} of {$quota['total']} codes remain ({$quota['range_label']}). Request a new quota from CBE.";
    }
}
