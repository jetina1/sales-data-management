<div class="col-md-6">
    <label class="form-label">District *</label>
    <select name="district" class="form-select" required>
        <option value="">Please select</option>
        <?php $__currentLoopData = $districts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $district): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <option value="<?php echo e($district); ?>" <?php if($field('district') === $district): echo 'selected'; endif; ?>><?php echo e($district); ?></option>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </select>
</div>
<?php /**PATH /Users/mac/Desktop/jeje/minu/resources/views/sales/_field-district.blade.php ENDPATH**/ ?>