<?php

namespace App\Services;

use App\Enums\AgentRegistrationScope;
use App\Enums\DataEntryQueueStatus;
use App\Enums\EmployeeStatus;
use App\Enums\RegistrationType;
use App\Enums\SalesRegistrationStatus;
use App\Enums\UserRole;
use App\Models\DataEntryQueueItem;
use App\Models\SalesRegistration;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

class DataEntryQueueService
{
    /** @var array{min:int,max:int,total:int,used:int,available:int,low_quota:bool,threshold:int,range_label:string}|null */
    protected ?array $lastQuotaWarning = null;

    protected ?DataEntryQueueItem $lastLinkedMerchantQueueItem = null;

    public function __construct(
        protected NotificationService $notificationService,
        protected AgentShortCodeService $shortCodeService,
    ) {}
    public function generateReferenceCode(): string
    {
        $year = now()->format('Y');
        $last = DataEntryQueueItem::withTrashed()
            ->where('reference_code', 'like', "DE-{$year}-%")
            ->orderByDesc('id')
            ->value('reference_code');

        $sequence = 1;
        if ($last && preg_match('/DE-\d{4}-(\d+)/', $last, $matches)) {
            $sequence = (int) $matches[1] + 1;
        }

        return sprintf('DE-%s-%05d', $year, $sequence);
    }

    public function create(array $data, UploadedFile $file, User $creator): DataEntryQueueItem
    {
        $path = $file->store('data-entry-queue', 'public');

        $isCollectorSubmission = $creator->isFieldCollector();

        return DataEntryQueueItem::create([
            'reference_code' => $this->generateReferenceCode(),
            'title' => $data['title'],
            'description' => $data['description'] ?? null,
            'file_name' => $file->getClientOriginalName(),
            'file_path' => $path,
            'mime_type' => $file->getMimeType(),
            'file_size' => $file->getSize(),
            'status' => DataEntryQueueStatus::Todo,
            'merchant_id' => $data['merchant_id'] ?? null,
            'collector_id' => $isCollectorSubmission ? $creator->id : null,
            'assigned_to' => $isCollectorSubmission ? null : ($data['assigned_to'] ?? null),
            'assigned_by' => (! $isCollectorSubmission && isset($data['assigned_to'])) ? $creator->id : null,
            'created_by' => $creator->id,
        ]);
    }

    public function transition(DataEntryQueueItem $item, DataEntryQueueStatus $status, User $user, ?array $meta = null): DataEntryQueueItem
    {
        return DB::transaction(function () use ($item, $status, $user, $meta) {
            $item = DataEntryQueueItem::query()->lockForUpdate()->findOrFail($item->id);

            if ($status === DataEntryQueueStatus::Doing) {
                $this->assertCanStart($item, $user);
                $updates = [
                    'status' => DataEntryQueueStatus::Doing,
                    'started_at' => now(),
                ];
                if ($user->hasRole(UserRole::Admin, UserRole::Supervisor) && ! $item->assigned_to) {
                    $updates['assigned_to'] = $user->id;
                    $updates['assigned_by'] = $item->assigned_by ?? $user->id;
                }
                $item->update($updates);
            } elseif ($status === DataEntryQueueStatus::Submitted) {
                $this->assertCanSubmit($item, $user);
                $shortCode = trim((string) ($meta['external_reference'] ?? ''));
                if ($shortCode === '') {
                    throw new InvalidArgumentException('Operator ID is required when marking submitted.');
                }
                $availableBefore = $this->shortCodeService->availableCount($item->sales_registration_id);
                $item->update([
                    'status' => DataEntryQueueStatus::Submitted,
                    'external_reference' => $shortCode,
                    'notes' => $meta['notes'] ?? $item->notes,
                    'submitted_at' => now(),
                ]);
                $this->syncRegistrationAfterSubmit($item, $shortCode);
                $this->shortCodeService->notifyAdminsIfQuotaCrossedLowThreshold(
                    $availableBefore,
                    $this->notificationService,
                );
                if ($this->shortCodeService->isLowQuota()) {
                    $this->lastQuotaWarning = $this->shortCodeService->quotaSummary();
                }
            } elseif ($status === DataEntryQueueStatus::Invalid) {
                $this->assertCanMarkInvalid($item, $user);
                $reason = trim((string) ($meta['invalid_reason'] ?? ''));
                if ($reason === '') {
                    throw new InvalidArgumentException('A reason is required when marking invalid.');
                }
                $item->update([
                    'status' => DataEntryQueueStatus::Invalid,
                    'invalid_reason' => $reason,
                    'invalidated_at' => now(),
                    'invalidated_by' => $user->id,
                    'sales_notified_at' => null,
                ]);
                $this->syncRegistrationAfterInvalid($item, $reason);
            } elseif ($status === DataEntryQueueStatus::Todo) {
                $this->assertCanRelease($item, $user);
                $item->update([
                    'status' => DataEntryQueueStatus::Todo,
                    'started_at' => null,
                ]);
            } else {
                throw new InvalidArgumentException('Invalid status transition.');
            }

            return $item->fresh()->load(['merchant', 'assignee', 'assigner']);
        });
    }

