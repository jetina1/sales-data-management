@php
    /** @var \Illuminate\Support\Collection<int, \App\Models\SalesRegistrationDocument> $documents */
@endphp

@if($documents->isNotEmpty())
<div class="document-preview-section{{ isset($showHeading) && ! $showHeading ? '' : ' mt-4' }}">
    @if($showHeading ?? true)
    <h6 class="text-primary border-bottom pb-2 mb-3">Document preview</h6>
    @endif
    <div class="row g-3">
        @foreach($documents as $doc)
        <div class="col-md-6">
            <div class="border rounded p-2 bg-light h-100">
                <div class="d-flex justify-content-between align-items-start gap-2 mb-2">
                    <div class="fw-semibold small">{{ $doc->label() }}</div>
                    <a href="{{ $doc->previewUrl() }}" target="_blank" rel="noopener" class="btn btn-sm btn-outline-secondary py-0 px-2">
                        <i class="bi bi-arrows-fullscreen"></i>
                    </a>
                </div>

                @if($doc->isImage())
                <a href="{{ $doc->previewUrl() }}" target="_blank" rel="noopener" class="d-block">
                    <img src="{{ $doc->previewUrl() }}" alt="{{ $doc->label() }}" class="img-fluid rounded w-100" style="max-height:280px; object-fit:contain; background:#fff;">
                </a>
                @elseif($doc->isPdf())
                <iframe src="{{ $doc->previewUrl() }}" title="{{ $doc->label() }}" class="w-100 rounded border bg-white" style="height:280px;"></iframe>
                @else
                <div class="text-muted small py-4 text-center">
                    <i class="bi bi-file-earmark fs-4 d-block mb-2"></i>
                    Preview not available for this file type.
                </div>
                @endif

                <div class="text-muted small mt-2">{{ $doc->file_name }}</div>
            </div>
        </div>
        @endforeach
    </div>
</div>
@endif
