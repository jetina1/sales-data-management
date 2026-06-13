@extends('layouts.app')
@section('title', 'Search')
@section('content')
<h4 class="mb-4">Global Search</h4>
<form class="mb-4">
    <div class="input-group">
        <input type="text" name="q" class="form-control form-control-lg" placeholder="Search records, employees..." value="{{ $query }}" autofocus>
        <button class="btn btn-primary">Search</button>
    </div>
</form>
@if(strlen($query) >= 2)
<div class="card stat-card">
    <div class="list-group list-group-flush">
        @forelse($results as $result)
        <div class="list-group-item">
            @if($result['type'] === 'record')
            <span class="badge bg-primary me-2">Record</span>
            <a href="{{ route('records.show', $result['item']) }}">{{ $result['item']->full_name }}</a>
            <small class="text-muted"> — {{ $result['item']->phone_number }}, {{ $result['item']->region?->name }}</small>
            @else
            <span class="badge bg-info me-2">Employee</span>
            <a href="{{ route('employees.show', $result['item']) }}">{{ $result['item']->name }}</a>
            <small class="text-muted"> — {{ $result['item']->email }}</small>
            @endif
        </div>
        @empty
        <div class="list-group-item text-muted">No results for "{{ $query }}"</div>
        @endforelse
    </div>
</div>
@endif
@endsection
