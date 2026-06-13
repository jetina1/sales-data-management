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
        <a href="{{ route('notifications.read', $n->id) }}" class="list-group-item list-group-item-action {{ $n->read_at ? '' : 'fw-bold' }}">
            {{ $n->data['message'] ?? 'Notification' }}
            <small class="text-muted d-block">{{ $n->created_at->diffForHumans() }}</small>
        </a>
        @empty
        <div class="list-group-item text-muted">No notifications</div>
        @endforelse
    </div>
    <div class="card-footer">{{ $notifications->links() }}</div>
</div>
@endsection
