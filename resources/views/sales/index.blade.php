@extends('layouts.app')
@section('title', 'Registrations')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
    <div>
        <h4 class="mb-1">@if(!empty($isTeamView)) Registered Agent @else Registrations @endif</h4>
        <p class="text-muted small mb-0">
            @if(!empty($isTeamView))
                Agent submissions from your sales team — review and mark invalid when data is wrong
            @else
                Agent and merchant submissions from the field
            @endif
        </p>
    </div>
    @can('create', App\Models\SalesRegistration::class)
    <a href="{{ route('sales.register') }}" class="btn btn-primary btn-sm">New registration</a>
    @endcan
</div>
<div class="card stat-card">
    <div class="table-responsive">
        <table class="table table-hover mb-0 align-middle">
            <thead class="table-light">
                <tr>
                    <th>Reference</th>
                    <th>Type</th>
                    <th>Organization</th>
                    <th>Short code</th>
                    <th>{{ !empty($isTeamView) ? 'Created by' : 'Sales rep' }}</th>
                    <th>Status</th>
                    <th>Date</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @forelse($registrations as $r)
                <tr>
                    <td class="font-monospace small">{{ $r->reference_code }}</td>
                    <td><span class="badge bg-info">{{ $r->type->label() }}</span></td>
                    <td>{{ $r->organization_name }}</td>
                    <td class="font-monospace small">{{ $r->displayShortCode() ?? '—' }}</td>
                    <td class="small">{{ $r->salesRep->name }}</td>
                    <td><span class="badge {{ $r->statusBadgeClass() }}">{{ $r->statusLabel() }}</span></td>
                    <td class="small text-muted">{{ $r->registration_date->format('M d, Y') }}</td>
                    <td class="text-end">
                        @if($r->isReturnedForCorrection() && auth()->id() === $r->sales_rep_id)
                        <a href="{{ route('sales.register', ['correction' => $r->id]) }}" class="btn btn-sm btn-danger">Correct</a>
                        @endif
                        @can('markInvalid', $r)
                        <button type="button" class="btn btn-sm btn-outline-danger" data-bs-toggle="modal" data-bs-target="#invalidModal{{ $r->id }}">Invalid</button>
                        @endcan
                        <a href="{{ route('sales.registrations.show', $r) }}" class="btn btn-sm btn-outline-primary">View</a>
                    </td>
                </tr>
                @can('markInvalid', $r)
                @include('sales._invalid-modal', ['registration' => $r])
                @endcan
                @empty
                <tr><td colspan="8" class="text-center text-muted py-5">
                    @if(!empty($isTeamView))
                        No agent registrations from your sales team yet
                    @else
                        No registrations yet
                    @endif
                </td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($registrations->hasPages())
    <div class="card-footer">{{ $registrations->links() }}</div>
    @endif
</div>
@endsection
