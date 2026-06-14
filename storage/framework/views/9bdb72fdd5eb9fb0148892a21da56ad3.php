<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames(([
    'name',
    'label',
    'accept' => 'image/*',
    'required' => false,
    'savedFileName' => null,
    'help' => null,
]));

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

foreach (array_filter(([
    'name',
    'label',
    'accept' => 'image/*',
    'required' => false,
    'savedFileName' => null,
    'help' => null,
]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>

<div class="doc-upload mb-1" data-doc-upload data-accept="<?php echo e($accept); ?>">
    <label class="form-label"><?php echo e($label); ?><?php if($required): ?> *<?php endif; ?></label>
    <input type="file"
           name="<?php echo e($name); ?>"
           class="d-none"
           data-doc-input
           accept="<?php echo e($accept); ?>"
           <?php if($required): ?> required <?php endif; ?>>
    <div class="d-flex gap-2 flex-wrap mb-1">
        <button type="button" class="btn btn-sm btn-outline-primary" data-doc-camera>
            <i class="bi bi-camera me-1"></i> Camera
        </button>
        <button type="button" class="btn btn-sm btn-outline-secondary" data-doc-gallery>
            <i class="bi bi-folder2-open me-1"></i> Gallery / File
        </button>
    </div>
    <div class="form-text text-muted" data-doc-filename>
        <?php if($savedFileName): ?>
            Saved draft: <?php echo e($savedFileName); ?>

        <?php else: ?>
            No file chosen
        <?php endif; ?>
    </div>
    <?php if($help): ?>
    <div class="form-text"><?php echo e($help); ?></div>
    <?php endif; ?>
</div>
<?php /**PATH /Users/mac/Desktop/jeje/minu/resources/views/sales/_document-upload.blade.php ENDPATH**/ ?>