<?php
    /** @var \App\Models\DataEntryQueueItem $item */
    $defaultShortCode = $item->defaultSubmittedShortCode();
?>
<div class="modal fade" id="submitModal<?php echo e($item->id); ?>" tabindex="-1">
    <div class="modal-dialog">
        <form method="POST" action="<?php echo e(route('entry-queue.status', $item)); ?>"
              class="modal-content" data-item-id="<?php echo e($item->id); ?>"
              onsubmit="return confirmEntrySubmit(this)"><?php echo csrf_field(); ?>
            <input type="hidden" name="status" value="submitted">
            <div class="modal-header">
                <h5 class="modal-title">Mark submitted</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p class="small text-muted"><?php echo e($item->title); ?></p>
                <?php if($shortCodeQuota['low_quota'] ?? false): ?>
                <div class="alert alert-warning py-2 small mb-3">
                    <i class="bi bi-exclamation-triangle-fill me-1"></i>
                    Only <?php echo e($shortCodeQuota['available']); ?> short codes left. Request a new quota from CBE if needed.
                </div>
                <?php endif; ?>
                <div class="mb-3">
                    <label class="form-label">Agent short code *</label>
                    <input name="external_reference" class="form-control <?php $__errorArgs = ['external_reference'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" required
                           value="<?php echo e(old('external_reference', $defaultShortCode)); ?>"
                           placeholder="e.g. <?php echo e(config('fdcms.subagent_short_code')); ?>">
                    <?php $__errorArgs = ['external_reference'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                    <div class="invalid-feedback"><?php echo e($message); ?></div>
                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    <div class="form-text">
                        Enter the unique short code assigned on the CBE form for this agent (range <?php echo e(config('fdcms.short_code.min')); ?>–<?php echo e(config('fdcms.short_code.max')); ?>).
                        <?php if($defaultShortCode): ?>
                        Pre-filled from registration: <strong><?php echo e($defaultShortCode); ?></strong>
                        <?php endif; ?>
                    </div>
                </div>
                <div class="mb-0">
                    <label class="form-label">Notes</label>
                    <textarea name="notes" class="form-control" rows="2"><?php echo e($item->notes); ?></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="submit" class="btn btn-success">Confirm</button>
            </div>
        </form>
    </div>
</div>
<?php /**PATH /Users/mac/Desktop/jeje/minu/resources/views/entry-queue/_submit-modal.blade.php ENDPATH**/ ?>