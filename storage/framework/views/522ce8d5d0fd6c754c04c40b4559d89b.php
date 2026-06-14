<?php $__env->startSection('title', 'Data Entry Status'); ?>
<?php $__env->startSection('content'); ?>
<div class="d-flex justify-content-between align-items-start mb-4 flex-wrap gap-2">
    <div>
        <h4 class="mb-1">Data Entry Status</h4>
        <p class="text-muted small mb-0">Track registrations sent for data entry.</p>
    </div>
    <a href="<?php echo e(route('sales.register')); ?>" class="btn btn-primary btn-sm"><i class="bi bi-person-plus me-1"></i> New registration</a>
</div>

<div class="row g-3 mb-4">
    <?php $__currentLoopData = [
        ['label'=>'Awaiting assignment','value'=>$stats['unassigned'] ?? 0,'color'=>'warning'],
        ['label'=>'To Do','value'=>$stats['todo'],'color'=>'secondary'],
        ['label'=>'In Progress','value'=>$stats['doing'],'color'=>'info'],
        ['label'=>'Entered','value'=>$stats['submitted'],'color'=>'success'],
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

<div class="card stat-card">
    <div class="card-header bg-white"><strong>Registrations list</strong></div>
    <div class="table-responsive">
        <table class="table table-hover mb-0 align-middle">
            <thead class="table-light">
                <tr>
                    <th>Queue ref</th>
                    <th>Registration</th>
                    <th>Name</th>
                    <th>Type</th>
                    <th>Short code</th>
                    <th>Status</th>
                    <th>Assigned to</th>
                    <th>Submitted</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <?php $reg = $item->salesRegistration; ?>
                <tr>
                    <td class="font-monospace small"><?php echo e($item->reference_code); ?></td>
                    <td class="font-monospace small text-muted"><?php echo e($reg?->reference_code ?? '—'); ?></td>
                    <td>
                        <?php if($reg): ?>
                        <?php echo e($reg->agent_name ?: $reg->organization_name); ?>

                        <?php else: ?>
                        <?php echo e($item->title); ?>

                        <?php endif; ?>
                    </td>
                    <td>
                        <?php if($reg): ?>
                        <span class="badge bg-info"><?php echo e($reg->type->label()); ?></span>
                        <?php else: ?>
                        —
                        <?php endif; ?>
                    </td>
                    <td class="font-monospace small">
                        <?php echo e($item->external_reference ?? $reg?->displayShortCode() ?? '—'); ?>

                    </td>
                    <td>
                        <?php if($reg && $reg->isReturnedForCorrection()): ?>
                        <span class="badge bg-danger">Needs correction</span>
                        <?php else: ?>
                        <span class="badge <?php echo e($item->status->badgeClass()); ?>"><?php echo e($item->status->label()); ?></span>
                        <?php endif; ?>
                    </td>
                    <td class="small"><?php echo e($item->assignee?->name ?? '—'); ?></td>
                    <td class="small text-muted"><?php echo e($item->submitted_at?->format('M d, Y') ?? '—'); ?></td>
                    <td class="text-end">
                        <?php if($reg): ?>
                            <?php if($reg->isReturnedForCorrection()): ?>
                            <a href="<?php echo e(route('sales.register', ['correction' => $reg->id])); ?>" class="btn btn-sm btn-danger">Correct</a>
                            <?php endif; ?>
                        <a href="<?php echo e(route('sales.registrations.show', $reg)); ?>" class="btn btn-sm btn-outline-primary">View</a>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr><td colspan="9" class="text-center text-muted py-5">No registrations in data entry yet.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
    <?php if($items->hasPages()): ?>
    <div class="card-footer"><?php echo e($items->links()); ?></div>
    <?php endif; ?>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /Users/mac/Desktop/jeje/minu/resources/views/entry-queue/submissions.blade.php ENDPATH**/ ?>