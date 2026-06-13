<?php

namespace App\Repositories\Eloquent;

use App\Models\Task;
use Illuminate\Database\Eloquent\Builder;

class TaskRepository extends BaseRepository
{
    public function __construct()
    {
        parent::__construct(new Task);
    }

    protected function applyFilters($query, array $filters): Builder
    {
        return $query
            ->with(['assigner', 'assignee'])
            ->when($filters['status'] ?? null, fn ($q, $s) => $q->where('status', $s))
            ->when($filters['priority'] ?? null, fn ($q, $p) => $q->where('priority', $p))
            ->when($filters['assigned_to'] ?? null, fn ($q, $id) => $q->where('assigned_to', $id))
            ->when($filters['assigned_by'] ?? null, fn ($q, $id) => $q->where('assigned_by', $id))
            ->when($filters['search'] ?? null, fn ($q, $s) => $q->where('title', 'like', "%{$s}%"));
    }
}
