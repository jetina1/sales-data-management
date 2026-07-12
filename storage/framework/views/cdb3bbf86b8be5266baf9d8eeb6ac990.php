<div class="row g-3">
    <div class="col-md-6">
        <label class="form-label">Registration Date *</label>
        <input type="date" name="registration_date" class="form-control" value="<?php echo e($field('registration_date', $today)); ?>" required>
    </div>
    <div class="col-md-6">
        <label class="form-label">Registration Type *</label>
        <select name="registration_scope" class="form-select <?php $__errorArgs = ['registration_scope'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" required>
            <option value="">Please select</option>
            <?php $__currentLoopData = $registrationScopes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $value => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <option value="<?php echo e($value); ?>" <?php if($field('registration_scope') === $value): echo 'selected'; endif; ?>><?php echo e($label); ?></option>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </select>
        <?php $__errorArgs = ['registration_scope'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="invalid-feedback"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
    </div>
    <?php echo $__env->make('sales._field-sales-rep', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    <div class="col-md-6">
        <label class="form-label">Parent Short Code *</label>
        <input type="text" name="parent_short_code" class="form-control" value="<?php echo e($field('parent_short_code', $shortCode)); ?>" required placeholder="<?php echo e($shortCode); ?>">
    </div>
    <div class="col-md-6">
        <label class="form-label">TIN Number *</label>
        <input type="text" name="tin_number" class="form-control" value="<?php echo e($field('tin_number')); ?>" required>
    </div>
    <div class="col-md-6">
        <label class="form-label">Trade Licence Number *</label>
        <input type="text" name="trade_licence_number" class="form-control" value="<?php echo e($field('trade_licence_number')); ?>" required>
    </div>
    <div class="col-md-6">
        <label class="form-label">Organization Name *</label>
        <input type="text" name="organization_name" class="form-control" value="<?php echo e($field('organization_name')); ?>" required>
    </div>
    <div class="col-md-6">
        <label class="form-label">Owner Name *</label>
        <input type="text" name="owner_name" class="form-control" value="<?php echo e($field('owner_name')); ?>" required>
    </div>
    <div class="col-md-6">
        <label class="form-label">Owner Sex *</label>
        <select name="sex" class="form-select <?php $__errorArgs = ['sex'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" required>
            <option value="">Please select</option>
            <?php $__currentLoopData = \App\Enums\Sex::options(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $value => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <option value="<?php echo e($value); ?>" <?php if($field('sex') === $value): echo 'selected'; endif; ?>><?php echo e($label); ?></option>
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
    <?php echo $__env->make('sales._field-region', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    <?php echo $__env->make('sales._field-district', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    <div class="col-md-6">
        <label class="form-label">Street *</label>
        <input type="text" name="city" class="form-control" value="<?php echo e($field('city')); ?>" required placeholder="jimma, neqemt">
    </div>
    <div class="col-md-6">
        <label class="form-label">Phone Number *</label>
        <input type="tel" name="phone_number" class="form-control" value="<?php echo e($field('phone_number')); ?>" required placeholder="0912345678">
    </div>
    <div class="col-md-6">
        <label class="form-label">CBE Account Number *</label>
        <input type="text" name="cbe_account_number" class="form-control <?php $__errorArgs = ['cbe_account_number'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" value="<?php echo e($field('cbe_account_number', '1000000000000')); ?>" required placeholder="1000000000000">
        <?php $__errorArgs = ['cbe_account_number'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="invalid-feedback"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
    </div>
    <div class="col-md-6">
        <label class="form-label">Business Category *</label>
        <select name="business_category" id="business_category" class="form-select" required>
            <option value="">Please select</option>
        </select>
    </div>
    <div class="col-md-6">
        <label class="form-label">Business Type *</label>
        <select name="business_type" id="business_type" class="form-select" required>
            <option value="">Please select category first</option>
        </select>
    </div>
    <div class="col-md-6">
        <label class="form-label">Kebele *</label>
        <input type="text" name="kebele" class="form-control" value="<?php echo e($field('kebele')); ?>" required>
    </div>
    <div class="col-12">
        <label class="form-label">Location *</label>
        <div class="mb-2">
            <input type="text" id="location_display" class="form-control" value="<?php echo e($field('latitude') && $field('longitude') ? $field('latitude').', '.$field('longitude') : 'Not set'); ?>" readonly required>
        </div>
        <div id="map-inline" style="height:420px;" class="mb-2"></div>
        <div class="d-flex gap-2">
            <button type="button" class="btn btn-primary" id="select-location">OK</button>
            <button type="button" class="btn btn-outline-secondary" id="use-device-location">Use device location</button>
        </div>
        <input type="hidden" name="latitude" id="latitude" value="<?php echo e($field('latitude')); ?>">
        <input type="hidden" name="longitude" id="longitude" value="<?php echo e($field('longitude')); ?>">
    </div>
</div>

<?php
    $agentDocFields = [
        'id_front' => 'ID — Front',
        'id_back' => 'ID — Back',
        'trade_licence_page1' => 'Trade Licence — Page 1',
        'trade_licence_page2' => 'Trade Licence — Page 2',
        'contract_page1' => 'Contract — Page 1',
        'contract_page2' => 'Contract — Page 2',
    ];
    $optionalAgentDocs = ['id_back', 'trade_licence_page2', 'contract_page2'];
?>

<h6 class="mt-4 mb-3 text-primary border-bottom pb-2">ID (front & back)</h6>
<div class="row g-3">
    <?php $__currentLoopData = ['id_front', 'id_back']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $docKey): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
    <div class="col-md-6">
        <?php echo $__env->make('sales._document-upload', [
            'name' => $docKey,
            'label' => $agentDocFields[$docKey],
            'accept' => 'image/*',
            'required' => ! in_array($docKey, $optionalAgentDocs) && ! isset($draftDocuments[$docKey]),
            'savedFileName' => $draftDocuments[$docKey]->file_name ?? null,
        ], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    </div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</div>

<h6 class="mt-4 mb-3 text-primary border-bottom pb-2">Trade Licence (page 1 & 2)</h6>
<div class="row g-3">
    <?php $__currentLoopData = ['trade_licence_page1', 'trade_licence_page2']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $docKey): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
    <div class="col-md-6">
        <?php echo $__env->make('sales._document-upload', [
            'name' => $docKey,
            'label' => $agentDocFields[$docKey],
            'accept' => 'image/*',
            'required' => ! in_array($docKey, $optionalAgentDocs) && ! isset($draftDocuments[$docKey]),
            'savedFileName' => $draftDocuments[$docKey]->file_name ?? null,
        ], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    </div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</div>

<h6 class="mt-4 mb-3 text-primary border-bottom pb-2">Contract (page 1 & 2)</h6>
<div class="row g-3">
    <?php $__currentLoopData = ['contract_page1', 'contract_page2']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $docKey): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
    <div class="col-md-6">
        <?php echo $__env->make('sales._document-upload', [
            'name' => $docKey,
            'label' => $agentDocFields[$docKey],
            'accept' => 'image/*,application/pdf',
            'required' => ! in_array($docKey, $optionalAgentDocs) && ! isset($draftDocuments[$docKey]),
            'savedFileName' => $draftDocuments[$docKey]->file_name ?? null,
        ], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    </div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</div>
<?php /**PATH /Users/mac/Desktop/jeje/minu/resources/views/sales/_form-agent.blade.php ENDPATH**/ ?>