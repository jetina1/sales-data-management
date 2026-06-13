@php
    /** @var \App\Models\SalesRegistration $registration */
    $idDocuments = $registration->operatorReferenceDocuments();
    $referencePhones = $registration->referencePhoneNumbers();
    $suggestedName = $registration->suggestedOperatorName();
@endphp

@if($idDocuments->isNotEmpty())
<div class="card stat-card mb-4">
    <div class="card-header bg-white d-flex justify-content-between align-items-center flex-wrap gap-2">
        <strong>ID reference — read phone & name from ID</strong>
        <span class="small text-muted">Zoom or open full size to copy details into the form below</span>
    </div>
    <div class="card-body">
        <div class="row g-3">
            @foreach($idDocuments as $doc)
            <div class="{{ $idDocuments->count() > 1 ? 'col-md-6' : 'col-12' }}">
                <div class="border rounded p-2 bg-light h-100">
                    <div class="d-flex justify-content-between align-items-start gap-2 mb-2">
                        <div class="fw-semibold small">{{ $doc->label() }}</div>
                        <a href="{{ route('sales.registrations.document', [$registration, $doc]) }}" target="_blank" rel="noopener" class="btn btn-sm btn-outline-secondary py-0 px-2" title="Open full size">
                            <i class="bi bi-arrows-fullscreen"></i>
                        </a>
                    </div>

                    @if($doc->isImage())
                    <a href="{{ route('sales.registrations.document', [$registration, $doc]) }}" target="_blank" rel="noopener" class="d-block">
                        <img src="{{ $doc->previewUrl() }}" alt="{{ $doc->label() }}" class="img-fluid rounded w-100 operator-id-preview">
                    </a>
                    @elseif($doc->isPdf())
                    <iframe src="{{ $doc->previewUrl() }}" title="{{ $doc->label() }}" class="w-100 rounded border bg-white operator-id-preview-frame"></iframe>
                    @else
                    <div class="text-muted small py-4 text-center">
                        <i class="bi bi-file-earmark fs-4 d-block mb-2"></i>
                        Preview not available for this file type.
                    </div>
                    @endif
                </div>
            </div>
            @endforeach
        </div>

        @if($referencePhones !== [] || $suggestedName)
        <div class="border-top mt-3 pt-3">
            <div class="small text-muted mb-2">Quick fill from registration</div>
            <div class="d-flex flex-wrap gap-2">
                @foreach($referencePhones as $phone)
                <button type="button" class="btn btn-sm btn-outline-primary" data-fill-phone="{{ $phone }}">
                    <i class="bi bi-telephone me-1"></i> Use phone: {{ $phone }}
                </button>
                @endforeach
                @if($suggestedName)
                <button type="button" class="btn btn-sm btn-outline-secondary"
                        data-fill-first-name="{{ $suggestedName['first_name'] }}"
                        data-fill-last-name="{{ $suggestedName['last_name'] }}">
                    <i class="bi bi-person me-1"></i> Use name: {{ trim($suggestedName['first_name'].' '.$suggestedName['last_name']) }}
                </button>
                @endif
            </div>
        </div>
        @endif
    </div>
</div>
@endif
