@extends('layouts.app')
@section('title', 'Workflow Overview')
@section('content')
@php $s = $tracking['summary']; @endphp
<div class="d-flex justify-content-between align-items-start mb-4 flex-wrap gap-2">
    <div>
        <h4 class="mb-1">Sales & Data Entry Overview</h4>
        <p class="text-muted small mb-0">Monitor collector submissions and data entry progress.</p>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('entry-queue.distribute') }}" class="btn btn-primary btn-sm">Distribute queue</a>
        <a href="{{ route('sales.register') }}" class="btn btn-outline-primary btn-sm">Register agent / merchant</a>
    </div>
</div>

@include('entry-queue._short-code-quota', ['shortCodeQuota' => $shortCodeQuota])

<div class="row g-3 mb-4">
    @foreach([
        ['label'=>'Total collected','value'=>$s['total_collected'],'color'=>'primary'],
        ['label'=>'Awaiting assignment','value'=>$s['awaiting_assignment'],'color'=>'warning'],
        ['label'=>'In progress','value'=>$s['in_progress'],'color'=>'info'],
        ['label'=>'Entered','value'=>$s['entered'],'color'=>'success'],
        ['label'=>'Entered today','value'=>$s['entered_today'],'color'=>'success'],
        ['label'=>'Invalid forms','value'=>$s['invalid'],'color'=>'danger'],
        ['label'=>'Awaiting notify','value'=>$s['invalid_awaiting_notify'],'color'=>'danger'],
        ['label'=>'Sales notified','value'=>$s['invalid_notified'],'color'=>'secondary'],
    ] as $card)
    <div class="col-6 col-md-3 col-xl">
        <div class="card stat-card h-100">
            <div class="card-body py-3">
                <div class="text-muted small">{{ $card['label'] }}</div>
                <div class="fs-4 fw-bold text-{{ $card['color'] }}">{{ number_format($card['value']) }}</div>
            </div>
        </div>
    </div>
    @endforeach
</div>

@if(($tracking['invalid_items'] ?? collect())->isNotEmpty())
<div class="card stat-card mb-4 border-danger border-opacity-25">
    <div class="card-header bg-white d-flex justify-content-between align-items-center">
        <strong class="text-danger"><i class="bi bi-exclamation-octagon me-1"></i> Invalid forms</strong>
        <a href="{{ route('entry-queue.invalid') }}" class="btn btn-sm btn-outline-danger">View all</a>
    </div>
    <div class="table-responsive">
        <table class="table table-hover mb-0 align-middle">
            <thead class="table-light">
                <tr>
                    <th>Registration</th>
                    <th>Organization</th>
                    <th>Sales rep</th>
                    <th>Marked by</th>
                    <th>Reason</th>
                    <th>Notified</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($tracking['invalid_items'] as $item)
                @php $reg = $item->salesRegistration; @endphp
                <tr>
                    <td class="font-monospace small">{{ $reg?->reference_code ?? $item->reference_code }}</td>
                    <td>{{ $reg?->organization_name ?? $item->title }}</td>
                    <td class="small">{{ $reg?->salesRep?->name ?? '—' }}</td>
                    <td class="small">{{ $item->invalidatedBy?->name ?? '—' }}</td>
                    <td class="small" style="max-width:240px">{{ $item->invalid_reason }}</td>
                    <td class="small">
                        @if($item->sales_notified_at)
                        <span class="text-success">{{ $item->sales_notified_at->format('M d, H:i') }}</span>
                        @else
                        <span class="badge bg-danger">Pending</span>
                        @endif
                    </td>
                    <td class="text-end">
                        <div class="d-flex flex-wrap gap-1 justify-content-end">
                            <a href="{{ route('entry-queue.form', $item) }}" class="btn btn-sm btn-outline-primary">View</a>
                            @can('notifySales', $item)
                            @if(! $item->sales_notified_at)
                            <form method="POST" action="{{ route('entry-queue.notify-sales', $item) }}" class="d-inline"
                                  onsubmit="return confirm('Notify sales to correct this registration?')">@csrf
                                <button type="submit" class="btn btn-sm btn-danger">Notify sales</button>
                            </form>
                            @endif
                            @endcan
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endif

<div class="row g-4">
    <div class="col-lg-6">
        <div class="card stat-card h-100">
            <div class="card-header bg-white"><strong>Sales reps</strong></div>
            <div class="table-responsive">
                <table class="table table-sm mb-0">
                    <thead><tr><th>Name</th><th>Collected</th><th>Awaiting</th><th>Entered</th></tr></thead>
                    <tbody>
                        @foreach($tracking['collectors'] as $c)
                        <tr>
                            <td>{{ $c['name'] }}</td>
                            <td>{{ $c['collected'] }}</td>
                            <td>{{ $c['awaiting_entry'] }}</td>
                            <td>{{ $c['entered'] }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="col-lg-6">
        <div class="card stat-card h-100">
            <div class="card-header bg-white"><strong>Data entry officers</strong></div>
            <div class="table-responsive">
                <table class="table table-sm mb-0">
                    <thead><tr><th>Name</th><th>Assigned</th><th>In progress</th><th>Entered</th></tr></thead>
                    <tbody>
                        @foreach($tracking['officers'] as $o)
                        <tr>
                            <td>{{ $o['name'] }}</td>
                            <td>{{ $o['assigned'] }}</td>
                            <td>{{ $o['in_progress'] }}</td>
                            <td>{{ $o['entered'] }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
