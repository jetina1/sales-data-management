@extends('layouts.app')
@section('title', 'Entry form — ' . $entryQueue->reference_code)

@push('styles')
<style>
    .readonly-form .copy-field-input {
        background: #f8fafc;
        cursor: text;
        user-select: all;
    }
</style>
@endpush

@section('content')
<div class="d-flex justify-content-between align-items-start mb-4 flex-wrap gap-2">
    <div>
        <h4 class="mb-1">Data entry form</h4>
        <p class="text-muted small mb-0 font-monospace">{{ $entryQueue->reference_code }}</p>
    </div>
    <div class="d-flex gap-2">
        @if($registration ?? null)
        <button type="button" class="btn btn-sm btn-outline-primary" data-copy-all="#registration-form">
            <i class="bi bi-clipboard-plus me-1"></i> Copy all fields
        </button>
        @endif
        <a href="{{ route('entry-queue.index') }}" class="btn btn-sm btn-light">
            <i class="bi bi-arrow-left me-1"></i> Back to queue
        </a>
    </div>
</div>

@if($entryQueue->status === App\Enums\DataEntryQueueStatus::Invalid)
<div class="alert alert-danger">
    <strong>Marked invalid</strong> by {{ $entryQueue->invalidatedBy?->name ?? 'data entry' }}:
    {{ $entryQueue->invalid_reason }}
</div>
@endif

<div class="card stat-card">
    <div class="card-header bg-white d-flex justify-content-between align-items-center">
        <strong>{{ ($registration ?? null) ? $registration->type->label() . ' registration' : 'Document details' }}</strong>
        <span class="badge bg-light text-muted border">Read-only — copy fields into external system</span>
    </div>
    <div class="card-body" id="registration-form">
        @if($registration ?? null)
            @include('sales._readonly-form', ['registration' => $registration, 'showDocuments' => false])
        @else
            <p class="text-muted small mb-3">No linked registration — copy the fields below.</p>
            <div class="readonly-form">
                @include('partials.copy-field', ['label' => 'Title', 'value' => $entryQueue->title])
                @include('partials.copy-field', ['label' => 'Reference Code', 'value' => $entryQueue->reference_code])
                @if($entryQueue->description)
                @include('partials.copy-field', ['label' => 'Description', 'value' => $entryQueue->description])
                @endif
            </div>
        @endif
    </div>
</div>

@if($registration ?? null)
@if($registration->documents->isNotEmpty())
<div class="card stat-card mt-4">
    <div class="card-header bg-white">
        <strong>Document preview</strong>
    </div>
    <div class="card-body">
        @include('sales._document-preview', ['documents' => $registration->documents, 'showHeading' => false])
    </div>
</div>
@endif
@endif
@endsection

@push('scripts')
<script src="{{ asset('js/copy-field.js') }}"></script>
@endpush
