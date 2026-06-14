<?php $__env->startSection('title', 'Data Entry Queue'); ?>

<?php $__env->startPush('styles'); ?>
<style>
    .entry-column {
        min-height: 280px;
        max-height: 65vh;
        overflow-y: auto;
        transition: background-color .15s ease;
    }
    .entry-column--over {
        background: rgba(37, 99, 235, .06);
        outline: 2px dashed rgba(37, 99, 235, .35);
        outline-offset: -4px;
        border-radius: .5rem;
    }
    .entry-card {
        cursor: grab;
        border: 1px solid #e5e7eb;
        box-shadow: 0 1px 2px rgba(0, 0, 0, .05);
    }
    .entry-card:active { cursor: grabbing; }
</style>
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>
<div class="d-flex justify-content-between align-items-start mb-4 flex-wrap gap-2">
    <div>
        <h4 class="mb-1">Data Entry Workbench</h4>
        <p class="text-muted small mb-0">
            All assigned agents in the list table. Open the form, copy fields into CBE, then update status.
        </p>
    </div>
</div>

<?php echo $__env->make('entry-queue._short-code-quota', ['shortCodeQuota' => $shortCodeQuota], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

<div class="row g-3 mb-4">
    <?php $__currentLoopData = [
        ['label'=>'To Do','value'=>$stats['todo'],'color'=>'secondary'],
        ['label'=>'In Progress','value'=>$stats['doing'],'color'=>'warning'],
        ['label'=>'Submitted (all)','value'=>$stats['submitted'],'color'=>'success'],
        ['label'=>'Submitted today','value'=>$stats['submitted_today'],'color'=>'primary'],
        ['label'=>'This week','value'=>$stats['submitted_this_week'],'color'=>'info'],
    ]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $card): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
    <div class="col-6 col-md">
        <div class="card stat-card h-100">
            <div class="card-body py-3">
                <div class="text-muted small"><?php echo e($card['label']); ?></div>
                <div class="fs-4 fw-bold text-<?php echo e($card['color']); ?>"><?php echo e(number_format($card['value'])); ?></div>
            </div>
        </div>
    </div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</div>

<?php
    $allItems = $todo->concat($doing)->concat($submitted)->sortByDesc('created_at');
?>

<div class="card stat-card mb-4">
    <div class="card-header bg-white d-flex justify-content-between align-items-center">
        <strong>Agents list</strong>
        <span class="badge bg-primary"><?php echo e($allItems->count()); ?></span>
    </div>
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
                    <th>Submitted</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $allItems; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <?php $reg = $item->salesRegistration; ?>
                <tr>
                    <td class="font-monospace small"><?php echo e($item->reference_code); ?></td>
                    <td class="font-monospace small text-muted"><?php echo e($reg?->reference_code ?? '—'); ?></td>
                    <td>
                        <?php if($reg): ?>
                        <?php echo e($reg->agent_name ?: $reg->organization_name); ?>

                        <div class="small text-muted"><?php echo e($reg->organization_name); ?></div>
                        <?php else: ?>
                        <?php echo e($item->title); ?>

                        <?php endif; ?>
                    </td>
                    <td>
                        <?php if($reg): ?>
                        <span class="badge bg-info"><?php echo e($reg->type->label()); ?></span>
                        <?php else: ?>
                        <span class="text-muted">—</span>
                        <?php endif; ?>
                    </td>
                    <td class="font-monospace small">
                        <?php echo e($item->external_reference ?? $reg?->displayShortCode() ?? '—'); ?>

                    </td>
                    <td><span class="badge <?php echo e($item->status->badgeClass()); ?>"><?php echo e($item->status->label()); ?></span></td>
                    <td class="small text-muted"><?php echo e($item->submitted_at?->format('M d, Y') ?? '—'); ?></td>
                    <td><?php echo $__env->make('entry-queue._item-actions', ['item' => $item], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?></td>
                </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr><td colspan="8" class="text-center text-muted py-5">No agents assigned to you yet.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<div class="d-flex align-items-center justify-content-between mb-2">
    <h6 class="mb-0 text-muted">Workflow board <span class="fw-normal">(drag between columns)</span></h6>
</div>

<div class="row g-3" id="entry-board">
    <?php $__currentLoopData = [
        ['label' => 'To Do', 'key' => 'todo', 'items' => $todo],
        ['label' => 'In Progress', 'key' => 'doing', 'items' => $doing],
        ['label' => 'Submitted', 'key' => 'submitted', 'items' => $submitted],
    ]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $col): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
    <div class="col-lg-4">
        <div class="card stat-card h-100">
            <div class="card-header bg-white d-flex justify-content-between">
                <strong><?php echo e($col['label']); ?></strong>
                <span class="badge bg-secondary"><?php echo e($col['items']->count()); ?></span>
            </div>
            <div class="card-body entry-column p-2" data-status="<?php echo e($col['key']); ?>">
                <?php $__empty_1 = true; $__currentLoopData = $col['items']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <?php $reg = $item->salesRegistration; ?>
                <div class="entry-card border rounded p-3 mb-2 bg-white"
                     draggable="true"
                     data-item-id="<?php echo e($item->id); ?>"
                     data-status="<?php echo e($item->status->value); ?>">
                    <div class="d-flex justify-content-between align-items-start mb-1">
                        <span class="font-monospace small text-primary"><?php echo e($item->reference_code); ?></span>
                        <span class="badge <?php echo e($item->status->badgeClass()); ?>"><?php echo e($item->status->label()); ?></span>
                    </div>
                    <?php if($reg): ?>
                    <div class="fw-semibold small mb-1"><?php echo e($reg->agent_name ?: $reg->organization_name); ?></div>
                    <div class="text-muted small mb-2"><?php echo e($reg->type->label()); ?></div>
                    <?php else: ?>
                    <div class="fw-semibold small mb-2"><?php echo e($item->title); ?></div>
                    <?php endif; ?>
                    <?php if($item->external_reference): ?>
                    <div class="small text-success mb-2">Short code: <?php echo e($item->external_reference); ?></div>
                    <?php endif; ?>
                    <?php echo $__env->make('entry-queue._item-actions', ['item' => $item], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <p class="text-muted small text-center py-4 mb-0">Drop agents here</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</div>

<?php $__currentLoopData = $doing; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
<?php echo $__env->make('entry-queue._submit-modal', ['item' => $item, 'shortCodeQuota' => $shortCodeQuota], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
<?php echo $__env->make('entry-queue._invalid-modal', ['item' => $item], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script src="<?php echo e(asset('js/data-entry-workbench.js')); ?>"></script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /Users/mac/Desktop/jeje/minu/resources/views/entry-queue/index.blade.php ENDPATH**/ ?>