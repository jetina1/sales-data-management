@extends('layouts.app')
@section('title', 'My Drafts')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="mb-0">My Drafts</h4>
        <p class="text-muted small mb-0">Incomplete or returned merchant applications</p>
    </div>
</div>
<div class="card stat-card">
    <div class="table-responsive">
        <table class="table table-hover mb-0 align-middle">
            <thead class="table-light">
                <tr>
                    <th>Application ID</th>
                    <th>Trade Name</th>
                    <th>Status</th>
                    <th>Updated</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @forelse($merchants as $m)
                <tr>
                    <td class="font-monospace small">{{ $m->application_id }}</td>
                    <td>{{ $m->registered_trade_name }}</td>
                    <td><span class="badge {{ $m->status->badgeClass() }}">{{ $m->status->label() }}</span></td>
                    <td class="text-muted small">{{ $m->updated_at->format('M d, Y H:i') }}</td>
                    <td class="text-end">
                        @can('update', $m)
                        <a href="{{ route('merchants.edit', $m) }}" class="btn btn-sm btn-primary">Continue</a>
                        @endcan
                        <a href="{{ route('merchants.show', $m) }}" class="btn btn-sm btn-outline-primary">View</a>
                        @can('delete', $m)
                        <form method="POST" action="{{ route('merchants.destroy', $m) }}" class="d-inline" onsubmit="return confirm('Delete this draft?')">@csrf @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger">Delete</button>
                        </form>
                        @endcan
                    </td>
                </tr>
                @empty
                <tr><td colspan="5" class="text-center text-muted py-5">No drafts yet</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($merchants->hasPages())
    <div class="card-footer">{{ $merchants->links() }}</div>
    @endif
</div>
@endsection
