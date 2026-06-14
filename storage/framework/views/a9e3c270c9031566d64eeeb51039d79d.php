<?php
    /** @var \App\Models\SalesRegistration $registration */
    $idDocuments = $registration->operatorReferenceDocuments();
    $referencePhones = $registration->referencePhoneNumbers();
    $suggestedName = $registration->suggestedOperatorName();
?>

<?php if($idDocuments->isNotEmpty()): ?>
<div class="card stat-card mb-4">
    <div class="card-header bg-white d-flex justify-content-between align-items-center flex-wrap gap-2">
        <strong>ID reference — read phone & name from ID</strong>
        <span class="small text-muted">Zoom or open full size to copy details into the form below</span>
    </div>
    <div class="card-body">
        <div class="row g-3">
            <?php $__currentLoopData = $idDocuments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $doc): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="<?php echo e($idDocuments->count() > 1 ? 'col-md-6' : 'col-12'); ?>">
                <div class="border rounded p-2 bg-light h-100">
                    <div class="d-flex justify-content-between align-items-start gap-2 mb-2">
                        <div class="fw-semibold small"><?php echo e($doc->label()); ?></div>
                        <a href="<?php echo e(route('sales.registrations.document', [$registration, $doc])); ?>" target="_blank" rel="noopener" class="btn btn-sm btn-outline-secondary py-0 px-2" title="Open full size">
                            <i class="bi bi-arrows-fullscreen"></i>
                        </a>
                    </div>

                    <?php if($doc->isImage()): ?>
                    <a href="<?php echo e(route('sales.registrations.document', [$registration, $doc])); ?>" target="_blank" rel="noopener" class="d-block">
                        <img src="<?php echo e($doc->previewUrl()); ?>" alt="<?php echo e($doc->label()); ?>" class="img-fluid rounded w-100 operator-id-preview">
                    </a>
                    <?php elseif($doc->isPdf()): ?>
                    <iframe src="<?php echo e($doc->previewUrl()); ?>" title="<?php echo e($doc->label()); ?>" class="w-100 rounded border bg-white operator-id-preview-frame"></iframe>
                    <?php else: ?>
                    <div class="text-muted small py-4 text-center">
                        <i class="bi bi-file-earmark fs-4 d-block mb-2"></i>
                        Preview not available for this file type.
                    </div>
                    <?php endif; ?>
                </div>
            </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>

        <?php if($referencePhones !== [] || $suggestedName): ?>
        <div class="border-top mt-3 pt-3">
            <div class="small text-muted mb-2">Quick fill from registration</div>
            <div class="d-flex flex-wrap gap-2">
                <?php $__currentLoopData = $referencePhones; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $phone): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <button type="button" class="btn btn-sm btn-outline-primary" data-fill-phone="<?php echo e($phone); ?>">
                    <i class="bi bi-telephone me-1"></i> Use phone: <?php echo e($phone); ?>

                </button>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                <?php if($suggestedName): ?>
                <button type="button" class="btn btn-sm btn-outline-secondary"
                        data-fill-first-name="<?php echo e($suggestedName['first_name']); ?>"
                        data-fill-last-name="<?php echo e($suggestedName['last_name']); ?>">
                    <i class="bi bi-person me-1"></i> Use name: <?php echo e(trim($suggestedName['first_name'].' '.$suggestedName['last_name'])); ?>

                </button>
                <?php endif; ?>
            </div>
        </div>
        <?php endif; ?>
    </div>
</div>
<?php endif; ?>
<?php /**PATH /Users/mac/Desktop/jeje/minu/resources/views/operators/_id-reference.blade.php ENDPATH**/ ?>