<div class="col-md-6">
    <label class="form-label">Region *</label>
    <select name="region" class="form-select" required>
        <option value="">Please select</option>
        <?php $__currentLoopData = $regions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $region): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <option value="<?php echo e($region); ?>" <?php if($field('region') === $region): echo 'selected'; endif; ?>><?php echo e($region); ?></option>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </select>
</div>
<?php /**PATH /Users/mac/Desktop/jeje/minu/resources/views/sales/_field-region.blade.php ENDPATH**/ ?>