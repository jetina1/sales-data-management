@extends('layouts.app')
@section('title', 'Audit Logs')
@section('content')
<h4 class="mb-4">Audit Logs</h4>
<div class="card stat-card">
    <div class="table-responsive">
        <table class="table table-hover table-sm mb-0">
            <thead class="table-light">
                <tr><th>User</th><th>Action</th><th>Description</th><th>IP</th><th>Date</th></tr>
            </thead>
            <tbody>
                @forelse($logs as $log)
                <tr>
                    <td>{{ $log->user?->name ?? 'System' }}</td>
                    <td><span class="badge bg-secondary">{{ $log->action->value }}</span></td>
                    <td>{{ $log->description ?? ($log->auditable_type ? class_basename($log->auditable_type).' #'.$log->auditable_id : '-') }}</td>
                    <td>{{ $log->ip_address }}</td>
                    <td>{{ $log->created_at->format('M d, Y H:i') }}</td>
                </tr>
                @empty
                <tr><td colspan="5" class="text-center text-muted py-4">No audit logs</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="card-footer">{{ $logs->links() }}</div>
</div>
@endsection
