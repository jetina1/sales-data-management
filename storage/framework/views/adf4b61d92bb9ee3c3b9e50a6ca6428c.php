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
                <div class="col-md-3">
                    <label class="form-label">Dataset</label>
                    <select name="dataset" class="form-select">
                        <option value="field_records">Field Records</option>
                        <option value="sales_registrations">Agent Registrations</option>
                    </select>
                </div>
            </div>
            <div class="mt-4 d-flex gap-2">
                <a href="#" onclick="previewReport()" class="btn btn-secondary"><i class="bi bi-eye"></i> Preview</a>
                <a href="#" onclick="exportReport('excel')" class="btn btn-success"><i class="bi bi-file-earmark-excel"></i> Excel</a>
                <a href="#" onclick="exportReport('csv')" class="btn btn-info text-white"><i class="bi bi-filetype-csv"></i> CSV</a>
                <a href="#" onclick="exportReport('pdf')" class="btn btn-danger"><i class="bi bi-file-earmark-pdf"></i> PDF</a>
            </div>
        </form>
    </div>
</div>

<div class="card mt-4">
    <div class="card-body">
        <h6>Preview Results</h6>
        <div id="previewCount" class="mb-2 text-muted"></div>
        <div class="table-responsive">
            <table class="table table-sm" id="previewTable">
                <thead>
                    <tr id="previewHeader">
                        <th>#</th>
                        <th>Organization</th>
                        <th>Phone</th>
                        <th>CBE</th>
                        <th>Short Code</th>
                        <th>Owner</th>
                        <th>Sales Person</th>
                        <th>Sex</th>
                        <th>Region</th>
                        <th>District</th>
                        <th>Operators</th>
                    </tr>
                </thead>
                <tbody></tbody>
            </table>
        </div>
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

function previewReport() {
    const form = document.getElementById('exportForm');
    const dataset = form.querySelector('[name="dataset"]').value;
    const params = new URLSearchParams(new FormData(form));
    fetch(`/api/reports/preview?${params.toString()}`, { headers: { 'Accept': 'application/json' } })
        .then(r => r.json())
        .then(data => {
            const tbody = document.querySelector('#previewTable tbody');
            const headerRow = document.getElementById('previewHeader');
            tbody.innerHTML = '';

            if (dataset === 'sales_registrations') {
                headerRow.innerHTML = `
                    <th>#</th>
                    <th>Organization</th>
                    <th>Phone</th>
                    <th>CBE Account</th>
                    <th>Short Code</th>
                    <th>Owner</th>
                    <th>Sales Person</th>
                    <th>Sex</th>
                    <th>Region</th>
                    <th>District</th>
                    <th>Operators</th>
                `;
            } else {
                headerRow.innerHTML = `
                    <th>#</th>
                    <th>Name</th>
                    <th>Phone</th>
                    <th>Category</th>
                    <th>Region</th>
                    <th>Date</th>
                `;
            }

            const records = data.records || [];
            document.getElementById('previewCount').textContent = `${records.length} record(s)`;
            records.forEach((rec, idx) => {
                const tr = document.createElement('tr');

                if (dataset === 'sales_registrations') {
                    const operatorNames = Array.isArray(rec.operators)
                        ? rec.operators.map(op => `${op.first_name ?? ''} ${op.last_name ?? ''}`.trim()).filter(Boolean).join(', ')
                        : rec.operators || '';

                    tr.innerHTML = `
                        <td>${idx + 1}</td>
                        <td>${rec.organization_name ?? ''}</td>
                        <td>${rec.phone_number ?? ''}</td>
                        <td>${rec.cbe_account_number ?? ''}</td>
                        <td>${rec.parent_short_code ?? ''}</td>
                        <td>${rec.owner_name ?? ''}</td>
                        <td>${rec.sales_name ?? ''}</td>
                        <td>${rec.sex ?? ''}</td>
                        <td>${rec.region ?? ''}</td>
                        <td>${rec.district ?? ''}</td>
                        <td>${operatorNames}</td>
                    `;
                } else {
                    tr.innerHTML = `
                        <td>${idx + 1}</td>
                        <td>${rec.full_name ?? ''}</td>
                        <td>${rec.phone_number ?? ''}</td>
                        <td>${rec.category ?? ''}</td>
                        <td>${rec.region ?? ''}</td>
                        <td>${rec.created_at ?? rec.registration_date ?? ''}</td>
                    `;
                }

                tbody.appendChild(tr);
            });
        })
        .catch(err => console.error(err));
}
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /Users/mac/Desktop/jeje/minu/resources/views/reports/index.blade.php ENDPATH**/ ?>