    public function statsForUser(User $user): array
    {
        $base = DataEntryQueueItem::query()->registrationSubmissions();

        if ($user->isDataEntryOfficer()) {
            $base->where('assigned_to', $user->id);
        } elseif ($user->isFieldCollector()) {
            $base->where('collector_id', $user->id);
        }

        $today = now()->toDateString();

        return [
            'todo' => (clone $base)->where('status', DataEntryQueueStatus::Todo)->count(),
            'doing' => (clone $base)->where('status', DataEntryQueueStatus::Doing)->count(),
            'submitted' => (clone $base)->where('status', DataEntryQueueStatus::Submitted)->count(),
            'invalid' => (clone $base)->where('status', DataEntryQueueStatus::Invalid)->count(),
            'invalid_awaiting_notify' => (clone $base)
                ->where('status', DataEntryQueueStatus::Invalid)
                ->whereNull('sales_notified_at')
                ->count(),
            'unassigned' => (clone $base)
                ->where('status', DataEntryQueueStatus::Todo)
                ->whereNull('assigned_to')
                ->count(),
            'submitted_today' => (clone $base)
                ->where('status', DataEntryQueueStatus::Submitted)
                ->whereDate('submitted_at', $today)
                ->count(),
            'submitted_this_week' => (clone $base)
                ->where('status', DataEntryQueueStatus::Submitted)
                ->where('submitted_at', '>=', now()->startOfWeek())
                ->count(),
            'short_code_quota' => $this->shortCodeService->quotaSummary(),
        ];
    }

    /** @return array{min:int,max:int,total:int,used:int,available:int,low_quota:bool,threshold:int,range_label:string} */
    public function shortCodeQuotaSummary(): array
    {
        return $this->shortCodeService->quotaSummary();
    }

    public function shortCodeLowQuotaWarningMessage(): ?string
    {
        if (! $this->shortCodeService->isLowQuota()) {
            return null;
        }

        return $this->shortCodeService->lowQuotaWarningMessage();
    }

    /** @return array{min:int,max:int,total:int,used:int,available:int,low_quota:bool,threshold:int,range_label:string}|null */
    public function consumeQuotaWarning(): ?array
    {
        $warning = $this->lastQuotaWarning;
        $this->lastQuotaWarning = null;

        return $warning;
    }

    public function consumeLinkedMerchantNotice(): ?string
    {
        $item = $this->lastLinkedMerchantQueueItem?->loadMissing('salesRegistration');
        $this->lastLinkedMerchantQueueItem = null;

        if (! $item?->salesRegistration) {
            return null;
        }

        return sprintf(
            'Agent submitted — linked merchant %s is now in your queue.',
            $item->salesRegistration->reference_code,
        );
    }

