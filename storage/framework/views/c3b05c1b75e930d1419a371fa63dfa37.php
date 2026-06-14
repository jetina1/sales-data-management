<?php $__env->startSection('title', $registration->reference_code); ?>

<?php $__env->startPush('styles'); ?>
<style>
    .readonly-form .copy-field-input {
        background: #f8fafc;
        cursor: text;
        user-select: all;
    }
    .readonly-form .copy-field-input:focus {
        background: #fff;
        box-shadow: 0 0 0 .2rem rgba(37, 99, 235, .15);
    }
</style>
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>
<div class="d-flex justify-content-between align-items-start mb-4 flex-wrap gap-2">
    <div>
        <h4 class="mb-1"><?php echo e($registration->type->label()); ?> — <?php echo e($registration->organization_name); ?></h4>
        <p class="text-muted small mb-0 font-monospace"><?php echo e($registration->reference_code); ?></p>
        <?php if(auth()->user()->isSalesManager()): ?>
        <p class="text-muted small mb-0">Created by <strong><?php echo e($registration->salesRep->name); ?></strong></p>
        <?php endif; ?>
        <?php if($registration->type === App\Enums\RegistrationType::Agent): ?>
        <p class="text-muted small mb-0">Agent shop — operators are the store keepers who run it.</p>
        <?php endif; ?>
    </div>
    <div class="d-flex align-items-center gap-2">
        <?php if($registration->isReturnedForCorrection() && auth()->id() === $registration->sales_rep_id): ?>
        <a href="<?php echo e(route('sales.register', ['correction' => $registration->id])); ?>" class="btn btn-sm btn-danger">
            <i class="bi bi-pencil-square me-1"></i> Correct & resubmit
        </a>
        <?php endif; ?>
        <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('markInvalid', $registration)): ?>
        <button type="button" class="btn btn-sm btn-outline-danger" data-bs-toggle="modal" data-bs-target="#invalidModal<?php echo e($registration->id); ?>">
            <i class="bi bi-x-circle me-1"></i> Mark invalid
        </button>
        <?php endif; ?>
        <button type="button" class="btn btn-sm btn-outline-primary" data-copy-all="#registration-form">
            <i class="bi bi-clipboard-plus me-1"></i> Copy all fields
        </button>
        <span class="badge <?php echo e($registration->statusBadgeClass()); ?>"><?php echo e($registration->statusLabel()); ?></span>
    </div>
</div>

<?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('markInvalid', $registration)): ?>
<?php echo $__env->make('sales._invalid-modal', ['registration' => $registration], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
<?php endif; ?>

<?php if($registration->isReturnedForCorrection()): ?>
<div class="alert alert-danger mt-3">
    <strong>Needs correction:</strong> <?php echo e($registration->return_reason); ?>

    <?php if(auth()->id() === $registration->sales_rep_id): ?>
    <div class="mt-2">
        <a href="<?php echo e(route('sales.register', ['correction' => $registration->id])); ?>" class="btn btn-sm btn-danger">Correct & resubmit</a>
    </div>
    <?php endif; ?>
</div>
<?php endif; ?>

<?php if($registration->type === App\Enums\RegistrationType::Agent): ?>
    <?php if($registration->operators->isEmpty()): ?>
    <div class="alert alert-secondary">
        <strong>Incomplete agent.</strong> This agent has no operator (store keeper) yet. An agent without an operator cannot go live.
    </div>
    <?php elseif($registration->isAgentRegistrationComplete()): ?>
    <div class="alert alert-success">
        <strong>Agent live.</strong> All operators for this agent have been activated.
        <?php if($registration->activated_at): ?>
        Completed on <?php echo e($registration->activated_at->format('M d, Y H:i')); ?>.
        <?php endif; ?>
    </div>
    <?php elseif($registration->hasPendingOperators()): ?>
    <div class="alert alert-warning">
        <strong>Activation pending.</strong> Activate each operator below to bring this agent shop online.
    </div>
    <?php endif; ?>
<?php endif; ?>

<?php if($registration->type === App\Enums\RegistrationType::Agent): ?>
<div class="card stat-card mb-4">
    <div class="card-header bg-white d-flex justify-content-between align-items-center">
        <strong>Operators for this agent</strong>
        <span class="badge bg-primary"><?php echo e($registration->operators->count()); ?></span>
    </div>
    <div class="table-responsive">
        <table class="table table-hover mb-0 align-middle">
            <thead class="table-light">
                <tr>
                    <th>Operator ID</th>
                    <th>Username</th>
                    <th>Name</th>
                    <th>Phone</th>
                    <th>Status</th>
                    <th class="text-end"></th>
                </tr>
            </thead>
            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $registration->operators; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $operator): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr>
                    <td class="font-monospace small"><?php echo e($operator->operator_code); ?></td>
                    <td class="font-monospace small"><?php echo e($operator->username); ?></td>
                    <td><?php echo e($operator->fullName()); ?></td>
                    <td><?php echo e($operator->phone_number); ?></td>
                    <td>
                        <?php if($operator->isActivated()): ?>
                        <span class="badge bg-success">Activated</span>
                        <?php else: ?>
                        <span class="badge bg-warning text-dark">Pending activation</span>
                        <?php endif; ?>
                    </td>
                    <td class="text-end">
                        <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('activateOperator', [$registration, $operator])): ?>
                        <form method="POST" action="<?php echo e(route('sales.registrations.operators.activate', [$registration, $operator])); ?>" class="d-inline">
                            <?php echo csrf_field(); ?>
                            <button type="submit" class="btn btn-sm btn-success">
                                <i class="bi bi-check-circle me-1"></i> Activate operator
                            </button>
                        </form>
                        <?php elseif($operator->isActivated() && $operator->activated_at): ?>
                        <span class="small text-muted"><?php echo e($operator->activated_at->format('M d, Y')); ?></span>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr>
                    <td colspan="6" class="text-center text-muted py-4">
                        No operator assigned yet. Data entry must create a store keeper for this agent.
                    </td>
                </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?php endif; ?>

<div class="card stat-card">
    <div class="card-header bg-white d-flex justify-content-between align-items-center">
        <strong>Registration form</strong>
        <span class="badge bg-light text-muted border">Read-only</span>
    </div>
    <div class="card-body" id="registration-form">
        <?php echo $__env->make('sales._readonly-form', ['registration' => $registration], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    </div>
</div>

<?php if(!empty($backUrl)): ?>
<div class="mt-3">
    <a href="<?php echo e($backUrl); ?>" class="btn btn-light btn-sm"><i class="bi bi-arrow-left me-1"></i> Back to queue</a>
</div>
<?php endif; ?>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script src="<?php echo e(asset('js/copy-field.js')); ?>"></script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /Users/mac/Desktop/jeje/minu/resources/views/sales/show.blade.php ENDPATH**/ ?>