<?php $__env->startSection('title', 'Register Agent / Merchant'); ?>

<?php
    use App\Enums\RegistrationType;

    $field = function (string $key, mixed $default = '') use ($draft) {
        $draftValue = $draft?->{$key} ?? $default;
        if ($draftValue instanceof \BackedEnum) {
            $draftValue = $draftValue->value;
        }

        return old($key, $draftValue);
    };
    $activePanel = old('form_panel', $activePanel ?? ($errors->has('agent_code') || $errors->has('kebele') ? 'merchant' : 'agent'));
    $draftDocuments = $draft?->documents->keyBy('document_key') ?? collect();
?>

<?php $__env->startSection('content'); ?>
<div class="d-flex justify-content-between align-items-start mb-4 flex-wrap gap-2">
    <div>
        <h4 class="mb-1">
            <?php if($draft?->isReturnedForCorrection()): ?>
                Correct registration
            <?php elseif($draft): ?>
                Continue Draft
            <?php else: ?>
                Register Agent or Merchant
            <?php endif; ?>
        </h4>
        <p class="text-muted small mb-0">
            <?php if($draft?->isReturnedForCorrection()): ?>
                <?php echo e($draft->reference_code); ?> was marked invalid — fix the issues below and resubmit.
            <?php elseif($draft): ?>
                Draft <?php echo e($draft->reference_code); ?> — finish and submit, or leave anytime and your progress is saved.
            <?php else: ?>
                Choose type below — upload all required documents as part of registration. Progress is saved automatically if you leave before submitting.
            <?php endif; ?>
        </p>
    </div>
    <div class="d-flex gap-2">
        <a href="<?php echo e(route('sales.registrations.drafts')); ?>" class="btn btn-sm btn-outline-secondary">My Drafts</a>
        <a href="<?php echo e(route('sales.registrations.index')); ?>" class="btn btn-sm btn-outline-secondary">My Registrations</a>
    </div>
</div>

<?php if(session('info')): ?>
<div class="alert alert-info"><?php echo e(session('info')); ?></div>
<?php endif; ?>

<?php if($draft?->isReturnedForCorrection()): ?>
<div class="alert alert-danger">
    <strong>Correction required:</strong> <?php echo e($draft->return_reason); ?>

</div>
<?php endif; ?>

<?php if(session('registration_success')): ?>
<div class="alert alert-success">
    <?php echo e(ucfirst(session('registration_success.type'))); ?> registered successfully.
    Reference: <strong><?php echo e(session('registration_success.reference')); ?></strong> — sent to data entry queue.
</div>
<?php endif; ?>

<?php if($errors->any()): ?>
<div class="alert alert-danger">
    <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><div><?php echo e($error); ?></div><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</div>
<?php endif; ?>

<div id="draft-save-indicator" class="alert alert-info py-2 small d-none mb-3">
    <i class="bi bi-cloud-check me-1"></i> Draft saved — you can continue later from My Drafts.
</div>

<ul class="nav nav-pills mb-3" role="tablist">
    <li class="nav-item" role="presentation">
        <button class="nav-link <?php echo e($activePanel === 'agent' ? 'active' : ''); ?>" id="agent-tab" data-bs-toggle="pill"
                data-bs-target="#agent-panel" type="button" role="tab">Agent</button>
    </li>
    <li class="nav-item" role="presentation">
        <button class="nav-link <?php echo e($activePanel === 'merchant' ? 'active' : ''); ?>" id="merchant-tab" data-bs-toggle="pill"
                data-bs-target="#merchant-panel" type="button" role="tab">Merchant</button>
    </li>
</ul>

<div class="tab-content">
    <div class="tab-pane fade <?php echo e($activePanel === 'agent' ? 'show active' : ''); ?>" id="agent-panel" role="tabpanel">
        <div class="card stat-card">
            <div class="card-body">
                <form method="POST" action="<?php echo e(route('sales.register.agent')); ?>" enctype="multipart/form-data"
                      data-registration-form data-draft-url="<?php echo e(route('sales.register.agent.draft')); ?>"
                      data-form-type="agent">
                    <?php echo csrf_field(); ?>
                    <input type="hidden" name="form_panel" value="agent">
                    <input type="hidden" name="draft_id" value="<?php echo e(old('draft_id', ($draft && $draft->type === RegistrationType::Agent) ? $draft->id : '')); ?>" data-draft-id>
                    <?php echo $__env->make('sales._form-agent', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                    <button type="submit" class="btn btn-primary mt-3" data-submit-button>
                        <?php echo e(($draft && $draft->type === RegistrationType::Agent && $draft->isReturnedForCorrection()) ? 'Resubmit Agent' : 'Register Agent'); ?>

                    </button>
                </form>
            </div>
        </div>
    </div>

    <div class="tab-pane fade <?php echo e($activePanel === 'merchant' ? 'show active' : ''); ?>" id="merchant-panel" role="tabpanel">
        <div class="card stat-card">
            <div class="card-body">
                <form method="POST" action="<?php echo e(route('sales.register.merchant')); ?>" enctype="multipart/form-data"
                      data-registration-form data-draft-url="<?php echo e(route('sales.register.merchant.draft')); ?>"
                      data-form-type="merchant">
                    <?php echo csrf_field(); ?>
                    <input type="hidden" name="form_panel" value="merchant">
                    <input type="hidden" name="draft_id" value="<?php echo e(old('draft_id', ($draft && $draft->type === RegistrationType::Merchant) ? $draft->id : '')); ?>" data-draft-id>
                    <?php echo $__env->make('sales._form-merchant', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                    <button type="submit" class="btn btn-primary mt-3" data-submit-button>
                        <?php echo e(($draft && $draft->type === RegistrationType::Merchant && $draft->isReturnedForCorrection()) ? 'Resubmit Merchant' : 'Register Merchant'); ?>

                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script src="<?php echo e(asset('js/document-upload.js')); ?>"></script>
<script src="<?php echo e(asset('js/sales-registration-draft.js')); ?>"></script>
<script src="<?php echo e(asset('js/sales-registration-map.js')); ?>"></script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /Users/mac/Desktop/jeje/minu/resources/views/sales/register.blade.php ENDPATH**/ ?>