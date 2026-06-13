@extends('layouts.app')
@section('title', 'Submit Documents')
@section('content')
<div class="mb-4">
    <h4 class="mb-1">Submit Documents for Data Entry</h4>
    <p class="text-muted small mb-0">Upload merchant paperwork collected in the field. Admin will assign documents to data entry officers.</p>
</div>
<div class="card stat-card">
    <div class="card-body">
        @if($errors->any())<div class="alert alert-danger">@foreach($errors->all() as $e)<div>{{ $e }}</div>@endforeach</div>@endif
        <form method="POST" action="{{ route('entry-queue.store') }}" enctype="multipart/form-data">@csrf
            <div class="mb-3">
                <label class="form-label">Title *</label>
                <input name="title" class="form-control" value="{{ old('title') }}" placeholder="e.g. TIN certificate — Bole Trading" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Linked merchant (optional)</label>
                <select name="merchant_id" class="form-select">
                    <option value="">Not linked</option>
                    @foreach($merchants as $m)
                    <option value="{{ $m->id }}" @selected(old('merchant_id') == $m->id)>{{ $m->application_id }} — {{ $m->registered_trade_name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="mb-3">
                <label class="form-label">Description</label>
                <textarea name="description" class="form-control" rows="2">{{ old('description') }}</textarea>
            </div>
            <div class="mb-3">
                <label class="form-label">Document file *</label>
                <input type="file" name="file" class="form-control" accept=".pdf,.jpg,.jpeg,.png,.doc,.docx" required>
            </div>
            <button type="submit" class="btn btn-primary">Submit to queue</button>
            <a href="{{ route('entry-queue.index') }}" class="btn btn-light">My submissions</a>
        </form>
    </div>
</div>
@endsection