    /**
     * @param  array<int>|null  $itemIds
     * @return array{distributed: int, officers: int}
     */
    public function distributePending(User $admin, ?array $itemIds = null): array
    {
        $officers = User::query()
            ->where('role', UserRole::DataEntryOfficer)
            ->where('employee_status', EmployeeStatus::Active)
            ->orderBy('id')
            ->get();

        if ($officers->isEmpty()) {
            throw new InvalidArgumentException('No active data entry officers to assign documents to.');
        }

        $items = DataEntryQueueItem::query()
            ->registrationSubmissions()
            ->where('status', DataEntryQueueStatus::Todo)
            ->whereNull('assigned_to')
            ->when($itemIds, fn ($q) => $q->whereIn('id', $itemIds))
            ->orderBy('id')
            ->get();

        if ($items->isEmpty()) {
            return ['distributed' => 0, 'officers' => $officers->count()];
        }

        DB::transaction(function () use ($items, $officers, $admin) {
            foreach ($items as $index => $item) {
                $officer = $officers[$index % $officers->count()];
                $item->update([
                    'assigned_to' => $officer->id,
                    'assigned_by' => $admin->id,
                ]);
            }
        });

        return [
            'distributed' => $items->count(),
            'officers' => $officers->count(),
        ];
    }

    public function assignTo(User $admin, DataEntryQueueItem $item, int $officerId): DataEntryQueueItem
    {
        if (! $item->collector_id) {
            throw new InvalidArgumentException('Only sales registration submissions can be distributed to data entry officers.');
        }

        if (! $item->sales_registration_id) {
            throw new InvalidArgumentException('Only registrations submitted through the sales form can be distributed.');
        }

        if ($item->assigned_to) {
            throw new InvalidArgumentException('This document is already assigned to a data entry officer.');
        }

        $officer = User::findOrFail($officerId);
        if ($officer->role !== UserRole::DataEntryOfficer) {
            throw new InvalidArgumentException('Assignee must be a data entry officer.');
        }

        $item->update([
            'assigned_to' => $officer->id,
            'assigned_by' => $admin->id,
        ]);

        return $item->fresh()->load(['merchant', 'assignee', 'creator']);
    }

    public function releaseAssignment(User $admin, DataEntryQueueItem $item): DataEntryQueueItem
    {
        if ($item->status !== DataEntryQueueStatus::Todo) {
            throw new InvalidArgumentException('Only items still in To Do can be returned to the collected queue.');
        }

        if (! $item->assigned_to) {
            throw new InvalidArgumentException('This document is not currently assigned.');
        }

        $item->update([
            'assigned_to' => null,
            'assigned_by' => null,
        ]);

        return $item->fresh()->load(['merchant', 'assignee', 'creator']);
    }

    public function unassignedCount(): int
    {
        return DataEntryQueueItem::query()
            ->registrationSubmissions()
            ->where('status', DataEntryQueueStatus::Todo)
            ->whereNull('assigned_to')
            ->count();
    }

