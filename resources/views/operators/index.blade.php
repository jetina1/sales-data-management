@extends('layouts.app')
@section('title', 'Operator Setup')

@section('content')
<div class="d-flex justify-content-between align-items-start mb-4 flex-wrap gap-2">
    <div>
        <h4 class="mb-1">Operator Setup</h4>
        <p class="text-muted small mb-0">
            @if(auth()->user()->isDataEntryOfficer())
                Create operators for organizations you have entered and marked submitted.
            @else
                Create operators for organizations after data entry has been marked submitted.
            @endif
        </p>
    </div>
</div>

<div class="row g-3 mb-4">
    @foreach([
        ['label' => 'Submitted organizations', 'value' => $stats['submitted'], 'color' => 'primary'],
        ['label' => 'Operators created', 'value' => $stats['with_operators'], 'color' => 'success'],
        ['label' => 'Pending operator setup', 'value' => $stats['pending_operators'], 'color' => 'warning'],
        ['label' => 'Total operators', 'value' => $stats['total_operators'], 'color' => 'info'],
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

<div class="card stat-card mb-4">
    <div class="card-body">
        <form method="GET" class="row g-2 align-items-end">
            <div class="col-md-5">
                <label class="form-label small text-muted mb-1">Search</label>
                <input type="text" name="q" class="form-control form-control-sm" placeholder="Organization, reference, agent name..." value="{{ request('q') }}">
            </div>
            <div class="col-md-4">
                <label class="form-label small text-muted mb-1">Filter</label>
                <select name="filter" class="form-select form-select-sm">
                    <option value="">All submitted</option>
                    <option value="pending" @selected(request('filter') === 'pending')>Pending operator setup</option>
                    <option value="created" @selected(request('filter') === 'created')>Has operators</option>
                </select>
            </div>
            <div class="col-md-3">
                <button type="submit" class="btn btn-sm btn-primary w-100">Apply</button>
            </div>
        </form>
    </div>
</div>

<div class="card stat-card">
    <div class="card-header bg-white"><strong>Submitted organizations</strong></div>
    <div class="table-responsive">
        <table class="table table-hover mb-0 align-middle">
            <thead class="table-light">
                <tr>
                    <th>Registration</th>
                    <th>Organization</th>
                    <th>Type</th>
                    <th>Short code</th>
                    <th>Submitted</th>
                    <th>Operators</th>
                    <th>Status</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @forelse($registrations as $registration)
                @php $queue = $registration->queueItem; @endphp
                <tr>
                    <td class="font-monospace small">{{ $registration->reference_code }}</td>
                    <td>
                        <div class="fw-semibold">{{ $registration->organization_name }}</div>
                        @if($registration->agent_name)
                        <div class="small text-muted">{{ $registration->agent_name }}</div>
                        @endif
                    </td>
                    <td><span class="badge bg-info">{{ $registration->type->label() }}</span></td>
                    <td class="font-monospace small">
                        {{ $queue?->external_reference ?? $registration->displayShortCode() ?? '—' }}
                    </td>
                    <td class="small text-muted">{{ $queue?->submitted_at?->format('M d, Y') ?? '—' }}</td>
                    <td>
                        <span class="badge bg-secondary">{{ $registration->operators_count }}</span>
                    </td>
                    <td>
                        @if($registration->operators_count > 0)
                        <span class="badge bg-success">Operator created</span>
                        @else
                        <span class="badge bg-warning text-dark">Pending</span>
                        @endif
                    </td>
                    <td class="text-end">
                        <a href="{{ route('operators.show', $registration) }}" class="btn btn-sm btn-outline-primary">
                            {{ $registration->operators_count > 0 ? 'Manage' : 'Create operator' }}
                        </a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="8" class="text-center text-muted py-5">
                        No submitted organizations ready for operator setup.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($registrations->hasPages())
    <div class="card-footer">{{ $registrations->links() }}</div>
    @endif
</div>
@endsection
