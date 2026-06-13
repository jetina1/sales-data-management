@extends('layouts.app')
@section('title', 'Tasks')
@section('content')
<div class="d-flex justify-content-between mb-4">
    <h4>Tasks</h4>
    @can('create', App\Models\Task::class)
    <a href="{{ route('tasks.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg"></i> New Task</a>
    @endcan
</div>
<div class="card stat-card">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead class="table-light">
                <tr><th>Title</th><th>Assignee</th><th>Due</th><th>Priority</th><th>Status</th><th></th></tr>
            </thead>
            <tbody>
                @forelse($tasks as $t)
                <tr>
                    <td>{{ $t->title }}</td>
                    <td>{{ $t->assignee?->name }}</td>
                    <td>{{ $t->due_date->format('M d, Y') }}</td>
                    <td><span class="badge {{ $t->priority->badgeClass() }}">{{ $t->priority->label() }}</span></td>
                    <td><span class="badge {{ $t->status->badgeClass() }}">{{ $t->status->label() }}</span></td>
                    <td><a href="{{ route('tasks.show', $t) }}" class="btn btn-sm btn-outline-primary">View</a></td>
                </tr>
                @empty
                <tr><td colspan="6" class="text-center text-muted py-4">No tasks</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="card-footer">{{ $tasks->links() }}</div>
</div>
@endsection
