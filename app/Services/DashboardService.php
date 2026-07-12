<?php

namespace App\Services;

use App\Enums\EmployeeStatus;
use App\Enums\RecordStatus;
use App\Enums\RegistrationType;
use App\Enums\UserRole;
use App\Models\FieldRecord;
use App\Models\SalesRegistration;
use App\Models\Task;
use App\Models\User;
use App\Repositories\Eloquent\FieldRecordRepository;
use App\Support\DbDate;
use Illuminate\Support\Collection;

class DashboardService
{
    public function __construct(
        protected FieldRecordRepository $recordRepository,
    ) {}

    public function getStats(?int $collectorId = null): array
    {
        $recordQuery = FieldRecord::query();
        if ($collectorId) {
            $recordQuery->where('collector_id', $collectorId);
        }

        $statusCounts = (clone $recordQuery)
            ->selectRaw('status, COUNT(*) as count')
            ->groupBy('status')
            ->pluck('count', 'status');

        return [
            'total_users' => User::query()->count(),
            'total_employees' => User::query()->where('employee_status', EmployeeStatus::Active)->count(),
            'registered_agents' => SalesRegistration::query()->where('type', RegistrationType::Agent)->count(),
            'total_records' => (clone $recordQuery)->count(),
            'pending_approvals' => $statusCounts[RecordStatus::Pending->value] ?? 0
                + ($statusCounts[RecordStatus::UnderReview->value] ?? 0),
            'approved_records' => $statusCounts[RecordStatus::Approved->value] ?? 0,
            'rejected_records' => $statusCounts[RecordStatus::Rejected->value] ?? 0,
            'district_counts' => $this->getDistrictCounts(),
            'daily_submissions' => $this->recordRepository->dailySubmissions(),
            'monthly_stats' => $this->getMonthlyStats($collectorId),
            'top_collectors' => $this->recordRepository->topCollectors(),
            'records_by_district' => $this->getRecordsByDistrict($collectorId),
            'pending_tasks' => $collectorId
                ? Task::where('assigned_to', $collectorId)->where('status', 'pending')->count()
                : Task::where('status', 'pending')->count(),
        ];
    }

    protected function getMonthlyStats(?int $collectorId = null): Collection
    {
        $year = DbDate::year('created_at');
        $month = DbDate::month('created_at');

        $query = FieldRecord::query()
            ->selectRaw("{$year} as year, {$month} as month, COUNT(*) as count")
            ->where('created_at', '>=', now()->subMonths(12));

        if ($collectorId) {
            $query->where('collector_id', $collectorId);
        }

        return $query->groupBy('year', 'month')
            ->orderBy('year')
            ->orderBy('month')
            ->get();
    }

    protected function getRecordsByDistrict(?int $collectorId = null): Collection
    {
        $query = FieldRecord::query()
            ->join('districts', 'field_records.district_id', '=', 'districts.id')
            ->selectRaw('districts.name, COUNT(*) as count')
            ->groupBy('districts.id', 'districts.name')
            ->orderByDesc('count')
            ->limit(10);

        if ($collectorId) {
            $query->where('field_records.collector_id', $collectorId);
        }

        return $query->get();
    }

    protected function getDistrictCounts(): Collection
    {
        return \App\Models\District::query()
            ->selectRaw('districts.name, COUNT(sales_registrations.id) as count')
            ->leftJoin('sales_registrations', function ($join) {
                $join->on('sales_registrations.district', '=', 'districts.id')
                    ->where('sales_registrations.type', RegistrationType::Agent->value);
            })
            ->groupBy('districts.id', 'districts.name')
            ->orderByDesc('count')
            ->limit(10)
            ->get();
    }
}
