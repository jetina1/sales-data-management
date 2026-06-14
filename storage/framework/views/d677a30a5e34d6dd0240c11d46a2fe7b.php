<?php $__env->startSection('title', 'Operator Setup'); ?>

<?php $__env->startSection('content'); ?>
<div class="d-flex justify-content-between align-items-start mb-4 flex-wrap gap-2">
    <div>
        <h4 class="mb-1">Operator Setup</h4>
        <p class="text-muted small mb-0">
            <?php if(auth()->user()->isDataEntryOfficer()): ?>
                Create operators for organizations you have entered and marked submitted.
            <?php else: ?>
                Create operators for organizations after data entry has been marked submitted.
            <?php endif; ?>
        </p>
    </div>
</div>

<div class="row g-3 mb-4">
    <?php $__currentLoopData = [
        ['label' => 'Submitted organizations', 'value' => $stats['submitted'], 'color' => 'primary'],
        ['label' => 'Operators created', 'value' => $stats['with_operators'], 'color' => 'success'],
        ['label' => 'Pending operator setup', 'value' => $stats['pending_operators'], 'color' => 'warning'],
        ['label' => 'Total operators', 'value' => $stats['total_operators'], 'color' => 'info'],
    ]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $card): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
    <div class="col-6 col-md-3">
        <div class="card stat-card h-100">
            <div class="card-body py-3">
                <div class="text-muted small"><?php echo e($card['label']); ?></div>
                <div class="fs-4 fw-bold text-<?php echo e($card['color']); ?>"><?php echo e(number_format($card['value'])); ?></div>
            </div>
        </div>
    </div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</div>

<div class="card stat-card mb-4">
    <div class="card-body">
        <form method="GET" class="row g-2 align-items-end">
            <div class="col-md-5">
                <label class="form-label small text-muted mb-1">Search</label>
                <input type="text" name="q" class="form-control form-control-sm" placeholder="Organization, reference, agent name..." value="<?php echo e(request('q')); ?>">
            </div>
            <div class="col-md-4">
                <label class="form-label small text-muted mb-1">Filter</label>
                <select name="filter" class="form-select form-select-sm">
                    <option value="">All submitted</option>
                    <option value="pending" <?php if(request('filter') === 'pending'): echo 'selected'; endif; ?>>Pending operator setup</option>
                    <option value="created" <?php if(request('filter') === 'created'): echo 'selected'; endif; ?>>Has operators</option>
                </select>
            </div>
            <div class="col-md-3">
                <button type="submit" class="btn btn-sm btn-primary w-100">Apply</button>
            </div>
        </form>
    </div>
</div>

<div class="card stat-card">
    <div class="card-header bg-white"><strong>Submitted organizations</strong></div>
    <div class="table-responsive">
        <table class="table table-hover mb-0 align-middle">
            <thead class="table-light">
                <tr>
                    <th>Registration</th>
                    <th>Organization</th>
                    <th>Type</th>
                    <th>Short code</th>
                    <th>Submitted</th>
                    <th>Operators</th>
                    <th>Status</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $registrations; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $registration): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <?php $queue = $registration->queueItem; ?>
                <tr>
                    <td class="font-monospace small"><?php echo e($registration->reference_code); ?></td>
                    <td>
                        <div class="fw-semibold"><?php echo e($registration->organization_name); ?></div>
                        <?php if($registration->agent_name): ?>
                        <div class="small text-muted"><?php echo e($registration->agent_name); ?></div>
                        <?php endif; ?>
                    </td>
                    <td><span class="badge bg-info"><?php echo e($registration->type->label()); ?></span></td>
                    <td class="font-monospace small">
                        <?php echo e($queue?->external_reference ?? $registration->displayShortCode() ?? '—'); ?>

                    </td>
                    <td class="small text-muted"><?php echo e($queue?->submitted_at?->format('M d, Y') ?? '—'); ?></td>
                    <td>
                        <span class="badge bg-secondary"><?php echo e($registration->operators_count); ?></span>
                    </td>
                    <td>
                        <?php if($registration->operators_count > 0): ?>
                        <span class="badge bg-success">Operator created</span>
                        <?php else: ?>
                        <span class="badge bg-warning text-dark">Pending</span>
                        <?php endif; ?>
                    </td>
                    <td class="text-end">
                        <a href="<?php echo e(route('operators.show', $registration)); ?>" class="btn btn-sm btn-outline-primary">
                            <?php echo e($registration->operators_count > 0 ? 'Manage' : 'Create operator'); ?>

                        </a>
                    </td>
                </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr>
                    <td colspan="8" class="text-center text-muted py-5">
                        No submitted organizations ready for operator setup.
                    </td>
                </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
    <?php if($registrations->hasPages()): ?>
    <div class="card-footer"><?php echo e($registrations->links()); ?></div>
    <?php endif; ?>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /Users/mac/Desktop/jeje/minu/resources/views/operators/index.blade.php ENDPATH**/ ?>