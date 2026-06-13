@extends('layouts.app')
@section('title', 'Assign Document')
@section('content')
<h4 class="mb-4">Upload document for data entry</h4>
<p class="text-muted small">Admin direct upload — optionally assign to a specific officer immediately.</p>
<div class="card stat-card">
    <div class="card-body">
        @if($errors->any())<div class="alert alert-danger">@foreach($errors->all() as $e)<div>{{ $e }}</div>@endforeach</div>@endif
        <form method="POST" action="{{ route('entry-queue.store') }}" enctype="multipart/form-data">@csrf
            <div class="mb-3">
                <label class="form-label">Title *</label>
                <input name="title" class="form-control" value="{{ old('title') }}" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Description</label>
                <textarea name="description" class="form-control" rows="2">{{ old('description') }}</textarea>
            </div>
            <div class="mb-3">
                <label class="form-label">Assign to officer</label>
                <select name="assigned_to" class="form-select">
                    <option value="">Unassigned (any officer can pick up)</option>
                    @foreach($assignees as $u)
                    <option value="{{ $u->id }}" @selected(old('assigned_to') == $u->id)>{{ $u->name }} ({{ $u->email }})</option>
                    @endforeach
                </select>
            </div>
            <div class="mb-3">
                <label class="form-label">Document file *</label>
                <input type="file" name="file" class="form-control" accept=".pdf,.jpg,.jpeg,.png,.doc,.docx" required>
            </div>
            <button type="submit" class="btn btn-primary">Add to queue</button>
            <a href="{{ route('entry-queue.index') }}" class="btn btn-light">Cancel</a>
        </form>
    </div>
</div>
@endsection
