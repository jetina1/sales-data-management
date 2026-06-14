<?php $__env->startSection('title', 'Employees'); ?>
<?php $__env->startSection('content'); ?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="mb-1">Employees</h4>
        <p class="text-muted small mb-0">
            <?php if(auth()->user()->isSalesManager()): ?>
                Manage your sales team — register new sales staff and update their details.
            <?php else: ?>
                All staff — sales, data entry, supervisors, and admins.
            <?php endif; ?>
        </p>
    </div>
    <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('create', App\Models\User::class)): ?>
    <div class="d-flex gap-2">
        <a href="<?php echo e(route('employees.sales.create')); ?>" class="btn btn-primary"><i class="bi bi-person-plus"></i> Register Staff</a>
        <?php if(auth()->user()->isAdmin()): ?>
        <a href="<?php echo e(route('employees.create')); ?>" class="btn btn-outline-primary"><i class="bi bi-plus-lg"></i> Add Employee</a>
        <?php endif; ?>
    </div>
    <?php endif; ?>
</div>
<div class="card stat-card mb-4">
    <div class="card-body">
        <form method="GET" action="<?php echo e(route('employees.index')); ?>" class="row g-2 align-items-end">
            <div class="col-md-3">
                <label class="form-label small text-muted mb-1">Search</label>
                <input type="text" name="search" class="form-control form-control-sm" placeholder="Name, username, phone..." value="<?php echo e($filters['search'] ?? ''); ?>">
            </div>
            <div class="col-md-2">
                <label class="form-label small text-muted mb-1">Parent org code</label>
                <input type="text" name="parent_short_code" class="form-control form-control-sm" placeholder="e.g. 405900" value="<?php echo e($filters['parent_short_code'] ?? ''); ?>">
            </div>
            <div class="col-md-2">
                <label class="form-label small text-muted mb-1">Role</label>
                <select name="role" class="form-select form-select-sm">
                    <option value="">All Roles</option>
                    <?php $__currentLoopData = $roles; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $val => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($val); ?>" <?php if(($filters['role'] ?? '') == $val): echo 'selected'; endif; ?>><?php echo e($label); ?></option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label small text-muted mb-1">Status</label>
                <select name="employee_status" class="form-select form-select-sm">
                    <option value="">All Status</option>
                    <option value="active" <?php if(($filters['employee_status'] ?? '') == 'active'): echo 'selected'; endif; ?>>Active</option>
                    <option value="inactive" <?php if(($filters['employee_status'] ?? '') == 'inactive'): echo 'selected'; endif; ?>>Inactive</option>
                </select>
            </div>
            <?php echo $__env->make('employees._geography-fields', [
                'regions' => $regions,
                'filters' => $filters,
                'small' => true,
                'colClass' => 'col-md-2',
                'regionLabel' => 'Region',
                'zoneLabel' => 'Zone',
                'districtLabel' => 'Area',
                'regionPlaceholder' => 'All Regions',
                'zonePlaceholder' => 'All Zones',
                'districtPlaceholder' => 'All Areas',
            ], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
            <div class="col-md-1">
                <button type="submit" class="btn btn-sm btn-secondary w-100">Filter</button>
            </div>
            <div class="col-md-1">
                <a href="<?php echo e(route('employees.index')); ?>" class="btn btn-sm btn-outline-secondary w-100">Clear</a>
            </div>
        </form>
    </div>
</div>
<div class="card stat-card">
    <div class="table-responsive">
        <table class="table table-hover mb-0 align-middle">
            <thead class="table-light">
                <tr>
                    <th>Name</th>
                    <th>Username</th>
                    <th>Phone</th>
                    <th>Role</th>
                    <th>Region / Area</th>
                    <th>Parent org codes</th>
                    <th>Status</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $employees; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $e): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <?php
                    $parentCodes = $e->salesRegistrations
                        ->pluck('parent_short_code')
                        ->filter()
                        ->unique()
                        ->values();
                ?>
                <tr>
                    <td>
                        <div class="fw-semibold"><?php echo e($e->name); ?></div>
                        <div class="text-muted small"><?php echo e($e->email); ?></div>
                    </td>
                    <td class="font-monospace small"><?php echo e($e->username ?? '—'); ?></td>
                    <td class="small"><?php echo e($e->phone ?? '—'); ?></td>
                    <td><span class="badge bg-info"><?php echo e($e->role->label()); ?></span></td>
                    <td class="small">
                        <?php echo e($e->region?->name ?? '—'); ?>

                        <?php if($e->district?->name): ?>
                        <span class="text-muted">/ <?php echo e($e->district->name); ?></span>
                        <?php endif; ?>
                    </td>
                    <td class="small font-monospace">
                        <?php if($parentCodes->isNotEmpty()): ?>
                            <?php echo e($parentCodes->take(3)->join(', ')); ?>

                            <?php if($parentCodes->count() > 3): ?>
                            <span class="text-muted">+<?php echo e($parentCodes->count() - 3); ?></span>
                            <?php endif; ?>
                        <?php else: ?>
                            —
                        <?php endif; ?>
                    </td>
                    <td><span class="badge <?php echo e($e->employee_status->value === 'active' ? 'bg-success' : 'bg-secondary'); ?>"><?php echo e($e->employee_status->label()); ?></span></td>
                    <td><a href="<?php echo e(route('employees.show', $e)); ?>" class="btn btn-sm btn-outline-primary">View</a></td>
                </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr><td colspan="8" class="text-center text-muted py-4">No employees found</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
    <div class="card-footer"><?php echo e($employees->links()); ?></div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /Users/mac/Desktop/jeje/minu/resources/views/employees/index.blade.php ENDPATH**/ ?>