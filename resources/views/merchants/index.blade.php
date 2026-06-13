@extends('layouts.app')
@section('title', 'Merchants')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="mb-0">Merchant Applications</h4>
    @unless(auth()->user()->isDataEntryOfficer())
    <div class="d-flex gap-2">
        <a href="{{ route('merchants.drafts') }}" class="btn btn-outline-secondary btn-sm">My Drafts</a>
        @can('create', App\Models\Merchant::class)
        <a href="{{ route('merchants.create') }}" class="btn btn-primary btn-sm">Register Merchant</a>
        @endcan
    </div>
    @endunless
</div>
<div class="card stat-card">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead class="table-light">
                <tr>
                    <th>Application ID</th>
                    <th>Trade Name</th>
                    <th>MSISDN</th>
                    <th>Status</th>
                    <th>Date</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @forelse($merchants as $m)
                <tr>
                    <td class="font-monospace small">{{ $m->application_id }}</td>
                    <td>{{ $m->registered_trade_name }}</td>
                    <td>{{ $m->msisdn }}</td>
                    <td><span class="badge {{ $m->status->badgeClass() }}">{{ $m->status->label() }}</span></td>
                    <td class="text-muted small">{{ $m->created_at->format('M d, Y') }}</td>
                    <td><a href="{{ route('merchants.show', $m) }}" class="btn btn-sm btn-outline-primary">View</a></td>
                </tr>
                @empty
                <tr><td colspan="6" class="text-center text-muted py-4">No applications yet</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($merchants->hasPages())
    <div class="card-footer">{{ $merchants->links() }}</div>
    @endif
</div>
@endsection
