<?php $__env->startSection('title', 'Workflow Overview'); ?>
<?php $__env->startSection('content'); ?>
<?php $s = $tracking['summary']; ?>
<div class="d-flex justify-content-between align-items-start mb-4 flex-wrap gap-2">
    <div>
        <h4 class="mb-1">Sales & Data Entry Overview</h4>
        <p class="text-muted small mb-0">Monitor collector submissions and data entry progress.</p>
    </div>
    <div class="d-flex gap-2">
        <a href="<?php echo e(route('entry-queue.distribute')); ?>" class="btn btn-primary btn-sm">Distribute queue</a>
        <a href="<?php echo e(route('sales.register')); ?>" class="btn btn-outline-primary btn-sm">Register agent / merchant</a>
    </div>
</div>

<div class="row g-3 mb-4">
    <?php $__currentLoopData = [
        ['label'=>'Total collected','value'=>$s['total_collected'],'color'=>'primary'],
        ['label'=>'Awaiting assignment','value'=>$s['awaiting_assignment'],'color'=>'warning'],
        ['label'=>'In progress','value'=>$s['in_progress'],'color'=>'info'],
        ['label'=>'Entered','value'=>$s['entered'],'color'=>'success'],
        ['label'=>'Entered today','value'=>$s['entered_today'],'color'=>'success'],
        ['label'=>'Invalid forms','value'=>$s['invalid'],'color'=>'danger'],
        ['label'=>'Awaiting notify','value'=>$s['invalid_awaiting_notify'],'color'=>'danger'],
        ['label'=>'Sales notified','value'=>$s['invalid_notified'],'color'=>'secondary'],
    ]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $card): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
    <div class="col-6 col-md-3 col-xl">
        <div class="card stat-card h-100">
            <div class="card-body py-3">
                <div class="text-muted small"><?php echo e($card['label']); ?></div>
                <div class="fs-4 fw-bold text-<?php echo e($card['color']); ?>"><?php echo e(number_format($card['value'])); ?></div>
            </div>
        </div>
    </div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</div>

<?php if(($tracking['invalid_items'] ?? collect())->isNotEmpty()): ?>
<div class="card stat-card mb-4 border-danger border-opacity-25">
    <div class="card-header bg-white d-flex justify-content-between align-items-center">
        <strong class="text-danger"><i class="bi bi-exclamation-octagon me-1"></i> Invalid forms</strong>
        <a href="<?php echo e(route('entry-queue.invalid')); ?>" class="btn btn-sm btn-outline-danger">View all</a>
    </div>
    <div class="table-responsive">
        <table class="table table-hover mb-0 align-middle">
            <thead class="table-light">
                <tr>
                    <th>Registration</th>
                    <th>Organization</th>
                    <th>Sales rep</th>
                    <th>Marked by</th>
                    <th>Reason</th>
                    <th>Notified</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php $__currentLoopData = $tracking['invalid_items']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <?php $reg = $item->salesRegistration; ?>
                <tr>
                    <td class="font-monospace small"><?php echo e($reg?->reference_code ?? $item->reference_code); ?></td>
                    <td><?php echo e($reg?->organization_name ?? $item->title); ?></td>
                    <td class="small"><?php echo e($reg?->salesRep?->name ?? '—'); ?></td>
                    <td class="small"><?php echo e($item->invalidatedBy?->name ?? '—'); ?></td>
                    <td class="small" style="max-width:240px"><?php echo e($item->invalid_reason); ?></td>
                    <td class="small">
                        <?php if($item->sales_notified_at): ?>
                        <span class="text-success"><?php echo e($item->sales_notified_at->format('M d, H:i')); ?></span>
                        <?php else: ?>
                        <span class="badge bg-danger">Pending</span>
                        <?php endif; ?>
                    </td>
                    <td class="text-end">
                        <div class="d-flex flex-wrap gap-1 justify-content-end">
                            <a href="<?php echo e(route('entry-queue.form', $item)); ?>" class="btn btn-sm btn-outline-primary">View</a>
                            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('notifySales', $item)): ?>
                            <?php if(! $item->sales_notified_at): ?>
                            <form method="POST" action="<?php echo e(route('entry-queue.notify-sales', $item)); ?>" class="d-inline"
                                  onsubmit="return confirm('Notify sales to correct this registration?')"><?php echo csrf_field(); ?>
                                <button type="submit" class="btn btn-sm btn-danger">Notify sales</button>
                            </form>
                            <?php endif; ?>
                            <?php endif; ?>
                        </div>
                    </td>
                </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </tbody>
        </table>
    </div>
</div>
<?php endif; ?>

<div class="row g-4">
    <div class="col-lg-6">
        <div class="card stat-card h-100">
            <div class="card-header bg-white"><strong>Sales reps</strong></div>
            <div class="table-responsive">
                <table class="table table-sm mb-0">
                    <thead><tr><th>Name</th><th>Collected</th><th>Awaiting</th><th>Entered</th></tr></thead>
                    <tbody>
                        <?php $__currentLoopData = $tracking['collectors']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $c): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <tr>
                            <td><?php echo e($c['name']); ?></td>
                            <td><?php echo e($c['collected']); ?></td>
                            <td><?php echo e($c['awaiting_entry']); ?></td>
                            <td><?php echo e($c['entered']); ?></td>
                        </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="col-lg-6">
        <div class="card stat-card h-100">
            <div class="card-header bg-white"><strong>Data entry officers</strong></div>
            <div class="table-responsive">
                <table class="table table-sm mb-0">
                    <thead><tr><th>Name</th><th>Assigned</th><th>In progress</th><th>Entered</th></tr></thead>
                    <tbody>
                        <?php $__currentLoopData = $tracking['officers']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $o): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <tr>
                            <td><?php echo e($o['name']); ?></td>
                            <td><?php echo e($o['assigned']); ?></td>
                            <td><?php echo e($o['in_progress']); ?></td>
                            <td><?php echo e($o['entered']); ?></td>
                        </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /Users/mac/Desktop/jeje/minu/resources/views/entry-queue/tracking.blade.php ENDPATH**/ ?>