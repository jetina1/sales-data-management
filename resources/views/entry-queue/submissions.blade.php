@extends('layouts.app')
@section('title', 'Data Entry Status')
@section('content')
<div class="d-flex justify-content-between align-items-start mb-4 flex-wrap gap-2">
    <div>
        <h4 class="mb-1">Data Entry Status</h4>
        <p class="text-muted small mb-0">Track registrations sent for data entry.</p>
    </div>
    <a href="{{ route('sales.register') }}" class="btn btn-primary btn-sm"><i class="bi bi-person-plus me-1"></i> New registration</a>
</div>

<div class="row g-3 mb-4">
    @foreach([
        ['label'=>'Awaiting assignment','value'=>$stats['unassigned'] ?? 0,'color'=>'warning'],
        ['label'=>'To Do','value'=>$stats['todo'],'color'=>'secondary'],
        ['label'=>'In Progress','value'=>$stats['doing'],'color'=>'info'],
        ['label'=>'Entered','value'=>$stats['submitted'],'color'=>'success'],
    ] as $card)
    <div class="col-6 col-md-3">
        <div class="card stat-card h-100">
            <div class="card-body py-3">
                <div class="text-muted small">{{ $card['label'] }}</div>
                <div class="fs-4 fw-bold text-{{ $card['color'] }}">{{ number_format($card['value']) }}</div>
            </div>
        </div>
    </div>
    @endforeach
</div>

<div class="card stat-card">
    <div class="card-header bg-white"><strong>Registrations list</strong></div>
    <div class="table-responsive">
        <table class="table table-hover mb-0 align-middle">
            <thead class="table-light">
                <tr>
                    <th>Queue ref</th>
                    <th>Registration</th>
                    <th>Name</th>
                    <th>Type</th>
                    <th>Short code</th>
                    <th>Status</th>
                    <th>Assigned to</th>
                    <th>Submitted</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @forelse($items as $item)
                @php $reg = $item->salesRegistration; @endphp
                <tr>
                    <td class="font-monospace small">{{ $item->reference_code }}</td>
                    <td class="font-monospace small text-muted">{{ $reg?->reference_code ?? '—' }}</td>
                    <td>
                        @if($reg)
                        {{ $reg->agent_name ?: $reg->organization_name }}
                        @else
                        {{ $item->title }}
                        @endif
                    </td>
                    <td>
                        @if($reg)
                        <span class="badge bg-info">{{ $reg->type->label() }}</span>
                        @else
                        —
                        @endif
                    </td>
                    <td class="font-monospace small">
                        {{ $item->external_reference ?? $reg?->displayShortCode() ?? '—' }}
                    </td>
                    <td>
                        @if($reg && $reg->isReturnedForCorrection())
                        <span class="badge bg-danger">Needs correction</span>
                        @else
                        <span class="badge {{ $item->status->badgeClass() }}">{{ $item->status->label() }}</span>
                        @endif
                    </td>
                    <td class="small">{{ $item->assignee?->name ?? '—' }}</td>
                    <td class="small text-muted">{{ $item->submitted_at?->format('M d, Y') ?? '—' }}</td>
                    <td class="text-end">
                        @if($reg)
                            @if($reg->isReturnedForCorrection())
                            <a href="{{ route('sales.register', ['correction' => $reg->id]) }}" class="btn btn-sm btn-danger">Correct</a>
                            @endif
                        <a href="{{ route('sales.registrations.show', $reg) }}" class="btn btn-sm btn-outline-primary">View</a>
                        @endif
                    </td>
                </tr>
                @empty
                <tr><td colspan="9" class="text-center text-muted py-5">No registrations in data entry yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($items->hasPages())
    <div class="card-footer">{{ $items->links() }}</div>
    @endif
</div>
@endsection
