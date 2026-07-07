<?php $__env->startSection('title', 'Registrations'); ?>
<?php $__env->startSection('content'); ?>
<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
    <div>
        <h4 class="mb-1"><?php if(!empty($isTeamView)): ?> Registered Agent <?php else: ?> Registrations <?php endif; ?></h4>
        <p class="text-muted small mb-0">
            <?php if(!empty($isTeamView)): ?>
                Agent submissions from your sales team — review and mark invalid when data is wrong
            <?php else: ?>
                Agent and merchant submissions from the field
            <?php endif; ?>
        </p>
    </div>
    <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('create', App\Models\SalesRegistration::class)): ?>
    <a href="<?php echo e(route('sales.register')); ?>" class="btn btn-primary btn-sm">New registration</a>
    <?php endif; ?>
</div>
<div class="card stat-card">
    <div class="table-responsive">
        <table class="table table-hover mb-0 align-middle">
            <thead class="table-light">
                <tr>
                    <th>Reference</th>
                    <th>Type</th>
                    <th>Organization</th>
                    <th>Short code</th>
                    <th><?php echo e(!empty($isTeamView) ? 'Created by' : 'Sales rep'); ?></th>
                    <th>Status</th>
                    <th>Date</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $registrations; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $r): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr>
                    <td class="font-monospace small"><?php echo e($r->reference_code); ?></td>
                    <td><span class="badge bg-info"><?php echo e($r->type->label()); ?></span></td>
                    <td><?php echo e($r->organization_name); ?></td>
                    <td class="font-monospace small"><?php echo e($r->displayShortCode() ?? '—'); ?></td>
                    <td class="small"><?php echo e($r->salesRep->name); ?></td>
                    <td><span class="badge <?php echo e($r->statusBadgeClass()); ?>"><?php echo e($r->statusLabel()); ?></span></td>
                    <td class="small text-muted"><?php echo e($r->registration_date->format('M d, Y')); ?></td>
                    <td class="text-end">
                        <?php if($r->isReturnedForCorrection() && auth()->id() === $r->sales_rep_id): ?>
                        <a href="<?php echo e(route('sales.register', ['correction' => $r->id])); ?>" class="btn btn-sm btn-danger">Correct</a>
                        <?php endif; ?>
                        <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('markInvalid', $r)): ?>
                        <button type="button" class="btn btn-sm btn-outline-danger" data-bs-toggle="modal" data-bs-target="#invalidModal<?php echo e($r->id); ?>">Invalid</button>
                        <?php endif; ?>
                        <a href="<?php echo e(route('sales.registrations.show', $r)); ?>" class="btn btn-sm btn-outline-primary">View</a>
                    </td>
                </tr>
                <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('markInvalid', $r)): ?>
                <?php echo $__env->make('sales._invalid-modal', ['registration' => $r], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                <?php endif; ?>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr><td colspan="8" class="text-center text-muted py-5">
                    <?php if(!empty($isTeamView)): ?>
                        No agent registrations from your sales team yet
                    <?php else: ?>
                        No registrations yet
                    <?php endif; ?>
                </td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
    <?php if($registrations->hasPages()): ?>
    <div class="card-footer"><?php echo e($registrations->links()); ?></div>
    <?php endif; ?>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /Users/mac/Desktop/jeje/minu/resources/views/sales/index.blade.php ENDPATH**/ ?>