@extends('layouts.app')
@section('title', 'Notifications')
@section('content')
<div class="d-flex justify-content-between mb-4">
    <h4>Notifications</h4>
    <form action="{{ route('notifications.read-all') }}" method="POST">@csrf
        <button class="btn btn-sm btn-outline-secondary">Mark all read</button>
    </form>
</div>
<div class="card stat-card">
    <div class="list-group list-group-flush">
        @forelse($notifications as $n)
        <form action="{{ route('notifications.read', $n->id) }}" method="POST" class="d-block m-0">
            @csrf
            <button type="submit" class="list-group-item list-group-item-action w-100 text-start border-0 rounded-0 {{ $n->read_at ? '' : 'fw-bold' }}">
                {{ $n->data['message'] ?? 'Notification' }}
                <small class="text-muted d-block">{{ $n->created_at->diffForHumans() }}</small>
            </button>
        </form>
        @empty
        <div class="list-group-item text-muted">No notifications</div>
        @endforelse
    </div>
    <div class="card-footer">{{ $notifications->links() }}</div>
</div>
@endsection
