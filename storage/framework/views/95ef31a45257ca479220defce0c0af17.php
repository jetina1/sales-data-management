<?php
    /** @var \App\Models\DataEntryQueueItem $item */
?>
<div class="d-flex flex-wrap gap-1 justify-content-end">
    <a href="<?php echo e(route('entry-queue.form', $item)); ?>" class="btn btn-sm btn-outline-primary">View form</a>
    <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('updateStatus', $item)): ?>
    <?php if($item->status === App\Enums\DataEntryQueueStatus::Todo): ?>
    <form method="POST" action="<?php echo e(route('entry-queue.status', $item)); ?>" class="d-inline"><?php echo csrf_field(); ?>
        <input type="hidden" name="status" value="doing">
        <button type="submit" class="btn btn-sm btn-primary">Start</button>
    </form>
    <?php endif; ?>
    <?php if($item->status === App\Enums\DataEntryQueueStatus::Doing): ?>
    <button type="button" class="btn btn-sm btn-success" data-bs-toggle="modal" data-bs-target="#submitModal<?php echo e($item->id); ?>">Submitted</button>
    <button type="button" class="btn btn-sm btn-outline-danger" data-bs-toggle="modal" data-bs-target="#invalidModal<?php echo e($item->id); ?>">Invalid</button>
    <?php endif; ?>
    <?php endif; ?>
    <?php if($item->status === App\Enums\DataEntryQueueStatus::Submitted && $item->salesRegistration): ?>
        <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('createOperator', $item->salesRegistration)): ?>
        <a href="<?php echo e(route('operators.show', $item->salesRegistration)); ?>" class="btn btn-sm btn-success">
            <?php echo e($item->salesRegistration->operators()->exists() ? 'Manage operators' : 'Create operator'); ?>

        </a>
        <?php endif; ?>
    <?php endif; ?>
</div>
<?php /**PATH /Users/mac/Desktop/jeje/minu/resources/views/entry-queue/_item-actions.blade.php ENDPATH**/ ?>