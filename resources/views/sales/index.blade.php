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
<form method="GET" action="{{ route('sales.registrations.index') }}" class="card stat-card mb-4">
    <div class="card-body">
        <div class="row g-3 align-items-end">
            <div class="col-md-3">
                <label class="form-label small">Search</label>
                <input type="search" name="search" class="form-control form-control-sm" value="{{ $filters['search'] ?? '' }}" placeholder="Reference, organization, owner, sales rep">
            </div>
            @unless(!empty($isTeamView))
            <div class="col-md-2">
                <label class="form-label small">Type</label>
                <select name="type" class="form-select form-select-sm">
                    <option value="">All</option>
                    @foreach(App\Enums\RegistrationType::cases() as $item)
                    <option value="{{ $item->value }}" @selected(($filters['type'] ?? '') === $item->value)>{{ $item->label() }}</option>
                    @endforeach
                </select>
            </div>
            @endunless
            <div class="col-md-2">
                <label class="form-label small">Status</label>
                <select name="status" class="form-select form-select-sm">
                    <option value="">All</option>
                    @foreach(App\Enums\SalesRegistrationStatus::cases() as $status)
                    <option value="{{ $status->value }}" @selected(($filters['status'] ?? '') === $status->value)>{{ $status->label() }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label small">Edited</label>
                <select name="edited" class="form-select form-select-sm">
                    <option value="">All</option>
                    <option value="yes" @selected(($filters['edited'] ?? '') === 'yes')>Edited</option>
                    <option value="no" @selected(($filters['edited'] ?? '') === 'no')>Not edited</option>
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label small">Owner Sex</label>
                <select name="sex" class="form-select form-select-sm">
                    <option value="">All</option>
                    @foreach(App\Enums\Sex::options() as $value => $label)
                    <option value="{{ $value }}" @selected(($filters['sex'] ?? '') === $value)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3 d-flex gap-2">
                <button type="submit" class="btn btn-secondary btn-sm">Filter</button>
                <a href="{{ route('sales.registrations.index') }}" class="btn btn-outline-secondary btn-sm">Reset</a>
            </div>
        </div>
    </div>
</form>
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
