<?php $__env->startSection('title', 'Create Operator — '.$registration->organization_name); ?>

<?php $__env->startPush('styles'); ?>
<style>
    .operator-id-preview {
        max-height: 420px;
        object-fit: contain;
        background: #fff;
        cursor: zoom-in;
    }
    .operator-id-preview-frame {
        height: 420px;
    }
</style>
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>
<div class="d-flex justify-content-between align-items-start mb-4 flex-wrap gap-2">
    <div>
        <h4 class="mb-1"><?php echo e($registration->organization_name); ?></h4>
        <p class="text-muted small mb-0 font-monospace"><?php echo e($registration->reference_code); ?></p>
    </div>
    <div class="d-flex align-items-center gap-2">
        <?php if($registration->isActivated()): ?>
        <span class="badge bg-success">Agent activated</span>
        <?php elseif($registration->isActivationPending()): ?>
        <span class="badge bg-warning text-dark">Waiting for sales activation</span>
        <?php elseif($registration->operators->isNotEmpty()): ?>
        <span class="badge bg-success">Operator created</span>
        <?php else: ?>
        <span class="badge bg-warning text-dark">Pending operator setup</span>
        <?php endif; ?>
        <a href="<?php echo e(route('operators.index')); ?>" class="btn btn-sm btn-light">
            <i class="bi bi-arrow-left me-1"></i> Back to list
        </a>
    </div>
</div>

