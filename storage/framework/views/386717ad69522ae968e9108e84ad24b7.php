<?php
    /** @var \App\Models\SalesRegistration $registration */
?>
<div class="modal fade" id="invalidModal<?php echo e($registration->id); ?>" tabindex="-1">
    <div class="modal-dialog">
        <form method="POST" action="<?php echo e(route('sales.registrations.mark-invalid', $registration)); ?>"
              class="modal-content"
              onsubmit="return confirm('Mark this registration invalid and notify the sales rep?')"><?php echo csrf_field(); ?>
            <div class="modal-header">
                <h5 class="modal-title">Mark as invalid</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p class="small text-muted mb-1 font-monospace"><?php echo e($registration->reference_code); ?></p>
                <p class="small text-muted"><?php echo e($registration->organization_name); ?></p>
                <p class="small">Created by <strong><?php echo e($registration->salesRep->name); ?></strong></p>
                <div class="mb-0">
                    <label class="form-label">Reason *</label>
                    <textarea name="invalid_reason" class="form-control <?php $__errorArgs = ['invalid_reason'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" rows="4" required
                              placeholder="Explain what is wrong (e.g. blurry ID photo, wrong TIN number, missing trade licence page)"><?php echo e(old('invalid_reason')); ?></textarea>
                    <?php $__errorArgs = ['invalid_reason'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="invalid-feedback"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    <div class="form-text">The sales rep will be notified to fix and resubmit.</div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="submit" class="btn btn-danger">Mark invalid</button>
            </div>
        </form>
    </div>
</div>
<?php /**PATH /Users/mac/Desktop/jeje/minu/resources/views/sales/_invalid-modal.blade.php ENDPATH**/ ?>