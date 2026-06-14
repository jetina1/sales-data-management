<?php
    /** @var array{min:int,max:int,total:int,used:int,available:int,low_quota:bool,threshold:int,range_label:string} $shortCodeQuota */
?>
<?php if($shortCodeQuota['low_quota']): ?>
    <?php echo $__env->make('entry-queue._short-code-quota-warning', ['shortCodeQuota' => $shortCodeQuota], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
<?php else: ?>
<div class="alert alert-light border py-2 mb-4">
    <div>
        <strong>CBE short code quota:</strong>
        <?php echo e($shortCodeQuota['available']); ?> of <?php echo e($shortCodeQuota['total']); ?> available
        (range <?php echo e($shortCodeQuota['range_label']); ?>)
    </div>
</div>
<?php endif; ?>
<?php /**PATH /Users/mac/Desktop/jeje/minu/resources/views/entry-queue/_short-code-quota.blade.php ENDPATH**/ ?>