<?php echo $__env->make('operators._id-reference', ['registration' => $registration], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

<div class="row g-4">
    <div class="col-lg-5">
        <div class="card stat-card mb-4">
            <div class="card-header bg-white"><strong>Organization details</strong></div>
            <div class="card-body">
                <dl class="row mb-0 small">
                    <dt class="col-sm-5 text-muted">Type</dt>
                    <dd class="col-sm-7"><?php echo e($registration->type->label()); ?></dd>
                    <dt class="col-sm-5 text-muted">Short code</dt>
                    <dd class="col-sm-7 font-monospace">
                        <?php echo e($registration->queueItem?->external_reference ?? $registration->displayShortCode() ?? '—'); ?>

                    </dd>
                    <dt class="col-sm-5 text-muted">Phone</dt>
                    <dd class="col-sm-7"><?php echo e($registration->phone_number); ?></dd>
                    <dt class="col-sm-5 text-muted">Agent name</dt>
                    <dd class="col-sm-7"><?php echo e($registration->agent_name ?: '—'); ?></dd>
                    <dt class="col-sm-5 text-muted">Data entry submitted</dt>
                    <dd class="col-sm-7"><?php echo e($registration->queueItem?->submitted_at?->format('M d, Y H:i') ?? '—'); ?></dd>
                </dl>
            </div>
        </div>

        <div class="card stat-card">
            <div class="card-header bg-white"><strong>Create operator</strong></div>
            <div class="card-body">
                <form method="POST" action="<?php echo e(route('operators.store', $registration)); ?>" id="operator-form">
                    <?php echo csrf_field(); ?>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">First name *</label>
                            <input type="text" name="first_name" id="first_name" class="form-control <?php $__errorArgs = ['first_name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" value="<?php echo e(old('first_name')); ?>" required>
                            <?php $__errorArgs = ['first_name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="invalid-feedback"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Last name *</label>
                            <input type="text" name="last_name" class="form-control <?php $__errorArgs = ['last_name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" value="<?php echo e(old('last_name')); ?>" required>
                            <?php $__errorArgs = ['last_name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="invalid-feedback"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        </div>
                        <div class="col-12">
                            <label class="form-label">Phone number *</label>
                            <input type="text" name="phone_number" id="phone_number" class="form-control <?php $__errorArgs = ['phone_number'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" value="<?php echo e(old('phone_number')); ?>" placeholder="0912345678" required>
                            <?php $__errorArgs = ['phone_number'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="invalid-feedback"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                            <div class="form-text">Read the number from the ID above, or use a quick-fill button.</div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Age *</label>
                            <input type="number" name="age" class="form-control <?php $__errorArgs = ['age'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" value="<?php echo e(old('age')); ?>" min="18" max="100" required>
                            <?php $__errorArgs = ['age'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="invalid-feedback"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Sex *</label>
                            <select name="sex" class="form-select <?php $__errorArgs = ['sex'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" required>
                                <option value="">Select...</option>
                                <?php $__currentLoopData = \App\Enums\Sex::options(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $value => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($value); ?>" <?php if(old('sex') === $value): echo 'selected'; endif; ?>><?php echo e($label); ?></option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select>
                            <?php $__errorArgs = ['sex'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="invalid-feedback"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        </div>
                    </div>

                    <div class="alert alert-light border mt-4 mb-0">
                        <div class="small text-muted mb-2">System-generated credentials (preview)</div>
                        <div class="d-flex flex-wrap gap-3">
                            <div>
                                <span class="text-muted small">Operator ID</span>
                                <div class="font-monospace fw-semibold" id="preview-operator-code">—</div>
                            </div>
                            <div>
                                <span class="text-muted small">Username</span>
                                <div class="font-monospace fw-semibold" id="preview-username">—</div>
                            </div>
                        </div>
                        <div class="small text-muted mt-2">
                            Operator ID = first name (uppercase) + last 2 digits of phone.
                            Username = first name (uppercase) + AR.
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary w-100 mt-4">
                        <i class="bi bi-person-plus me-1"></i> Create operator
                    </button>
                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-7">
        <div class="card stat-card">
            <div class="card-header bg-white d-flex justify-content-between align-items-center">
                <strong>Operators for this organization</strong>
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
                            <th>Age</th>
                            <th>Sex</th>
                            <th>Created</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $__empty_1 = true; $__currentLoopData = $registration->operators; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $operator): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr>
                            <td class="font-monospace small"><?php echo e($operator->operator_code); ?></td>
                            <td class="font-monospace small"><?php echo e($operator->username); ?></td>
                            <td><?php echo e($operator->fullName()); ?></td>
                            <td><?php echo e($operator->phone_number); ?></td>
                            <td><?php echo e($operator->age); ?></td>
                            <td><?php echo e($operator->sex->label()); ?></td>
                            <td class="small text-muted">
                                <?php echo e($operator->created_at->format('M d, Y')); ?>

                                <div class="text-muted"><?php echo e($operator->creator?->name); ?></div>
                            </td>
                        </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr>
                            <td colspan="7" class="text-center text-muted py-5">
                                No operators yet. Fill in the form to create the first operator.
                            </td>
                        </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
(function () {
    const firstName = document.getElementById('first_name');
    const lastName = document.querySelector('[name="last_name"]');
    const phone = document.getElementById('phone_number');
    const codeEl = document.getElementById('preview-operator-code');
    const userEl = document.getElementById('preview-username');
    let timer = null;

    function localPreview() {
        const name = (firstName.value || '').replace(/[^A-Za-z]/g, '').toUpperCase() || 'OP';
        const digits = (phone.value || '').replace(/\D+/g, '');
        const suffix = digits.slice(-2) || '00';
        codeEl.textContent = name + suffix;
        userEl.textContent = name + 'AR';
    }

    function fetchPreview() {
        if (!firstName.value.trim() || !phone.value.trim()) {
            localPreview();
            return;
        }

        fetch('<?php echo e(route('operators.preview')); ?>?' + new URLSearchParams({
            first_name: firstName.value,
            phone_number: phone.value,
        }), {
            headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
        })
            .then(r => r.ok ? r.json() : Promise.reject())
            .then(data => {
                codeEl.textContent = data.operator_code;
                userEl.textContent = data.username;
            })
            .catch(localPreview);
    }

    function schedulePreview() {
        clearTimeout(timer);
        timer = setTimeout(fetchPreview, 250);
    }

    function triggerPreview() {
        schedulePreview();
        phone.focus();
    }

    firstName.addEventListener('input', schedulePreview);
    phone.addEventListener('input', schedulePreview);

    document.querySelectorAll('[data-fill-phone]').forEach((button) => {
        button.addEventListener('click', () => {
            phone.value = button.dataset.fillPhone || '';
            triggerPreview();
        });
    });

    document.querySelectorAll('[data-fill-first-name]').forEach((button) => {
        button.addEventListener('click', () => {
            firstName.value = button.dataset.fillFirstName || '';
            if (lastName) {
                lastName.value = button.dataset.fillLastName || '';
            }
            triggerPreview();
        });
    });

    localPreview();
})();
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /Users/mac/Desktop/jeje/minu/resources/views/operators/show.blade.php ENDPATH**/ ?>