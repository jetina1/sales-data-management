<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames((['label', 'value' => '', 'id' => null]));

foreach ($attributes->all() as $__key => $__value) {
    if (in_array($__key, $__propNames)) {
        $$__key = $$__key ?? $__value;
    } else {
        $__newAttributes[$__key] = $__value;
    }
}

$attributes = new \Illuminate\View\ComponentAttributeBag($__newAttributes);

unset($__propNames);
unset($__newAttributes);

foreach (array_filter((['label', 'value' => '', 'id' => null]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>

<?php
    $fieldId = $id ?? 'cf-' . md5($label . ($value ?? ''));
    $display = ($value === null || $value === '') ? '—' : $value;
?>

<div class="mb-3 copy-field">
    <label class="form-label small text-muted mb-1" for="<?php echo e($fieldId); ?>"><?php echo e($label); ?></label>
    <div class="input-group input-group-sm">
        <input type="text"
               id="<?php echo e($fieldId); ?>"
               class="form-control copy-field-input"
               value="<?php echo e($display); ?>"
               readonly
               onclick="this.select()">
        <button type="button"
                class="btn btn-outline-secondary copy-field-btn"
                data-copy-target="<?php echo e($fieldId); ?>"
                title="Copy to clipboard"
                <?php if($display === '—'): ?> disabled <?php endif; ?>>
            <i class="bi bi-clipboard"></i>
        </button>
    </div>
</div>
<?php /**PATH /Users/mac/Desktop/jeje/minu/resources/views/partials/copy-field.blade.php ENDPATH**/ ?>