<?php

namespace App\Repositories\Eloquent;

use App\Models\User;
use Illuminate\Database\Eloquent\Builder;

class UserRepository extends BaseRepository
{
    public function __construct()
    {
        parent::__construct(new User);
    }

    protected function applyFilters($query, array $filters): Builder
    {
        return $query
            ->with([
                'region',
                'zone',
                'district',
                'salesRegistrations' => fn ($q) => $q
                    ->select('id', 'sales_rep_id', 'parent_short_code')
                    ->whereNotNull('parent_short_code'),
            ])
            ->when($filters['search'] ?? null, fn ($q, $s) => $q->where(function ($q) use ($s) {
                $q->where('name', 'like', "%{$s}%")
                    ->orWhere('username', 'like', "%{$s}%")
                    ->orWhere('first_name', 'like', "%{$s}%")
                    ->orWhere('last_name', 'like', "%{$s}%")
                    ->orWhere('email', 'like', "%{$s}%")
                    ->orWhere('phone', 'like', "%{$s}%")
                    ->orWhereHas('salesRegistrations', fn ($r) => $r->where('parent_short_code', 'like', "%{$s}%"));
            }))
            ->when($filters['parent_short_code'] ?? null, fn ($q, $code) => $q->whereHas(
                'salesRegistrations',
                fn ($r) => $r->where('parent_short_code', 'like', "%{$code}%")
            ))
            ->when($filters['role'] ?? null, fn ($q, $r) => $q->where('role', $r))
            ->when($filters['employee_status'] ?? null, fn ($q, $s) => $q->where('employee_status', $s))
            ->when($filters['region_id'] ?? null, fn ($q, $id) => $q->where('region_id', $id))
            ->when($filters['zone_id'] ?? null, fn ($q, $id) => $q->where('zone_id', $id))
            ->when($filters['district_id'] ?? null, fn ($q, $id) => $q->where('district_id', $id));
    }

    public function getPerformanceStats(int $userId): array
    {
        $user = User::withCount([
            'collectedRecords',
            'collectedRecords as approved_count' => fn ($q) => $q->where('status', 'approved'),
            'collectedRecords as rejected_count' => fn ($q) => $q->where('status', 'rejected'),
            'collectedRecords as pending_count' => fn ($q) => $q->whereIn('status', ['pending', 'under_review']),
        ])->findOrFail($userId);

        $total = $user->collected_records_count;
        $approvalRate = $total > 0
            ? round(($user->approved_count / $total) * 100, 1)
            : 0;

        return [
            'total_records' => $total,
            'approved' => $user->approved_count,
            'rejected' => $user->rejected_count,
            'pending' => $user->pending_count,
            'approval_rate' => $approvalRate,
        ];
    }
}
