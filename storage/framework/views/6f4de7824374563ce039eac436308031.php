<?php
    /** @var \Illuminate\Support\Collection<int, \App\Models\SalesRegistrationDocument> $documents */
?>

<?php if($documents->isNotEmpty()): ?>
<div class="document-preview-section<?php echo e(isset($showHeading) && ! $showHeading ? '' : ' mt-4'); ?>">
    <?php if($showHeading ?? true): ?>
    <h6 class="text-primary border-bottom pb-2 mb-3">Document preview</h6>
    <?php endif; ?>
    <div class="row g-3">
        <?php $__currentLoopData = $documents; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $doc): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <div class="col-md-6">
            <div class="border rounded p-2 bg-light h-100">
                <div class="d-flex justify-content-between align-items-start gap-2 mb-2">
                    <div class="fw-semibold small"><?php echo e($doc->label()); ?></div>
                    <a href="<?php echo e($doc->previewUrl()); ?>" target="_blank" rel="noopener" class="btn btn-sm btn-outline-secondary py-0 px-2">
                        <i class="bi bi-arrows-fullscreen"></i>
                    </a>
                </div>

                <?php if($doc->isImage()): ?>
                <a href="<?php echo e($doc->previewUrl()); ?>" target="_blank" rel="noopener" class="d-block">
                    <img src="<?php echo e($doc->previewUrl()); ?>" alt="<?php echo e($doc->label()); ?>" class="img-fluid rounded w-100" style="max-height:280px; object-fit:contain; background:#fff;">
                </a>
                <?php elseif($doc->isPdf()): ?>
                <iframe src="<?php echo e($doc->previewUrl()); ?>" title="<?php echo e($doc->label()); ?>" class="w-100 rounded border bg-white" style="height:280px;"></iframe>
                <?php else: ?>
                <div class="text-muted small py-4 text-center">
                    <i class="bi bi-file-earmark fs-4 d-block mb-2"></i>
                    Preview not available for this file type.
                </div>
                <?php endif; ?>

                <div class="text-muted small mt-2"><?php echo e($doc->file_name); ?></div>
            </div>
        </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>
</div>
<?php endif; ?>
<?php /**PATH /Users/mac/Desktop/jeje/minu/resources/views/sales/_document-preview.blade.php ENDPATH**/ ?>