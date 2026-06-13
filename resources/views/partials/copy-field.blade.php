@props(['label', 'value' => '', 'id' => null])

@php
    $fieldId = $id ?? 'cf-' . md5($label . ($value ?? ''));
    $display = ($value === null || $value === '') ? '—' : $value;
@endphp

<div class="mb-3 copy-field">
    <label class="form-label small text-muted mb-1" for="{{ $fieldId }}">{{ $label }}</label>
    <div class="input-group input-group-sm">
        <input type="text"
               id="{{ $fieldId }}"
               class="form-control copy-field-input"
               value="{{ $display }}"
               readonly
               onclick="this.select()">
        <button type="button"
                class="btn btn-outline-secondary copy-field-btn"
                data-copy-target="{{ $fieldId }}"
                title="Copy to clipboard"
                @if($display === '—') disabled @endif>
            <i class="bi bi-clipboard"></i>
        </button>
    </div>
</div>
