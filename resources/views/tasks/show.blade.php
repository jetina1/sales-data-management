@extends('layouts.app')
@section('title', $task->title)
@section('content')
<div class="card stat-card">
    <div class="card-body">
        <h4>{{ $task->title }}</h4>
        <p class="text-muted">{{ $task->description }}</p>
        <div class="row mt-3">
            <div class="col-md-3"><strong>Assignee:</strong> {{ $task->assignee?->name }}</div>
            <div class="col-md-3"><strong>Due:</strong> {{ $task->due_date->format('M d, Y') }}</div>
            <div class="col-md-3"><span class="badge {{ $task->priority->badgeClass() }}">{{ $task->priority->label() }}</span></div>
            <div class="col-md-3"><span class="badge {{ $task->status->badgeClass() }}">{{ $task->status->label() }}</span></div>
        </div>
        @can('update', $task)
        <form method="POST" action="{{ route('tasks.status', $task) }}" class="mt-4 d-flex gap-2">@csrf @method('PATCH')
            <select name="status" class="form-select form-select-sm" style="max-width:200px">
                @foreach(\App\Enums\TaskStatus::cases() as $s)
                <option value="{{ $s->value }}" @selected($task->status === $s)>{{ $s->label() }}</option>
                @endforeach
            </select>
            <button class="btn btn-sm btn-primary">Update Status</button>
        </form>
        @endcan
    </div>
</div>
@endsection
