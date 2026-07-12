<?php $__env->startSection('title', 'Distribute Documents'); ?>

<?php $__env->startPush('styles'); ?>
<style>
    .distribute-card {
        cursor: grab;
        border: 1px solid #e5e7eb;
        box-shadow: 0 1px 2px rgba(0, 0, 0, .05);
    }
    .distribute-card:active { cursor: grabbing; }
    .collected-column, .officer-drop-zone {
        min-height: 320px;
        max-height: 70vh;
        overflow-y: auto;
        transition: background-color .15s ease;
    }
    .officer-drop-zone--over {
        background: rgba(37, 99, 235, .06);
        outline: 2px dashed rgba(37, 99, 235, .35);
        outline-offset: -4px;
        border-radius: .5rem;
    }
</style>
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>
<div class="d-flex justify-content-between align-items-start mb-4 flex-wrap gap-2">
    <div>
        <h4 class="mb-1">Distribute Collected Agents</h4>
        <p class="text-muted small mb-0">All collected agents appear on the left. Drag each one into a data entry officer's <strong>To Do</strong> list.</p>
    </div>
    <?php if($pending->isNotEmpty()): ?>
    <form method="POST" action="<?php echo e(route('entry-queue.distribute.run')); ?>"><?php echo csrf_field(); ?>
        <button type="submit" class="btn btn-primary btn-sm">Auto-distribute all (<?php echo e($pending->count()); ?>)</button>
    </form>
    <?php endif; ?>
</div>

<?php echo $__env->make('entry-queue._short-code-quota', ['shortCodeQuota' => $shortCodeQuota], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

<div class="row g-3" id="distribute-board">
    <div class="col-lg-4">
        <div class="card stat-card h-100">
            <div class="card-header bg-white d-flex justify-content-between">
                <strong>Collected Agents</strong>
                <span class="badge bg-warning text-dark"><?php echo e($pending->count()); ?></span>
            </div>
            <div class="card-body collected-column p-2" data-collect-drop="1">
                <?php $__empty_1 = true; $__currentLoopData = $pending; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <?php $reg = $item->salesRegistration; ?>
                <div class="distribute-card border rounded p-3 mb-2 bg-white"
                     draggable="true"
                     data-item-id="<?php echo e($item->id); ?>"
                     data-assigned="0">
                        <div class="d-flex justify-content-between align-items-start gap-2">
                        <div>
                            <div class="font-monospace small text-primary mb-1"><?php echo e($item->reference_code); ?></div>
                            <?php if($reg): ?>
                            <div class="fw-semibold small"><?php echo e($reg->agent_name ?: $reg->organization_name); ?></div>
                            <?php if($reg->agent_code): ?>
                            <div class="text-muted small">Agent code: <?php echo e($reg->agent_code); ?></div>
                            <?php endif; ?>
                            <div class="text-muted small"><?php echo e($reg->type->label()); ?> — <?php echo e($reg->organization_name); ?></div>
                            <?php else: ?>
                            <div class="fw-semibold small"><?php echo e($item->title); ?></div>
                            <?php endif; ?>
                        </div>
                        <div class="btn-group" role="group">
                            <a href="<?php echo e(route('entry-queue.form', $item)); ?>" class="btn btn-sm btn-outline-secondary">View</a>
                            <?php if($reg): ?>
                                <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('update', $reg)): ?>
                                    <a href="<?php echo e(route('sales.registrations.edit', $reg)); ?>" class="btn btn-sm btn-outline-secondary">Edit</a>
                                <?php endif; ?>
                            <?php endif; ?>
                        </div>
                    </div>
                    <div class="text-muted small mt-1"><i class="bi bi-person me-1"></i><?php echo e($item->collector?->name); ?></div>
                </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <p class="text-muted small text-center py-4 mb-0">No agents awaiting assignment.</p>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <div class="col-lg-8">
        <div class="row g-3">
            <?php $__currentLoopData = $officers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $officer): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <?php $todos = $officerTodos[$officer->id] ?? collect(); ?>
            <div class="col-md-6">
                <div class="card stat-card h-100">
                    <div class="card-header bg-white d-flex justify-content-between">
                        <strong><?php echo e($officer->name); ?></strong>
                        <span class="badge bg-secondary"><?php echo e($todos->count()); ?> to do</span>
                    </div>
                    <div class="card-body officer-drop-zone p-2" data-officer-id="<?php echo e($officer->id); ?>">
                        <p class="text-muted small px-1 mb-2">Drop collected agents here. Distributed documents can be returned by dragging them back or clicking the return button.</p>
                        <?php $__empty_1 = true; $__currentLoopData = $todos; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <?php $reg = $item->salesRegistration; ?>
                        <div class="distribute-card border rounded p-2 mb-2 bg-light small"
                             draggable="true"
                             data-item-id="<?php echo e($item->id); ?>"
                             data-assigned="1">
                            <div class="d-flex justify-content-between align-items-start gap-2">
                                <div>
                                    <div class="font-monospace text-primary"><?php echo e($item->reference_code); ?></div>
                                    <?php if($reg): ?>
                                    <div class="fw-semibold"><?php echo e($reg->agent_name ?: $reg->organization_name); ?></div>
                                    <?php else: ?>
                                    <div><?php echo e($item->title); ?></div>
                                    <?php endif; ?>
                                </div>
                                <div class="btn-group" role="group">
                                    <a href="<?php echo e(route('entry-queue.form', $item)); ?>" class="btn btn-sm btn-outline-secondary">View</a>
                                    <?php if($reg): ?>
                                        <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('update', $reg)): ?>
                                            <a href="<?php echo e(route('sales.registrations.edit', $reg)); ?>" class="btn btn-sm btn-outline-secondary">Edit</a>
                                        <?php endif; ?>
                                    <?php endif; ?>
                                    <button type="button" class="btn btn-sm btn-outline-danger" data-unassign data-item-id="<?php echo e($item->id); ?>" title="Return to collected agents">
                                        <i class="bi bi-arrow-counterclockwise"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
        <?php if($officers->isEmpty()): ?>
        <div class="alert alert-warning">No active data entry officers. Add an officer before distributing.</div>
        <?php endif; ?>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script src="<?php echo e(asset('js/data-entry-distribute.js')); ?>"></script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /Users/mac/Desktop/jeje/minu/resources/views/entry-queue/distribute.blade.php ENDPATH**/ ?>