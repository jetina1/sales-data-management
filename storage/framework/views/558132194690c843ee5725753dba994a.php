<?php $__env->startSection('title', 'Register Staff'); ?>
<?php $__env->startSection('content'); ?>
<div class="d-flex justify-content-between align-items-start mb-4 flex-wrap gap-2">
    <div>
        <h4 class="mb-1">Register Staff</h4>
        <p class="text-muted small mb-0">
            <?php if($usesManagerGeography ?? false): ?>
                Create a sales account in your assigned area — username and password are generated automatically.
            <?php else: ?>
                Create a sales, data entry, or admin account — username and password are generated automatically.
            <?php endif; ?>
        </p>
    </div>
    <a href="<?php echo e(route('employees.index')); ?>" class="btn btn-sm btn-outline-secondary">Back to Employees</a>
</div>

<?php if($errors->any()): ?>
<div class="alert alert-danger">
    <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><div><?php echo e($error); ?></div><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</div>
<?php endif; ?>

<div class="row g-4">
    <div class="col-lg-7">
        <div class="card stat-card">
            <div class="card-body">
                <form method="POST" action="<?php echo e(route('employees.sales.store')); ?>" enctype="multipart/form-data" id="staff-register-form">
                    <?php echo csrf_field(); ?>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">First name *</label>
                            <input type="text" name="first_name" id="first_name" class="form-control" value="<?php echo e(old('first_name')); ?>" required autofocus>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Last name *</label>
                            <input type="text" name="last_name" id="last_name" class="form-control" value="<?php echo e(old('last_name')); ?>" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Phone number *</label>
                            <input type="tel" name="phone" id="phone" class="form-control" value="<?php echo e(old('phone')); ?>" required placeholder="+251920128232">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Role *</label>
                            <select name="role" id="role" class="form-select" required>
                                <option value="">Select role</option>
                                <?php $__currentLoopData = $roles; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $value => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($value); ?>" <?php if(old('role') === $value): echo 'selected'; endif; ?>><?php echo e($label); ?></option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select>
                        </div>
                        <?php if (! ($usesManagerGeography ?? false)): ?>
                        <?php echo $__env->make('employees._geography-fields', [
                            'regions' => $regions,
                            'required' => false,
                            'showSalesManagerGeographyNote' => false,
                            'showGeographyRequiredScript' => false,
                        ], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                        <?php endif; ?>
                        <div class="col-md-6">
                            <label class="form-label">Username</label>
                            <input type="text" id="generated-username" class="form-control font-monospace bg-light" value="—" readonly tabindex="-1" aria-readonly="true">
                            <div class="form-text">Auto-generated from first name, phone, and role.</div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Password</label>
                            <input type="text" id="generated-password" class="form-control font-monospace bg-light" value="—" readonly tabindex="-1" aria-readonly="true">
                            <div class="form-text">Auto-generated — first name in capitals + 1234.</div>
                        </div>
                        <div class="col-12">
                            <label class="form-label">Contract form *</label>
                            <input type="file" name="contract" class="form-control" accept=".pdf,image/*" required>
                            <div class="form-text">Upload signed contract (PDF or image).</div>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary mt-4">Create Account</button>
                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-5">
        <div class="card stat-card border-primary border-opacity-25">
            <div class="card-body">
                <h6 class="text-primary mb-3">Generated credentials (preview)</h6>
                <p class="small text-muted mb-3">Share these with the user after creation.</p>
                <dl class="row mb-0 small">
                    <dt class="col-sm-4">Username</dt>
                    <dd class="col-sm-8 font-monospace" id="preview-username">—</dd>
                    <dt class="col-sm-4">Password</dt>
                    <dd class="col-sm-8 font-monospace" id="preview-password">—</dd>
                </dl>
                <hr>
                <ul class="small text-muted mb-0 ps-3">
                    <li id="username-rule">Sales / data entry username = first name in capitals + last 2 phone digits</li>
                    <li>Admin username = first name in capitals + <code>AR</code></li>
                    <li>Password = first name in capitals + <code>1234</code> (all roles)</li>
                    <li>Login with username or phone + password</li>
                </ul>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script src="<?php echo e(asset('js/sales-register-preview.js')); ?>"></script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /Users/mac/Desktop/jeje/minu/resources/views/employees/create-sales.blade.php ENDPATH**/ ?>