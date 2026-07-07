<?php $__env->startSection('title', 'Merchants'); ?>
<?php $__env->startSection('content'); ?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="mb-0">Merchant Applications</h4>
    <?php if (! (auth()->user()->isDataEntryOfficer())): ?>
    <div class="d-flex gap-2">
        <a href="<?php echo e(route('merchants.drafts')); ?>" class="btn btn-outline-secondary btn-sm">My Drafts</a>
        <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('create', App\Models\Merchant::class)): ?>
        <a href="<?php echo e(route('merchants.create')); ?>" class="btn btn-primary btn-sm">Register Merchant</a>
        <?php endif; ?>
    </div>
    <?php endif; ?>
</div>
<div class="card stat-card">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead class="table-light">
                <tr>
                    <th>Application ID</th>
                    <th>Trade Name</th>
                    <th>MSISDN</th>
                    <th>Status</th>
                    <th>Date</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $merchants; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $m): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr>
                    <td class="font-monospace small"><?php echo e($m->application_id); ?></td>
                    <td><?php echo e($m->registered_trade_name); ?></td>
                    <td><?php echo e($m->msisdn); ?></td>
                    <td><span class="badge <?php echo e($m->status->badgeClass()); ?>"><?php echo e($m->status->label()); ?></span></td>
                    <td class="text-muted small"><?php echo e($m->created_at->format('M d, Y')); ?></td>
                    <td><a href="<?php echo e(route('merchants.show', $m)); ?>" class="btn btn-sm btn-outline-primary">View</a></td>
                </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr><td colspan="6" class="text-center text-muted py-4">No applications yet</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
    <?php if($merchants->hasPages()): ?>
    <div class="card-footer"><?php echo e($merchants->links()); ?></div>
    <?php endif; ?>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /Users/mac/Desktop/jeje/minu/resources/views/merchants/index.blade.php ENDPATH**/ ?>