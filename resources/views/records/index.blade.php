@extends('layouts.app')
@section('title', 'Field Records')
@section('content')
<div class="d-flex justify-content-between mb-4">
    <h4>Field Records</h4>
    @can('create', App\Models\FieldRecord::class)
    <a href="{{ route('records.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg"></i> New Record</a>
    @endcan
</div>
<div class="card stat-card mb-3">
    <div class="card-body py-2">
        <form class="row g-2 align-items-end">
            <div class="col-md-2"><input type="text" name="search" class="form-control form-control-sm" placeholder="Search" value="{{ $filters['search'] ?? '' }}"></div>
            <div class="col-md-2">
                <select name="status" class="form-select form-select-sm">
                    <option value="">All Status</option>
                    @foreach($statuses as $s)
                    <option value="{{ $s->value }}" @selected(($filters['status'] ?? '') == $s->value)>{{ $s->label() }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2"><input type="date" name="date_from" class="form-control form-control-sm" value="{{ $filters['date_from'] ?? '' }}"></div>
            <div class="col-md-2"><input type="date" name="date_to" class="form-control form-control-sm" value="{{ $filters['date_to'] ?? '' }}"></div>
            <div class="col-md-1"><button class="btn btn-sm btn-secondary w-100">Filter</button></div>
        </form>
    </div>
</div>
<div class="card stat-card">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead class="table-light">
                <tr><th>Name</th><th>Phone</th><th>Region</th><th>District</th><th>Collector</th><th>Status</th><th>Date</th><th></th></tr>
            </thead>
            <tbody>
                @forelse($records as $r)
                <tr>
                    <td>{{ $r->full_name }}</td>
                    <td>{{ $r->phone_number }}</td>
                    <td>{{ $r->region?->name }}</td>
                    <td>{{ $r->district?->name }}</td>
                    <td>{{ $r->collector?->name }}</td>
                    <td><span class="badge {{ $r->status->badgeClass() }}">{{ $r->status->label() }}</span></td>
                    <td>{{ $r->created_at->format('M d, Y') }}</td>
                    <td><a href="{{ route('records.show', $r) }}" class="btn btn-sm btn-outline-primary">View</a></td>
                </tr>
                @empty
                <tr><td colspan="8" class="text-center text-muted py-4">No records found</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="card-footer">{{ $records->links() }}</div>
</div>
@endsection
