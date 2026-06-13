@extends('layouts.app')
@section('title', 'My Drafts')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
    <div>
        <h4 class="mb-0">My Drafts</h4>
        <p class="text-muted small mb-0">Incomplete agent and merchant registrations — tap Continue to finish</p>
    </div>
    <a href="{{ route('sales.register') }}" class="btn btn-primary btn-sm">New registration</a>
</div>
<div class="card stat-card">
    <div class="table-responsive">
        <table class="table table-hover mb-0 align-middle">
            <thead class="table-light">
                <tr>
                    <th>Reference</th>
                    <th>Type</th>
                    <th>Organization</th>
                    <th>Updated</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @forelse($drafts as $draft)
                <tr>
                    <td class="font-monospace small">{{ $draft->reference_code }}</td>
                    <td><span class="badge bg-info">{{ $draft->type->label() }}</span></td>
                    <td>{{ $draft->organization_name }}</td>
                    <td class="text-muted small">{{ $draft->updated_at->format('M d, Y H:i') }}</td>
                    <td class="text-end">
                        <a href="{{ route('sales.register', ['draft' => $draft->id]) }}" class="btn btn-sm btn-primary">Continue</a>
                        <form method="POST" action="{{ route('sales.registrations.destroy', $draft) }}" class="d-inline"
                              onsubmit="return confirm('Delete this draft?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-outline-danger">Delete</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="5" class="text-center text-muted py-5">No drafts yet. Start a registration and your progress will be saved automatically.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($drafts->hasPages())
    <div class="card-footer">{{ $drafts->links() }}</div>
    @endif
</div>
@endsection
