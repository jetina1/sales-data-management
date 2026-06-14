<?php $__env->startSection('title', 'Notifications'); ?>
<?php $__env->startSection('content'); ?>
<div class="d-flex justify-content-between mb-4">
    <h4>Notifications</h4>
    <form action="<?php echo e(route('notifications.read-all')); ?>" method="POST"><?php echo csrf_field(); ?>
        <button class="btn btn-sm btn-outline-secondary">Mark all read</button>
    </form>
</div>
<div class="card stat-card">
    <div class="list-group list-group-flush">
        <?php $__empty_1 = true; $__currentLoopData = $notifications; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $n): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <form action="<?php echo e(route('notifications.read', $n->id)); ?>" method="POST" class="d-block m-0">
            <?php echo csrf_field(); ?>
            <button type="submit" class="list-group-item list-group-item-action w-100 text-start border-0 rounded-0 <?php echo e($n->read_at ? '' : 'fw-bold'); ?>">
                <?php echo e($n->data['message'] ?? 'Notification'); ?>

                <small class="text-muted d-block"><?php echo e($n->created_at->diffForHumans()); ?></small>
            </button>
        </form>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        <div class="list-group-item text-muted">No notifications</div>
        <?php endif; ?>
    </div>
    <div class="card-footer"><?php echo e($notifications->links()); ?></div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /Users/mac/Desktop/jeje/minu/resources/views/notifications/index.blade.php ENDPATH**/ ?>