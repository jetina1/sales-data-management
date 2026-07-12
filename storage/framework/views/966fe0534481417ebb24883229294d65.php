<?php $__env->startSection('title', 'Dashboard'); ?>
<?php $__env->startSection('content'); ?>
<h4 class="mb-4">Dashboard</h4>
<div class="row g-3 mb-4">
    <?php $__currentLoopData = [
        ['label'=>'Total Users','value'=>$stats['total_users'],'icon'=>'person-badge','color'=>'primary'],
        ['label'=>'Active Employees','value'=>$stats['total_employees'],'icon'=>'people','color'=>'info'],
        ['label'=>'Registered Agents','value'=>$stats['registered_agents'],'icon'=>'journal-check','color'=>'success'],
        ['label'=>'Total Records','value'=>$stats['total_records'],'icon'=>'clipboard-data','color'=>'secondary'],
        ['label'=>'Pending Approvals','value'=>$stats['pending_approvals'],'icon'=>'hourglass-split','color'=>'warning'],
        ['label'=>'Approved','value'=>$stats['approved_records'],'icon'=>'check-circle','color'=>'success'],
        ['label'=>'Rejected','value'=>$stats['rejected_records'],'icon'=>'x-circle','color'=>'danger'],
        ['label'=>'Pending Tasks','value'=>$stats['pending_tasks'],'icon'=>'list-task','color'=>'secondary'],
    ]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $card): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
    <div class="col-md-6 col-xl-4 col-xxl-2">
        <div class="card stat-card h-100">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="icon bg-<?php echo e($card['color']); ?> bg-opacity-10 text-<?php echo e($card['color']); ?>">
                    <i class="bi bi-<?php echo e($card['icon']); ?>"></i>
                </div>
                <div>
                    <div class="text-muted small"><?php echo e($card['label']); ?></div>
                    <div class="fs-4 fw-bold"><?php echo e(number_format($card['value'])); ?></div>
                </div>
            </div>
        </div>
    </div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</div>
<div class="row g-4">
    <div class="col-lg-8">
        <div class="card stat-card">
            <div class="card-header bg-white"><strong>Daily Submissions (30 days)</strong></div>
            <div class="card-body">
                <canvas id="dailyChart" height="100"></canvas>
            </div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="card stat-card mb-4">
            <div class="card-header bg-white"><strong>District Counts</strong></div>
            <ul class="list-group list-group-flush">
                <?php $__empty_1 = true; $__currentLoopData = $stats['district_counts']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $row): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <li class="list-group-item d-flex justify-content-between">
                    <span><?php echo e($row->name); ?></span><span class="badge bg-primary"><?php echo e($row->count); ?></span>
                </li>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <li class="list-group-item text-muted">No districts yet</li>
                <?php endif; ?>
            </ul>
        </div>
        <div class="card stat-card">
            <div class="card-header bg-white"><strong>Top Collectors</strong></div>
            <ul class="list-group list-group-flush">
                <?php $__empty_1 = true; $__currentLoopData = $stats['top_collectors']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $c): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <li class="list-group-item d-flex justify-content-between">
                    <span><?php echo e($c->name); ?></span>
                    <span class="badge bg-success"><?php echo e($c->approved); ?> approved</span>
                </li>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <li class="list-group-item text-muted">No data yet</li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>
<?php $__env->startPush('scripts'); ?>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<script>
const dailyData = <?php echo json_encode($stats['daily_submissions'], 15, 512) ?>;
new Chart(document.getElementById('dailyChart'), {
    type: 'line',
    data: {
        labels: dailyData.map(d => d.date),
        datasets: [{ label: 'Submissions', data: dailyData.map(d => d.count), borderColor: '#2563eb', tension: 0.3, fill: true, backgroundColor: 'rgba(37,99,235,.1)' }]
    },
    options: { responsive: true, plugins: { legend: { display: false } } }
});
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /Users/mac/Desktop/jeje/minu/resources/views/dashboard/index.blade.php ENDPATH**/ ?>