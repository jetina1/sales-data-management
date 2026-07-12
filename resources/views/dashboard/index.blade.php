@extends('layouts.app')
@section('title', 'Dashboard')
@section('content')
<h4 class="mb-4">Dashboard</h4>
<div class="row g-3 mb-4">
    @foreach([
        ['label'=>'Total Users','value'=>$stats['total_users'],'icon'=>'person-badge','color'=>'primary'],
        ['label'=>'Active Employees','value'=>$stats['total_employees'],'icon'=>'people','color'=>'info'],
        ['label'=>'Registered Agents','value'=>$stats['registered_agents'],'icon'=>'journal-check','color'=>'success'],
        ['label'=>'Total Records','value'=>$stats['total_records'],'icon'=>'clipboard-data','color'=>'secondary'],
        ['label'=>'Pending Approvals','value'=>$stats['pending_approvals'],'icon'=>'hourglass-split','color'=>'warning'],
        ['label'=>'Approved','value'=>$stats['approved_records'],'icon'=>'check-circle','color'=>'success'],
        ['label'=>'Rejected','value'=>$stats['rejected_records'],'icon'=>'x-circle','color'=>'danger'],
        ['label'=>'Pending Tasks','value'=>$stats['pending_tasks'],'icon'=>'list-task','color'=>'secondary'],
    ] as $card)
    <div class="col-md-6 col-xl-4 col-xxl-2">
        <div class="card stat-card h-100">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="icon bg-{{ $card['color'] }} bg-opacity-10 text-{{ $card['color'] }}">
                    <i class="bi bi-{{ $card['icon'] }}"></i>
                </div>
                <div>
                    <div class="text-muted small">{{ $card['label'] }}</div>
                    <div class="fs-4 fw-bold">{{ number_format($card['value']) }}</div>
                </div>
            </div>
        </div>
    </div>
    @endforeach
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
                @forelse($stats['district_counts'] as $row)
                <li class="list-group-item d-flex justify-content-between">
                    <span>{{ $row->name }}</span><span class="badge bg-primary">{{ $row->count }}</span>
                </li>
                @empty
                <li class="list-group-item text-muted">No districts yet</li>
                @endforelse
            </ul>
        </div>
        <div class="card stat-card">
            <div class="card-header bg-white"><strong>Top Collectors</strong></div>
            <ul class="list-group list-group-flush">
                @forelse($stats['top_collectors'] as $c)
                <li class="list-group-item d-flex justify-content-between">
                    <span>{{ $c->name }}</span>
                    <span class="badge bg-success">{{ $c->approved }} approved</span>
                </li>
                @empty
                <li class="list-group-item text-muted">No data yet</li>
                @endforelse
            </ul>
        </div>
    </div>
</div>
@endsection
@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<script>
const dailyData = @json($stats['daily_submissions']);
new Chart(document.getElementById('dailyChart'), {
    type: 'line',
    data: {
        labels: dailyData.map(d => d.date),
        datasets: [{ label: 'Submissions', data: dailyData.map(d => d.count), borderColor: '#2563eb', tension: 0.3, fill: true, backgroundColor: 'rgba(37,99,235,.1)' }]
    },
    options: { responsive: true, plugins: { legend: { display: false } } }
});
</script>
@endpush
