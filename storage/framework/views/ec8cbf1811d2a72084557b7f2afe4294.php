<?php $__env->startSection('title', 'Add Employee'); ?>
<?php $__env->startSection('content'); ?>
<h4 class="mb-4">Add Employee</h4>
<div class="card stat-card">
    <div class="card-body">
        <form method="POST" action="<?php echo e(route('employees.store')); ?>"><?php echo csrf_field(); ?>
            <?php echo $__env->make('employees._form', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
            <button type="submit" class="btn btn-primary mt-3">Create Employee</button>
            <a href="<?php echo e(route('employees.index')); ?>" class="btn btn-light mt-3">Cancel</a>
        </form>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /Users/mac/Desktop/jeje/minu/resources/views/employees/create.blade.php ENDPATH**/ ?>