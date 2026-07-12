@extends('layouts.app')
@section('title', 'Register Agent / Merchant')

@php
    use App\Enums\RegistrationType;

    $field = function (string $key, mixed $default = '') use ($draft) {
        $draftValue = $draft?->{$key} ?? $default;
        if ($draftValue instanceof \BackedEnum) {
            $draftValue = $draftValue->value;
        }

        return old($key, $draftValue);
    };
    $activePanel = old('form_panel', $activePanel ?? ($errors->has('agent_code') || $errors->has('kebele') ? 'merchant' : 'agent'));
    $draftDocuments = $draft?->documents->keyBy('document_key') ?? collect();
@endphp

@section('content')
<div class="d-flex justify-content-between align-items-start mb-4 flex-wrap gap-2">
    <div>
        <h4 class="mb-1">
            @if($draft?->isReturnedForCorrection())
                Correct registration
            @elseif($draft)
                Continue Draft
            @else
                Register Agent or Merchant
            @endif
        </h4>
        <p class="text-muted small mb-0">
            @if($draft?->isReturnedForCorrection())
                {{ $draft->reference_code }} was marked invalid — fix the issues below and resubmit.
            @elseif($draft)
                Draft {{ $draft->reference_code }} — finish and submit, or leave anytime and your progress is saved.
            @else
                Choose type below — upload all required documents as part of registration. Progress is saved automatically if you leave before submitting.
            @endif
        </p>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('sales.registrations.drafts') }}" class="btn btn-sm btn-outline-secondary">My Drafts</a>
        <a href="{{ route('sales.registrations.index') }}" class="btn btn-sm btn-outline-secondary">My Registrations</a>
    </div>
</div>

@if(session('info'))
<div class="alert alert-info">{{ session('info') }}</div>
@endif

@if($draft?->isReturnedForCorrection())
<div class="alert alert-danger">
    <strong>Correction required:</strong> {{ $draft->return_reason }}
</div>
@endif

@if(session('registration_success'))
<div class="alert alert-success">
    {{ ucfirst(session('registration_success.type')) }} registered successfully.
    Reference: <strong>{{ session('registration_success.reference') }}</strong> — sent to data entry queue.
</div>
@endif

@if($errors->any())
<div class="alert alert-danger">
    @foreach($errors->all() as $error)<div>{{ $error }}</div>@endforeach
</div>
@endif

<div id="draft-save-indicator" class="alert alert-info py-2 small d-none mb-3">
    <i class="bi bi-cloud-check me-1"></i> Draft saved — you can continue later from My Drafts.
</div>

<ul class="nav nav-pills mb-3" role="tablist">
    <li class="nav-item" role="presentation">
        <button class="nav-link {{ $activePanel === 'agent' ? 'active' : '' }}" id="agent-tab" data-bs-toggle="pill"
                data-bs-target="#agent-panel" type="button" role="tab">Agent</button>
    </li>
    <li class="nav-item" role="presentation">
        <button class="nav-link {{ $activePanel === 'merchant' ? 'active' : '' }}" id="merchant-tab" data-bs-toggle="pill"
                data-bs-target="#merchant-panel" type="button" role="tab">Merchant</button>
    </li>
</ul>

<div class="tab-content">
    <div class="tab-pane fade {{ $activePanel === 'agent' ? 'show active' : '' }}" id="agent-panel" role="tabpanel">
        <div class="card stat-card">
            <div class="card-body">
                <form method="POST" action="{{ route('sales.register.agent') }}" enctype="multipart/form-data"
                      data-registration-form data-draft-url="{{ route('sales.register.agent.draft') }}"
                      data-form-type="agent">
                    @csrf
                    <input type="hidden" name="form_panel" value="agent">
                    <input type="hidden" name="draft_id" value="{{ old('draft_id', ($draft && $draft->type === RegistrationType::Agent) ? $draft->id : '') }}" data-draft-id>
                    @include('sales._form-agent')
                    <button type="submit" class="btn btn-primary mt-3" data-submit-button>
                        {{ ($draft && $draft->type === RegistrationType::Agent && $draft->isReturnedForCorrection()) ? 'Resubmit Agent' : 'Register Agent' }}
                    </button>
                </form>
            </div>
        </div>
    </div>

    <div class="tab-pane fade {{ $activePanel === 'merchant' ? 'show active' : '' }}" id="merchant-panel" role="tabpanel">
        <div class="card stat-card">
            <div class="card-body">
                <form method="POST" action="{{ route('sales.register.merchant') }}" enctype="multipart/form-data"
                      data-registration-form data-draft-url="{{ route('sales.register.merchant.draft') }}"
                      data-form-type="merchant">
                    @csrf
                    <input type="hidden" name="form_panel" value="merchant">
                    <input type="hidden" name="draft_id" value="{{ old('draft_id', ($draft && $draft->type === RegistrationType::Merchant) ? $draft->id : '') }}" data-draft-id>
                    @include('sales._form-merchant')
                    <button type="submit" class="btn btn-primary mt-3" data-submit-button>
                        {{ ($draft && $draft->type === RegistrationType::Merchant && $draft->isReturnedForCorrection()) ? 'Resubmit Merchant' : 'Register Merchant' }}
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="{{ asset('js/document-upload.js') }}"></script>
<script src="{{ asset('js/sales-registration-draft.js') }}"></script>
<script src="{{ asset('js/sales-registration-map.js') }}"></script>
@endpush
