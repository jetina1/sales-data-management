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
    </div>
    <div class="d-flex align-items-center gap-2">
        @if($registration->isReturnedForCorrection() && auth()->id() === $registration->sales_rep_id)
        <a href="{{ route('sales.register', ['correction' => $registration->id]) }}" class="btn btn-sm btn-danger">
            <i class="bi bi-pencil-square me-1"></i> Correct & resubmit
        </a>
        @endif
        <button type="button" class="btn btn-sm btn-outline-primary" data-copy-all="#registration-form">
            <i class="bi bi-clipboard-plus me-1"></i> Copy all fields
        </button>
        <span class="badge {{ $registration->status->badgeClass() }}">{{ $registration->status->label() }}</span>
    </div>
</div>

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
