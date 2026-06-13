<?php

namespace App\Repositories\Eloquent;

use App\Models\FieldRecord;
use App\Support\DbDate;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;

class FieldRecordRepository extends BaseRepository
{
    public function __construct()
    {
        parent::__construct(new FieldRecord);
    }

    protected function applyFilters($query, array $filters): Builder
    {
        return $query
            ->with(['collector', 'region', 'zone', 'district', 'kebele', 'verifier'])
            ->when($filters['search'] ?? null, fn ($q, $s) => $q->where(function ($q) use ($s) {
                $q->where('full_name', 'like', "%{$s}%")
                    ->orWhere('phone_number', 'like', "%{$s}%")
                    ->orWhere('address', 'like', "%{$s}%")
                    ->orWhere('category', 'like', "%{$s}%");
            }))
            ->when($filters['status'] ?? null, fn ($q, $s) => $q->where('status', $s))
            ->when($filters['region_id'] ?? null, fn ($q, $id) => $q->where('region_id', $id))
            ->when($filters['zone_id'] ?? null, fn ($q, $id) => $q->where('zone_id', $id))
            ->when($filters['district_id'] ?? null, fn ($q, $id) => $q->where('district_id', $id))
            ->when($filters['collector_id'] ?? null, fn ($q, $id) => $q->where('collector_id', $id))
            ->when($filters['date_from'] ?? null, fn ($q, $d) => $q->whereDate('created_at', '>=', $d))
            ->when($filters['date_to'] ?? null, fn ($q, $d) => $q->whereDate('created_at', '<=', $d))
            ->when($filters['category'] ?? null, fn ($q, $c) => $q->where('category', $c));
    }

    public function isDuplicate(string $phone, string $name, ?int $excludeId = null): bool
    {
        return FieldRecord::query()
            ->where('phone_number', $phone)
            ->where('full_name', $name)
            ->when($excludeId, fn ($q) => $q->where('id', '!=', $excludeId))
            ->exists();
    }

    public function getForExport(array $filters): Collection
    {
        return $this->applyFilters(FieldRecord::query(), $filters)->get();
    }

    public function countByStatus(): Collection
    {
        return FieldRecord::query()
            ->selectRaw('status, COUNT(*) as count')
            ->groupBy('status')
            ->pluck('count', 'status');
    }

    public function countByRegion(): Collection
    {
        return FieldRecord::query()
            ->join('regions', 'field_records.region_id', '=', 'regions.id')
            ->selectRaw('regions.name, COUNT(*) as count')
            ->groupBy('regions.id', 'regions.name')
            ->orderByDesc('count')
            ->get();
    }

    public function dailySubmissions(int $days = 30): Collection
    {
        $date = DbDate::date('created_at');

        return FieldRecord::query()
            ->selectRaw("{$date} as date, COUNT(*) as count")
            ->where('created_at', '>=', now()->subDays($days))
            ->groupBy('date')
            ->orderBy('date')
            ->get();
    }

    public function topCollectors(int $limit = 10): Collection
    {
        return FieldRecord::query()
            ->join('users', 'field_records.collector_id', '=', 'users.id')
            ->selectRaw("users.name, users.id, COUNT(*) as total, SUM(CASE WHEN field_records.status = 'approved' THEN 1 ELSE 0 END) as approved")
            ->groupBy('users.id', 'users.name')
            ->orderByDesc('approved')
            ->limit($limit)
            ->get();
    }
}
