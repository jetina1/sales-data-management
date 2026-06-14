<div class="row g-3">
    <div class="col-md-6">
        <label class="form-label">Username *</label>
        <input type="text" name="username" class="form-control" value="<?php echo e(old('username', $employee->username ?? '')); ?>" required autocomplete="off">
        <div class="form-text">Used for login (stored uppercase).</div>
    </div>
    <div class="col-md-6">
        <label class="form-label">Display Name *</label>
        <input type="text" name="name" class="form-control" value="<?php echo e(old('name', $employee->name ?? '')); ?>" required>
    </div>
    <div class="col-md-6">
        <label class="form-label">Email *</label>
        <input type="email" name="email" class="form-control" value="<?php echo e(old('email', $employee->email ?? '')); ?>" required>
    </div>
    <div class="col-md-6">
        <label class="form-label">Phone</label>
        <input type="text" name="phone" class="form-control" value="<?php echo e(old('phone', $employee->phone ?? '')); ?>">
    </div>
    <div class="col-md-6">
        <label class="form-label">Password <?php echo e(isset($employee) ? '' : '*'); ?></label>
        <input type="password" name="password" class="form-control" <?php echo e(isset($employee) ? '' : 'required'); ?>>
    </div>
    <div class="col-md-6">
        <label class="form-label">Confirm Password</label>
        <input type="password" name="password_confirmation" class="form-control">
    </div>
    <div class="col-md-3">
        <label class="form-label">Role *</label>
        <select name="role" class="form-select" required>
            <?php $__currentLoopData = $roles; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $val => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <option value="<?php echo e($val); ?>" <?php if(old('role', $employee?->role->value ?? '') == $val): echo 'selected'; endif; ?>><?php echo e($label); ?></option>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </select>
    </div>
    <div class="col-md-3">
        <label class="form-label">Status *</label>
        <select name="employee_status" class="form-select" required>
            <option value="active" <?php if(old('employee_status', $employee?->employee_status->value ?? 'active') == 'active'): echo 'selected'; endif; ?>>Active</option>
            <option value="inactive" <?php if(old('employee_status', $employee?->employee_status->value ?? '') == 'inactive'): echo 'selected'; endif; ?>>Inactive</option>
        </select>
    </div>
    <?php echo $__env->make('employees._geography-fields', ['employee' => $employee ?? null, 'regions' => $regions], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
</div>
<?php /**PATH /Users/mac/Desktop/jeje/minu/resources/views/employees/_form.blade.php ENDPATH**/ ?>