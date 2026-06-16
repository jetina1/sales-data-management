<?php
    $regionId = old('region_id', $employee?->region_id ?? ($filters['region_id'] ?? ''));
    $zoneId = old('zone_id', $employee?->zone_id ?? ($filters['zone_id'] ?? ''));
    $districtId = old('district_id', $employee?->district_id ?? ($filters['district_id'] ?? ''));
    $selectClass = ($small ?? false) ? 'form-select form-select-sm' : 'form-select';
    $regionLabel = $regionLabel ?? 'Region';
    $zoneLabel = $zoneLabel ?? 'Zone';
    $districtLabel = $districtLabel ?? 'Area';
    $required = $required ?? false;
?>
<div class="col-12 <?php echo e(($showSalesManagerGeographyNote ?? true) ? '' : 'd-none'); ?>" id="geography-required-note">
    <div class="alert alert-light border py-2 mb-0 small">
        Area Sales Managers must have a <strong>region</strong>, <strong>zone</strong>, and <strong>area</strong> assigned. City is not required.
    </div>
</div>
<div class="<?php echo e($colClass ?? 'col-md-4'); ?>">
    <label class="form-label"><?php echo e($regionLabel); ?><?php echo e($required ? ' *' : ''); ?></label>
    <select name="region_id" id="region_id" class="<?php echo e($selectClass); ?>" <?php echo e($required ? 'required' : ''); ?>>
        <option value=""><?php echo e($regionPlaceholder ?? 'Select Region'); ?></option>
        <?php $__currentLoopData = $regions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $r): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <option value="<?php echo e($r->id); ?>" <?php if((string) $regionId === (string) $r->id): echo 'selected'; endif; ?>><?php echo e($r->name); ?></option>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </select>
</div>
<div class="<?php echo e($colClass ?? 'col-md-4'); ?>">
    <label class="form-label"><?php echo e($zoneLabel); ?></label>
    <select name="zone_id" id="zone_id" class="<?php echo e($selectClass); ?>" data-selected="<?php echo e($zoneId); ?>">
        <option value=""><?php echo e($zonePlaceholder ?? 'Select Zone'); ?></option>
    </select>
</div>
<div class="<?php echo e($colClass ?? 'col-md-4'); ?>">
    <label class="form-label"><?php echo e($districtLabel); ?></label>
    <select name="district_id" id="district_id" class="<?php echo e($selectClass); ?>" data-selected="<?php echo e($districtId); ?>">
        <option value=""><?php echo e($districtPlaceholder ?? 'Select Area'); ?></option>
    </select>
</div>
<?php if($showGeographyRequiredScript ?? true): ?>
<script>
(function () {
    const roleField = document.querySelector('[name="role"]');
    const note = document.getElementById('geography-required-note');
    const fields = ['region_id', 'zone_id', 'district_id'].map((id) => document.getElementById(id)).filter(Boolean);

    function syncGeographyRequired() {
        const required = roleField?.value === 'sales_manager';
        fields.forEach((field) => {
            field.required = required;
        });
        note?.classList.toggle('d-none', !required);
    }

    roleField?.addEventListener('change', syncGeographyRequired);
    syncGeographyRequired();
})();
</script>
<?php endif; ?>
<?php /**PATH /Users/mac/Desktop/jeje/minu/resources/views/employees/_geography-fields.blade.php ENDPATH**/ ?>