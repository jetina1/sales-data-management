@extends('layouts.app')
@section('title', 'New Task')
@section('content')
<h4 class="mb-4">Create Task</h4>
<div class="card stat-card">
    <div class="card-body">
        <form method="POST" action="{{ route('tasks.store') }}">@csrf
            <div class="row g-3">
                <div class="col-12"><label class="form-label">Title *</label><input type="text" name="title" class="form-control" required></div>
                <div class="col-12"><label class="form-label">Description</label><textarea name="description" class="form-control" rows="3"></textarea></div>
                <div class="col-md-4"><label class="form-label">Due Date *</label><input type="date" name="due_date" class="form-control" required></div>
                <div class="col-md-4">
                    <label class="form-label">Priority *</label>
                    <select name="priority" class="form-select" required>
                        @foreach($priorities as $p)<option value="{{ $p->value }}">{{ $p->label() }}</option>@endforeach
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Assign To *</label>
                    <select name="assigned_to" class="form-select" required>
                        @foreach($employees as $e)<option value="{{ $e->id }}">{{ $e->name }} ({{ $e->role->label() }})</option>@endforeach
                    </select>
                </div>
            </div>
            <button type="submit" class="btn btn-primary mt-3">Create Task</button>
        </form>
    </div>
</div>
@endsection
