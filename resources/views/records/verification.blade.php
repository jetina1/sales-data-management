@extends('layouts.app')
@section('title', 'Verification Queue')
@section('content')
<h4 class="mb-4">Verification Queue</h4>
<div class="card stat-card">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead class="table-light">
                <tr><th>Name</th><th>Phone</th><th>Region</th><th>Collector</th><th>Submitted</th><th></th></tr>
            </thead>
            <tbody>
                @forelse($records as $r)
                <tr>
                    <td>{{ $r->full_name }}</td>
                    <td>{{ $r->phone_number }}</td>
                    <td>{{ $r->region?->name }}</td>
                    <td>{{ $r->collector?->name }}</td>
                    <td>{{ $r->created_at->diffForHumans() }}</td>
                    <td><a href="{{ route('records.show', $r) }}" class="btn btn-sm btn-primary">Review</a></td>
                </tr>
                @empty
                <tr><td colspan="6" class="text-center text-muted py-4">No records pending verification</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="card-footer">{{ $records->links() }}</div>
</div>
@endsection