    public function workforceTracking(): array
    {
        $summary = [
            'total_collected' => DataEntryQueueItem::registrationSubmissions()->count(),
            'awaiting_assignment' => DataEntryQueueItem::query()
                ->registrationSubmissions()
                ->where('status', DataEntryQueueStatus::Todo)
                ->whereNull('assigned_to')
                ->count(),
            'collector_submissions' => DataEntryQueueItem::registrationSubmissions()->count(),
            'in_progress' => DataEntryQueueItem::registrationSubmissions()->where('status', DataEntryQueueStatus::Doing)->count(),
            'entered' => DataEntryQueueItem::registrationSubmissions()->where('status', DataEntryQueueStatus::Submitted)->count(),
            'invalid' => DataEntryQueueItem::registrationSubmissions()->where('status', DataEntryQueueStatus::Invalid)->count(),
            'invalid_awaiting_notify' => DataEntryQueueItem::registrationSubmissions()
                ->where('status', DataEntryQueueStatus::Invalid)
                ->whereNull('sales_notified_at')
                ->count(),
            'invalid_notified' => DataEntryQueueItem::registrationSubmissions()
                ->where('status', DataEntryQueueStatus::Invalid)
                ->whereNotNull('sales_notified_at')
                ->count(),
            'entered_today' => DataEntryQueueItem::query()
                ->registrationSubmissions()
                ->where('status', DataEntryQueueStatus::Submitted)
                ->whereDate('submitted_at', now()->toDateString())
                ->count(),
        ];

        $collectors = User::query()
            ->where('role', UserRole::FieldCollector)
            ->where('employee_status', EmployeeStatus::Active)
            ->orderBy('name')
            ->get()
            ->map(fn (User $user) => $this->collectorMetrics($user));

        $officers = User::query()
            ->where('role', UserRole::DataEntryOfficer)
            ->where('employee_status', EmployeeStatus::Active)
            ->orderBy('name')
            ->get()
            ->map(fn (User $user) => $this->officerMetrics($user));

        return [
            'summary' => $summary,
            'collectors' => $collectors,
            'officers' => $officers,
            'invalid_items' => DataEntryQueueItem::query()
                ->registrationSubmissions()
                ->with(['salesRegistration.salesRep', 'invalidatedBy'])
                ->where('status', DataEntryQueueStatus::Invalid)
                ->latest('invalidated_at')
                ->limit(10)
                ->get(),
        ];
    }

    protected function collectorMetrics(User $collector): array
    {
        $base = DataEntryQueueItem::registrationSubmissions()->where('collector_id', $collector->id);

        return [
            'id' => $collector->id,
            'name' => $collector->name,
            'email' => $collector->email,
            'collected' => (clone $base)->count(),
            'awaiting_entry' => (clone $base)
                ->where('status', DataEntryQueueStatus::Todo)
                ->count(),
            'in_progress' => (clone $base)->where('status', DataEntryQueueStatus::Doing)->count(),
            'entered' => (clone $base)->where('status', DataEntryQueueStatus::Submitted)->count(),
        ];
    }

    protected function officerMetrics(User $officer): array
    {
        $base = DataEntryQueueItem::registrationSubmissions()->where('assigned_to', $officer->id);

        return [
            'id' => $officer->id,
            'name' => $officer->name,
            'email' => $officer->email,
            'assigned' => (clone $base)->count(),
            'todo' => (clone $base)->where('status', DataEntryQueueStatus::Todo)->count(),
            'in_progress' => (clone $base)->where('status', DataEntryQueueStatus::Doing)->count(),
            'entered' => (clone $base)->where('status', DataEntryQueueStatus::Submitted)->count(),
            'entered_today' => (clone $base)
                ->where('status', DataEntryQueueStatus::Submitted)
                ->whereDate('submitted_at', now()->toDateString())
                ->count(),
        ];
    }

    public function activeDataEntryOfficers(): Collection
    {
        return User::query()
            ->where('role', UserRole::DataEntryOfficer)
            ->where('employee_status', EmployeeStatus::Active)
            ->orderBy('name')
            ->get(['id', 'name', 'email']);
    }

    protected function assertCanStart(DataEntryQueueItem $item, User $user): void
    {
        if ($item->status !== DataEntryQueueStatus::Todo) {
            throw new InvalidArgumentException('Only items in To Do can be started.');
        }

        if ($user->isDataEntryOfficer()) {
            if ($item->assigned_to !== $user->id) {
                throw new InvalidArgumentException('This document is not assigned to you. An admin must distribute it to your officer ID first.');
            }

            return;
        }

        if ($item->assigned_to && $item->assigned_to !== $user->id) {
            throw new InvalidArgumentException('This document is assigned to another officer.');
        }
    }

