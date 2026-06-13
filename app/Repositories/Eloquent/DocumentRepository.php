<?php

namespace App\Repositories\Eloquent;

use App\Models\Document;
use Illuminate\Database\Eloquent\Builder;

class DocumentRepository extends BaseRepository
{
    public function __construct()
    {
        parent::__construct(new Document);
    }

    protected function applyFilters($query, array $filters): Builder
    {
        return $query
            ->with(['region', 'district', 'uploader'])
            ->when($filters['search'] ?? null, fn ($q, $s) => $q->where(function ($q) use ($s) {
                $q->where('title', 'like', "%{$s}%")
                    ->orWhere('file_name', 'like', "%{$s}%");
            }))
            ->when($filters['region_id'] ?? null, fn ($q, $id) => $q->where('region_id', $id))
            ->when($filters['district_id'] ?? null, fn ($q, $id) => $q->where('district_id', $id));
    }
}
