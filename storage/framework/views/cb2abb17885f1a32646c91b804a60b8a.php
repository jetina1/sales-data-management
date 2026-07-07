<?php $__env->startSection('title', 'Bulk Import'); ?>
<?php $__env->startSection('content'); ?>
<h4 class="mb-4">Bulk Import Records</h4>
<div class="row g-4">
    <div class="col-md-6">
        <div class="card stat-card">
            <div class="card-body">
                <form method="POST" action="<?php echo e(route('imports.store')); ?>" enctype="multipart/form-data"><?php echo csrf_field(); ?>
                    <div class="mb-3">
                        <label class="form-label">Excel / CSV File *</label>
                        <input type="file" name="file" class="form-control" accept=".xlsx,.xls,.csv" required>
                        <small class="text-muted">Columns: full_name, phone_number, gender, address, category, notes, latitude, longitude</small>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Region *</label>
                        <select name="region_id" id="region_id" class="form-select" required>
                            <option value="">Select Region</option>
                            <?php $__currentLoopData = $regions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $r): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($r->id); ?>"><?php echo e($r->name); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Zone *</label>
                        <select name="zone_id" id="zone_id" class="form-select" required><option value="">Select Zone</option></select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">District *</label>
                        <select name="district_id" id="district_id" class="form-select" required><option value="">Select District</option></select>
                    </div>
                    <button type="submit" class="btn btn-primary">Import Records</button>
                </form>
            </div>
        </div>
    </div>
    <?php if(session('import_batch')): ?>
    <?php $batch = session('import_batch') ?>
    <div class="col-md-6">
        <div class="card stat-card border-success">
            <div class="card-header bg-success text-white">Import Results</div>
            <div class="card-body">
                <p><strong>Total Rows:</strong> <?php echo e($batch->total_rows); ?></p>
                <p class="text-success"><strong>Success:</strong> <?php echo e($batch->success_count); ?></p>
                <p class="text-danger"><strong>Failed:</strong> <?php echo e($batch->failed_count); ?></p>
                <p class="text-warning"><strong>Duplicates:</strong> <?php echo e($batch->duplicate_count); ?></p>
                <?php if($batch->failed_rows): ?>
                <h6 class="mt-3">Failed Rows</h6>
                <div class="table-responsive" style="max-height:300px">
                    <table class="table table-sm">
                        <thead><tr><th>Row</th><th>Errors</th></tr></thead>
                        <tbody>
                            <?php $__currentLoopData = array_slice($batch->failed_rows, 0, 20); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $row): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <tr><td><?php echo e($row['row']); ?></td><td><?php echo e(implode(', ', $row['errors'])); ?></td></tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </tbody>
                    </table>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
    <?php endif; ?>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /Users/mac/Desktop/jeje/minu/resources/views/imports/index.blade.php ENDPATH**/ ?>