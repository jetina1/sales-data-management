<?php $__env->startSection('title', 'My Drafts'); ?>
<?php $__env->startSection('content'); ?>
<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
    <div>
        <h4 class="mb-0">My Drafts</h4>
        <p class="text-muted small mb-0">Incomplete agent and merchant registrations — tap Continue to finish</p>
    </div>
    <a href="<?php echo e(route('sales.register')); ?>" class="btn btn-primary btn-sm">New registration</a>
</div>
<div class="card stat-card">
    <div class="table-responsive">
        <table class="table table-hover mb-0 align-middle">
            <thead class="table-light">
                <tr>
                    <th>Reference</th>
                    <th>Type</th>
                    <th>Organization</th>
                    <th>Updated</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $drafts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $draft): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr>
                    <td class="font-monospace small"><?php echo e($draft->reference_code); ?></td>
                    <td><span class="badge bg-info"><?php echo e($draft->type->label()); ?></span></td>
                    <td><?php echo e($draft->organization_name); ?></td>
                    <td class="text-muted small"><?php echo e($draft->updated_at->format('M d, Y H:i')); ?></td>
                    <td class="text-end">
                        <a href="<?php echo e(route('sales.register', ['draft' => $draft->id])); ?>" class="btn btn-sm btn-primary">Continue</a>
                        <form method="POST" action="<?php echo e(route('sales.registrations.destroy', $draft)); ?>" class="d-inline"
                              onsubmit="return confirm('Delete this draft?')">
                            <?php echo csrf_field(); ?>
                            <?php echo method_field('DELETE'); ?>
                            <button type="submit" class="btn btn-sm btn-outline-danger">Delete</button>
                        </form>
                    </td>
                </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr><td colspan="5" class="text-center text-muted py-5">No drafts yet. Start a registration and your progress will be saved automatically.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
    <?php if($drafts->hasPages()): ?>
    <div class="card-footer"><?php echo e($drafts->links()); ?></div>
    <?php endif; ?>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /Users/mac/Desktop/jeje/minu/resources/views/sales/drafts.blade.php ENDPATH**/ ?>