    protected function assertCanSubmit(DataEntryQueueItem $item, User $user): void
    {
        if ($item->status !== DataEntryQueueStatus::Doing) {
            throw new InvalidArgumentException('Only in-progress items can be marked submitted.');
        }

        if ($item->assigned_to !== $user->id && ! $user->hasRole(\App\Enums\UserRole::Admin, \App\Enums\UserRole::Supervisor)) {
            throw new InvalidArgumentException('You can only submit documents assigned to you.');
        }
    }

    public function notifySalesOfInvalid(DataEntryQueueItem $item, User $admin): DataEntryQueueItem
    {
        if ($item->status !== DataEntryQueueStatus::Invalid) {
            throw new InvalidArgumentException('Only invalid items can be sent back to sales.');
        }

        if ($item->sales_notified_at) {
            throw new InvalidArgumentException('Sales has already been notified for this item.');
        }

        $registration = $item->salesRegistration;
        if (! $registration) {
            throw new InvalidArgumentException('This queue item is not linked to a sales registration.');
        }

        $salesRep = $registration->salesRep;
        if (! $salesRep) {
            throw new InvalidArgumentException('No sales representative is linked to this registration.');
        }

        $reason = $registration->return_reason ?: $item->invalid_reason ?: 'Correction required.';
        $this->notificationService->notifyRegistrationReturned(
            $salesRep,
            $registration->reference_code,
            $registration->organization_name,
            $registration->id,
            $reason,
        );

        $item->update(['sales_notified_at' => now()]);

        return $item->fresh()->load(['salesRegistration.salesRep', 'invalidatedBy']);
    }

    protected function assertCanMarkInvalid(DataEntryQueueItem $item, User $user): void
    {
        if ($item->status !== DataEntryQueueStatus::Doing) {
            throw new InvalidArgumentException('Only in-progress items can be marked invalid.');
        }

        if ($item->assigned_to !== $user->id) {
            throw new InvalidArgumentException('You can only mark documents assigned to you as invalid.');
        }
    }

    protected function assertCanRelease(DataEntryQueueItem $item, User $user): void
    {
        if ($item->status !== DataEntryQueueStatus::Doing) {
            throw new InvalidArgumentException('Only in-progress items can be moved back to To Do.');
        }

        if ($item->assigned_to !== $user->id && ! $user->hasRole(\App\Enums\UserRole::Admin, \App\Enums\UserRole::Supervisor)) {
            throw new InvalidArgumentException('You can only release documents assigned to you.');
        }
    }

    protected function syncRegistrationAfterSubmit(DataEntryQueueItem $item, string $shortCode): void
    {
        if (! $item->sales_registration_id) {
            return;
        }

        /** @var SalesRegistration|null $registration */
        $registration = SalesRegistration::query()->find($item->sales_registration_id);

        if (! $registration) {
            return;
        }

        $updates = [
            'cbe_short_code' => $shortCode,
            'status' => SalesRegistrationStatus::Completed,
        ];

        if ($registration->type === RegistrationType::Agent) {
            $updates['parent_short_code'] = $shortCode;
        } else {
            $updates['agent_code'] = $shortCode;
        }

        $registration->update($updates);

        if ($registration->type === RegistrationType::Agent
            && $registration->registration_scope === AgentRegistrationScope::AgentAndMerchant) {
            $this->lastLinkedMerchantQueueItem = app(SalesRegistrationService::class)
                ->enqueueLinkedMerchantFromAgent($registration->fresh(['documents']), $shortCode, $item);
        }
    }

    protected function syncRegistrationAfterInvalid(DataEntryQueueItem $item, string $reason): void
    {
        if (! $item->sales_registration_id) {
            return;
        }

        /** @var SalesRegistration|null $registration */
        $registration = SalesRegistration::query()->find($item->sales_registration_id);

        if (! $registration) {
            return;
        }

        $registration->update([
            'status' => SalesRegistrationStatus::ReturnedForCorrection,
            'return_reason' => $reason,
            'returned_at' => now(),
        ]);
    }
}
