<?php $__env->startSection('title', 'Edit Employee'); ?>
<?php $__env->startSection('content'); ?>
<h4 class="mb-4">Edit Employee</h4>
<div class="card stat-card">
    <div class="card-body">
        <form method="POST" action="<?php echo e(route('employees.update', $employee)); ?>"><?php echo csrf_field(); ?> <?php echo method_field('PUT'); ?>
            <?php echo $__env->make('employees._form', ['employee' => $employee], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
            <button type="submit" class="btn btn-primary mt-3">Update</button>
            <a href="<?php echo e(route('employees.show', $employee)); ?>" class="btn btn-light mt-3">Cancel</a>
        </form>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /Users/mac/Desktop/jeje/minu/resources/views/employees/edit.blade.php ENDPATH**/ ?>