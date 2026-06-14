<?php $__env->startSection('title', $employee->name); ?>
<?php $__env->startSection('content'); ?>
<div class="d-flex justify-content-between mb-4">
    <h4><?php echo e($employee->name); ?></h4>
    <div>
        <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('update', $employee)): ?><a href="<?php echo e(route('employees.edit', $employee)); ?>" class="btn btn-outline-primary btn-sm">Edit</a><?php endif; ?>
        <a href="<?php echo e(route('employees.index')); ?>" class="btn btn-light btn-sm">Back</a>
    </div>
</div>

<?php if(session('staff_credentials')): ?>
<div class="alert alert-success">
    <strong><?php echo e(session('staff_credentials.role')); ?> account created.</strong> Share these login details:
    <ul class="mb-0 mt-2">
        <li><strong>Username:</strong> <code><?php echo e(session('staff_credentials.username')); ?></code></li>
        <li><strong>Password:</strong> <code><?php echo e(session('staff_credentials.password')); ?></code></li>
        <li><strong>Phone:</strong> <code><?php echo e(session('staff_credentials.phone')); ?></code></li>
    </ul>
</div>
<?php elseif(session('sales_credentials')): ?>
<div class="alert alert-success">
    <strong>Sales account created.</strong> Share these login details:
    <ul class="mb-0 mt-2">
        <li><strong>Username:</strong> <code><?php echo e(session('sales_credentials.username')); ?></code></li>
        <li><strong>Password:</strong> <code><?php echo e(session('sales_credentials.password')); ?></code></li>
        <li><strong>Phone:</strong> <code><?php echo e(session('sales_credentials.phone')); ?></code></li>
    </ul>
</div>
<?php endif; ?>

<div class="row g-4">
    <div class="col-md-4">
        <div class="card stat-card">
            <div class="card-body">
                <?php if($employee->username): ?>
                <p><strong>Username:</strong> <code><?php echo e($employee->username); ?></code></p>
                <?php endif; ?>
                <p><strong>Email:</strong> <?php echo e($employee->email); ?></p>
                <p><strong>Phone:</strong> <?php echo e($employee->phone ?? '-'); ?></p>
                <p><strong>Role:</strong> <?php echo e($employee->role->label()); ?></p>
                <p><strong>Status:</strong> <?php echo e($employee->employee_status->label()); ?></p>
                <p><strong>Region:</strong> <?php echo e($employee->region?->name ?? '-'); ?></p>
                <p><strong>Zone:</strong> <?php echo e($employee->zone?->name ?? '-'); ?></p>
                <p><strong>District:</strong> <?php echo e($employee->district?->name ?? '-'); ?></p>
                <?php if($employee->contract_path): ?>
                <p class="mb-0">
                    <strong>Contract:</strong>
                    <a href="<?php echo e(route('employees.contract', $employee)); ?>" class="btn btn-sm btn-outline-secondary ms-1">Download</a>
                </p>
                <?php endif; ?>
            </div>
        </div>
    </div>
    <div class="col-md-8">
        <div class="row g-3 mb-4">
            <?php $__currentLoopData = [['total_records','Total Records'],['approved','Approved'],['rejected','Rejected'],['pending','Pending']]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as [$key, $label]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="col-6 col-md-3">
                <div class="card stat-card text-center p-3">
                    <div class="text-muted small"><?php echo e($label); ?></div>
                    <div class="fs-4 fw-bold"><?php echo e($stats[$key]); ?></div>
                </div>
            </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            <div class="col-6 col-md-3">
                <div class="card stat-card text-center p-3">
                    <div class="text-muted small">Approval Rate</div>
                    <div class="fs-4 fw-bold"><?php echo e($stats['approval_rate']); ?>%</div>
                </div>
            </div>
        </div>
        <div class="card stat-card">
            <div class="card-header bg-white"><strong>Activity History</strong></div>
            <div class="list-group list-group-flush">
                <?php $__empty_1 = true; $__currentLoopData = $activity; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $log): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <div class="list-group-item">
                    <span class="badge bg-secondary"><?php echo e($log->action->value); ?></span>
                    <?php echo e($log->description ?? 'Action performed'); ?>

                    <small class="text-muted float-end"><?php echo e($log->created_at->diffForHumans()); ?></small>
                </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <div class="list-group-item text-muted">No activity recorded</div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /Users/mac/Desktop/jeje/minu/resources/views/employees/show.blade.php ENDPATH**/ ?>