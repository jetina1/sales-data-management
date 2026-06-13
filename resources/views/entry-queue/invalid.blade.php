@extends('layouts.app')
@section('title', 'Invalid Registrations')

@section('content')
<div class="d-flex justify-content-between align-items-start mb-4 flex-wrap gap-2">
    <div>
        <h4 class="mb-1">Invalid registrations</h4>
        <p class="text-muted small mb-0">Review issues flagged by data entry officers and notify sales to correct and resubmit.</p>
    </div>
    <a href="{{ route('entry-queue.index') }}" class="btn btn-sm btn-light">
        <i class="bi bi-arrow-left me-1"></i> Back to dashboard
    </a>
</div>

@if(session('success'))
<div class="alert alert-success">{{ session('success') }}</div>
@endif
@if(session('error'))
<div class="alert alert-danger">{{ session('error') }}</div>
@endif

<div class="card stat-card">
    <div class="card-header bg-white d-flex justify-content-between align-items-center">
        <strong>Awaiting sales notification</strong>
        <span class="badge bg-danger">{{ $items->total() }}</span>
    </div>
    <div class="table-responsive">
        <table class="table table-hover mb-0 align-middle">
            <thead class="table-light">
                <tr>
                    <th>Queue ref</th>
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
                @forelse($items as $item)
                @php $reg = $item->salesRegistration; @endphp
                <tr>
                    <td class="font-monospace small">{{ $item->reference_code }}</td>
                    <td class="font-monospace small text-muted">{{ $reg?->reference_code ?? '—' }}</td>
                    <td>{{ $reg?->organization_name ?? $item->title }}</td>
                    <td class="small">{{ $reg?->salesRep?->name ?? '—' }}</td>
                    <td class="small">{{ $item->invalidatedBy?->name ?? '—' }}</td>
                    <td class="small" style="max-width:280px">{{ $item->invalid_reason }}</td>
                    <td class="small">
                        @if($item->sales_notified_at)
                        <span class="text-success">{{ $item->sales_notified_at->format('M d, Y H:i') }}</span>
                        @else
                        <span class="text-danger">Not yet</span>
                        @endif
                    </td>
                    <td class="text-end">
                        <div class="d-flex flex-wrap gap-1 justify-content-end">
                            <a href="{{ route('entry-queue.form', $item) }}" class="btn btn-sm btn-outline-primary">View</a>
                            @can('notifySales', $item)
                            @if(! $item->sales_notified_at)
                            <form method="POST" action="{{ route('entry-queue.notify-sales', $item) }}" class="d-inline"
                                  onsubmit="return confirm('Notify {{ $reg?->salesRep?->name ?? 'sales rep' }} to correct this registration?')">@csrf
                                <button type="submit" class="btn btn-sm btn-danger">Notify sales</button>
                            </form>
                            @endif
                            @endcan
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="8" class="text-center text-muted py-5">No invalid registrations right now.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($items->hasPages())
    <div class="card-footer">{{ $items->links() }}</div>
    @endif
</div>
@endsection
