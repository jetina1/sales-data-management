@props([
    'name',
    'label',
    'accept' => 'image/*',
    'required' => false,
    'savedFileName' => null,
    'help' => null,
])

<div class="doc-upload mb-1" data-doc-upload data-accept="{{ $accept }}">
    <label class="form-label">{{ $label }}@if($required) *@endif</label>
    <input type="file"
           name="{{ $name }}"
           class="d-none"
           data-doc-input
           accept="{{ $accept }}"
           @if($required) required @endif>
    <div class="d-flex gap-2 flex-wrap mb-1">
        <button type="button" class="btn btn-sm btn-outline-primary" data-doc-camera>
            <i class="bi bi-camera me-1"></i> Camera
        </button>
        <button type="button" class="btn btn-sm btn-outline-secondary" data-doc-gallery>
            <i class="bi bi-folder2-open me-1"></i> Gallery / File
        </button>
    </div>
    <div class="form-text text-muted" data-doc-filename>
        @if($savedFileName)
            Saved draft: {{ $savedFileName }}
        @else
            No file chosen
        @endif
    </div>
    @if($help)
    <div class="form-text">{{ $help }}</div>
    @endif
</div>
