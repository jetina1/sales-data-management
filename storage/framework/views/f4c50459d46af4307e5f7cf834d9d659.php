<?php
    /** @var \App\Models\DataEntryQueueItem $item */
?>
<div class="modal fade" id="invalidModal<?php echo e($item->id); ?>" tabindex="-1">
    <div class="modal-dialog">
        <form method="POST" action="<?php echo e(route('entry-queue.status', $item)); ?>"
              class="modal-content" data-item-id="<?php echo e($item->id); ?>"
              onsubmit="return confirmEntryInvalid(this)"><?php echo csrf_field(); ?>
            <input type="hidden" name="status" value="invalid">
            <div class="modal-header">
                <h5 class="modal-title">Mark as invalid</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p class="small text-muted"><?php echo e($item->title); ?></p>
                <div class="mb-0">
                    <label class="form-label">Reason *</label>
                    <textarea name="invalid_reason" class="form-control" rows="4" required
                              placeholder="Explain what is wrong (e.g. blurry ID photo, wrong TIN number, missing trade licence page)"></textarea>
                    <div class="form-text">Admin will review and notify the sales rep to fix and resubmit.</div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="submit" class="btn btn-danger">Mark invalid</button>
            </div>
        </form>
    </div>
</div>
<?php /**PATH /Users/mac/Desktop/jeje/minu/resources/views/entry-queue/_invalid-modal.blade.php ENDPATH**/ ?>