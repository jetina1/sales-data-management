<?php $__env->startSection('title', 'Entry form — ' . $entryQueue->reference_code); ?>

<?php $__env->startPush('styles'); ?>
<style>
    .readonly-form .copy-field-input {
        background: #f8fafc;
        cursor: text;
        user-select: all;
    }
</style>
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>
<div class="d-flex justify-content-between align-items-start mb-4 flex-wrap gap-2">
    <div>
        <h4 class="mb-1">Data entry form</h4>
        <p class="text-muted small mb-0 font-monospace"><?php echo e($entryQueue->reference_code); ?></p>
    </div>
    <div class="d-flex gap-2">
        <?php if($registration ?? null): ?>
        <button type="button" class="btn btn-sm btn-outline-primary" data-copy-all="#registration-form">
            <i class="bi bi-clipboard-plus me-1"></i> Copy all fields
        </button>
        <?php endif; ?>
        <a href="<?php echo e(route('entry-queue.index')); ?>" class="btn btn-sm btn-light">
            <i class="bi bi-arrow-left me-1"></i> Back to queue
        </a>
    </div>
</div>

<?php if($entryQueue->status === App\Enums\DataEntryQueueStatus::Invalid): ?>
<div class="alert alert-danger">
    <strong>Marked invalid</strong> by <?php echo e($entryQueue->invalidatedBy?->name ?? 'data entry'); ?>:
    <?php echo e($entryQueue->invalid_reason); ?>

</div>
<?php endif; ?>

<div class="card stat-card">
    <div class="card-header bg-white d-flex justify-content-between align-items-center">
        <strong><?php echo e(($registration ?? null) ? $registration->type->label() . ' registration' : 'Document details'); ?></strong>
        <span class="badge bg-light text-muted border">Read-only — copy fields into external system</span>
    </div>
    <div class="card-body" id="registration-form">
        <?php if($registration ?? null): ?>
            <?php echo $__env->make('sales._readonly-form', ['registration' => $registration, 'showDocuments' => false], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        <?php else: ?>
            <p class="text-muted small mb-3">No linked registration — copy the fields below.</p>
            <div class="readonly-form">
                <?php echo $__env->make('partials.copy-field', ['label' => 'Title', 'value' => $entryQueue->title], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                <?php echo $__env->make('partials.copy-field', ['label' => 'Reference Code', 'value' => $entryQueue->reference_code], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                <?php if($entryQueue->description): ?>
                <?php echo $__env->make('partials.copy-field', ['label' => 'Description', 'value' => $entryQueue->description], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                <?php endif; ?>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php if($registration ?? null): ?>
<?php if($registration->documents->isNotEmpty()): ?>
<div class="card stat-card mt-4">
    <div class="card-header bg-white">
        <strong>Document preview</strong>
    </div>
    <div class="card-body">
        <?php echo $__env->make('sales._document-preview', ['documents' => $registration->documents, 'showHeading' => false], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    </div>
</div>
<?php endif; ?>
<?php endif; ?>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script src="<?php echo e(asset('js/copy-field.js')); ?>"></script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /Users/mac/Desktop/jeje/minu/resources/views/entry-queue/form.blade.php ENDPATH**/ ?>