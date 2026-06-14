<?php $__env->startSection('title', 'Reports'); ?>
<?php $__env->startSection('content'); ?>
<h4 class="mb-4">Export Reports</h4>
<div class="card stat-card">
    <div class="card-body">
        <form id="exportForm">
            <div class="row g-3">
                <div class="col-md-3"><label class="form-label">Date From</label><input type="date" name="date_from" id="date_from" class="form-control"></div>
                <div class="col-md-3"><label class="form-label">Date To</label><input type="date" name="date_to" id="date_to" class="form-control"></div>
                <div class="col-md-3">
                    <label class="form-label">Region</label>
                    <select name="region_id" id="region_id" class="form-select">
                        <option value="">All</option>
                        <?php $__currentLoopData = $regions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $r): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($r->id); ?>"><?php echo e($r->name); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Status</label>
                    <select name="status" class="form-select">
                        <option value="">All</option>
                        <?php $__currentLoopData = \App\Enums\RecordStatus::cases(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $s): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($s->value); ?>"><?php echo e($s->label()); ?></option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                </div>
            </div>
            <div class="mt-4 d-flex gap-2">
                <a href="#" onclick="exportReport('excel')" class="btn btn-success"><i class="bi bi-file-earmark-excel"></i> Excel</a>
                <a href="#" onclick="exportReport('csv')" class="btn btn-info text-white"><i class="bi bi-filetype-csv"></i> CSV</a>
                <a href="#" onclick="exportReport('pdf')" class="btn btn-danger"><i class="bi bi-file-earmark-pdf"></i> PDF</a>
            </div>
        </form>
    </div>
</div>
<?php $__env->stopSection(); ?>
<?php $__env->startPush('scripts'); ?>
<script>
function exportReport(format) {
    const form = document.getElementById('exportForm');
    const params = new URLSearchParams(new FormData(form));
    window.location = `<?php echo e(url('reports/export')); ?>/${format}?` + params.toString();
}
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /Users/mac/Desktop/jeje/minu/resources/views/reports/index.blade.php ENDPATH**/ ?>