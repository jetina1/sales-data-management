@extends('layouts.app')
@section('title', $registration->reference_code)

@push('styles')
<style>
    .readonly-form .copy-field-input {
        background: #f8fafc;
        cursor: text;
        user-select: all;
    }
    .readonly-form .copy-field-input:focus {
        background: #fff;
        box-shadow: 0 0 0 .2rem rgba(37, 99, 235, .15);
    }
</style>
@endpush

@section('content')
<div class="d-flex justify-content-between align-items-start mb-4 flex-wrap gap-2">
    <div>
        <h4 class="mb-1">{{ $registration->type->label() }} — {{ $registration->organization_name }}</h4>
        <p class="text-muted small mb-0 font-monospace">{{ $registration->reference_code }}</p>
        @if(auth()->user()->isAreaScopedManager())
        <p class="text-muted small mb-0">Created by <strong>{{ $registration->salesRep->name }}</strong></p>
        @endif
        @if($registration->type === App\Enums\RegistrationType::Agent)
        <p class="text-muted small mb-0">Agent shop — operators are the store keepers who run it.</p>
        @endif
    </div>
    <div class="d-flex align-items-center gap-2">
        @if($registration->isReturnedForCorrection() && auth()->id() === $registration->sales_rep_id)
        <a href="{{ route('sales.register', ['correction' => $registration->id]) }}" class="btn btn-sm btn-danger">
            <i class="bi bi-pencil-square me-1"></i> Correct & resubmit
        </a>
        @endif
        @can('markInvalid', $registration)
        <button type="button" class="btn btn-sm btn-outline-danger" data-bs-toggle="modal" data-bs-target="#invalidModal{{ $registration->id }}">
            <i class="bi bi-x-circle me-1"></i> Mark invalid
        </button>
        @endcan
        @can('delete', $registration)
        @if(auth()->user()->isAdmin() && ! $registration->isDraft())
        <form method="POST" action="{{ route('sales.registrations.destroy', $registration) }}" class="d-inline" onsubmit="return confirm('Delete this collected registration permanently?')">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-sm btn-outline-danger">
                <i class="bi bi-trash me-1"></i> Delete
            </button>
        </form>
        @endif
        @endcan
        <button type="button" class="btn btn-sm btn-outline-primary" data-copy-all="#registration-form">
            <i class="bi bi-clipboard-plus me-1"></i> Copy all fields
        </button>
        <span class="badge {{ $registration->statusBadgeClass() }}">{{ $registration->statusLabel() }}</span>
    </div>
</div>

@can('markInvalid', $registration)
@include('sales._invalid-modal', ['registration' => $registration])
@endcan

@if($registration->isReturnedForCorrection())
<div class="alert alert-danger mt-3">
    <strong>Needs correction:</strong> {{ $registration->return_reason }}
    @if(auth()->id() === $registration->sales_rep_id)
    <div class="mt-2">
        <a href="{{ route('sales.register', ['correction' => $registration->id]) }}" class="btn btn-sm btn-danger">Correct & resubmit</a>
    </div>
    @endif
</div>
@endif

@if($registration->type === App\Enums\RegistrationType::Agent)
    @if($registration->operators->isEmpty())
    <div class="alert alert-secondary">
        <strong>Incomplete agent.</strong> This agent has no operator (store keeper) yet. An agent without an operator cannot go live.
    </div>
    @elseif($registration->isAgentRegistrationComplete())
    <div class="alert alert-success">
        <strong>Agent live.</strong> All operators for this agent have been activated.
        @if($registration->activated_at)
        Completed on {{ $registration->activated_at->format('M d, Y H:i') }}.
        @endif
    </div>
    @elseif($registration->hasPendingOperators())
    <div class="alert alert-warning">
        <strong>Activation pending.</strong> Activate each operator below to bring this agent shop online.
    </div>
    @endif
@endif

@if($registration->type === App\Enums\RegistrationType::Agent)
<div class="card stat-card mb-4">
    <div class="card-header bg-white d-flex justify-content-between align-items-center">
        <strong>Operators for this agent</strong>
        <span class="badge bg-primary">{{ $registration->operators->count() }}</span>
    </div>
    <div class="table-responsive">
        <table class="table table-hover mb-0 align-middle">
            <thead class="table-light">
                <tr>
                    <th>Operator ID</th>
                    <th>Username</th>
                    <th>Name</th>
                    <th>Phone</th>
                    <th>Status</th>
                    <th class="text-end"></th>
                </tr>
            </thead>
            <tbody>
                @forelse($registration->operators as $operator)
                <tr>
                    <td class="font-monospace small">{{ $operator->operator_code }}</td>
                    <td class="font-monospace small">{{ $operator->username }}</td>
                    <td>{{ $operator->fullName() }}</td>
                    <td>{{ $operator->phone_number }}</td>
                    <td>
                        @if($operator->isActivated())
                        <span class="badge bg-success">Activated</span>
                        @else
                        <span class="badge bg-warning text-dark">Pending activation</span>
                        @endif
                    </td>
                    <td class="text-end">
                        @can('activateOperator', [$registration, $operator])
                        <form method="POST" action="{{ route('sales.registrations.operators.activate', [$registration, $operator]) }}" class="d-inline">
                            @csrf
                            <button type="submit" class="btn btn-sm btn-success">
                                <i class="bi bi-check-circle me-1"></i> Activate operator
                            </button>
                        </form>
                        @elseif($operator->isActivated() && $operator->activated_at)
                        <span class="small text-muted">{{ $operator->activated_at->format('M d, Y') }}</span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center text-muted py-4">
                        No operator assigned yet. Data entry must create a store keeper for this agent.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endif

<div class="card stat-card">
    <div class="card-header bg-white d-flex justify-content-between align-items-center">
        <strong>Registration form</strong>
        <span class="badge bg-light text-muted border">Read-only</span>
    </div>
    <div class="card-body" id="registration-form">
        @include('sales._readonly-form', ['registration' => $registration])
    </div>
</div>

@if(!empty($backUrl))
<div class="mt-3">
    <a href="{{ $backUrl }}" class="btn btn-light btn-sm"><i class="bi bi-arrow-left me-1"></i> Back to queue</a>
</div>
@endif
@endsection

@push('scripts')
<script src="{{ asset('js/copy-field.js') }}"></script>
@endpush
