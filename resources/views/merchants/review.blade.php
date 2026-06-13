@extends('layouts.app')
@section('title', 'Merchant Review')
@section('content')
<h4 class="mb-4">Merchant Review Queue</h4>
<div class="card stat-card">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead class="table-light">
                <tr>
                    <th>Application ID</th>
                    <th>Trade Name</th>
                    <th>Sales Rep</th>
                    <th>Submitted</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @forelse($merchants as $m)
                <tr>
                    <td class="font-monospace small">{{ $m->application_id }}</td>
                    <td>{{ $m->registered_trade_name }}</td>
                    <td>{{ $m->salesRep?->name }}</td>
                    <td class="text-muted small">{{ $m->created_at->format('M d, Y') }}</td>
                    <td><a href="{{ route('merchants.show', $m) }}" class="btn btn-sm btn-primary">Review</a></td>
                </tr>
                @empty
                <tr><td colspan="5" class="text-center text-muted py-4">No applications awaiting review</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($merchants->hasPages())
    <div class="card-footer">{{ $merchants->links() }}</div>
    @endif
</div>
@endsection
