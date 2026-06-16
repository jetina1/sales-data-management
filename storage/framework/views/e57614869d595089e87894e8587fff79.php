<?php
    /** @var \App\Models\SalesRegistration $registration */
    $isAgent = $registration->type->value === 'agent';
?>

<div class="readonly-form">
    <p class="text-muted small mb-3">
        Read-only registration data — click a field to select, or use <i class="bi bi-clipboard"></i> to copy.
    </p>

    <div class="row g-2">
        <div class="col-md-6">
        <?php echo $__env->make('partials.copy-field', ['label' => 'Registration Date', 'value' => $registration->registration_date?->format('Y-m-d')], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        </div>
        <div class="col-md-6">
        <?php echo $__env->make('partials.copy-field', ['label' => 'Sales Name', 'value' => $registration->sales_name], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        </div>
        <div class="col-md-6">
        <?php echo $__env->make('partials.copy-field', ['label' => 'Sales Phone Number', 'value' => $registration->sales_phone_number], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        </div>

        <?php if($isAgent): ?>
        <div class="col-md-6">
        <?php echo $__env->make('partials.copy-field', ['label' => 'Registration Type', 'value' => $registration->registration_scope?->label()], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        </div>
        <div class="col-md-6">
        <?php echo $__env->make('partials.copy-field', ['label' => 'Parent Short Code', 'value' => $registration->parent_short_code], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        </div>
        <div class="col-md-6">
        <?php echo $__env->make('partials.copy-field', ['label' => 'TIN Number', 'value' => $registration->tin_number], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        </div>
        <div class="col-md-6">
        <?php echo $__env->make('partials.copy-field', ['label' => 'Trade Licence Number', 'value' => $registration->trade_licence_number], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        </div>
        <div class="col-md-6">
        <?php echo $__env->make('partials.copy-field', ['label' => 'Organization Name', 'value' => $registration->organization_name], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        </div>
        <div class="col-md-6">
        <?php echo $__env->make('partials.copy-field', ['label' => 'Owner Name', 'value' => $registration->owner_name], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        </div>
        <div class="col-md-6">
        <?php echo $__env->make('partials.copy-field', ['label' => 'Region', 'value' => $registration->region], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        </div>
        <div class="col-md-6">
        <?php echo $__env->make('partials.copy-field', ['label' => 'District', 'value' => $registration->district], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        </div>
        <div class="col-md-6">
        <?php echo $__env->make('partials.copy-field', ['label' => 'Street', 'value' => $registration->city], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        </div>
        <div class="col-md-6">
        <?php echo $__env->make('partials.copy-field', ['label' => 'Phone Number', 'value' => $registration->phone_number], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        </div>
        <?php else: ?>
        <div class="col-md-6">
        <?php echo $__env->make('partials.copy-field', ['label' => 'Agent Short Code', 'value' => $registration->agent_code], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        </div>
        <div class="col-md-6">
        <?php echo $__env->make('partials.copy-field', ['label' => 'Agent Name', 'value' => $registration->agent_name], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        </div>
        <div class="col-md-6">
        <?php echo $__env->make('partials.copy-field', ['label' => 'Region', 'value' => $registration->region], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        </div>
        <div class="col-md-6">
        <?php echo $__env->make('partials.copy-field', ['label' => 'Business Type', 'value' => $registration->business_type?->label()], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        </div>
        <div class="col-md-6">
        <?php echo $__env->make('partials.copy-field', ['label' => 'Merchant Organization Name', 'value' => $registration->organization_name], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        </div>
        <div class="col-md-6">
        <?php echo $__env->make('partials.copy-field', ['label' => 'Trade Licence Number', 'value' => $registration->trade_licence_number], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        </div>
        <div class="col-md-6">
        <?php echo $__env->make('partials.copy-field', ['label' => 'Kebele', 'value' => $registration->kebele], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        </div>
        <div class="col-md-6">
        <?php echo $__env->make('partials.copy-field', ['label' => 'Merchant Phone Number', 'value' => $registration->phone_number], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        </div>
        <?php endif; ?>

        <div class="col-md-6">
        <?php echo $__env->make('partials.copy-field', ['label' => 'Reference Code', 'value' => $registration->reference_code], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        </div>
        <?php if($registration->queueItem): ?>
        <div class="col-md-6">
        <?php echo $__env->make('partials.copy-field', ['label' => 'Queue Reference', 'value' => $registration->queueItem->reference_code], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        </div>
        <?php endif; ?>
        <?php if($registration->cbe_short_code): ?>
        <div class="col-md-6">
        <?php echo $__env->make('partials.copy-field', ['label' => 'CBE Short Code (submitted)', 'value' => $registration->cbe_short_code], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        </div>
        <?php endif; ?>
    </div>

    <?php if($showDocuments ?? true): ?>
        <?php echo $__env->make('sales._document-preview', ['documents' => $registration->documents], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    <?php endif; ?>
</div>
<?php /**PATH /Users/mac/Desktop/jeje/minu/resources/views/sales/_readonly-form.blade.php ENDPATH**/ ?>