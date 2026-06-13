@extends('layouts.app')
@section('title', $employee->name)
@section('content')
<div class="d-flex justify-content-between mb-4">
    <h4>{{ $employee->name }}</h4>
    <div>
        @can('update', $employee)<a href="{{ route('employees.edit', $employee) }}" class="btn btn-outline-primary btn-sm">Edit</a>@endcan
        <a href="{{ route('employees.index') }}" class="btn btn-light btn-sm">Back</a>
    </div>
</div>

@if(session('staff_credentials'))
<div class="alert alert-success">
    <strong>{{ session('staff_credentials.role') }} account created.</strong> Share these login details:
    <ul class="mb-0 mt-2">
        <li><strong>Username:</strong> <code>{{ session('staff_credentials.username') }}</code></li>
        <li><strong>Password:</strong> <code>{{ session('staff_credentials.password') }}</code></li>
        <li><strong>Phone:</strong> <code>{{ session('staff_credentials.phone') }}</code></li>
    </ul>
</div>
@elseif(session('sales_credentials'))
<div class="alert alert-success">
    <strong>Sales account created.</strong> Share these login details:
    <ul class="mb-0 mt-2">
        <li><strong>Username:</strong> <code>{{ session('sales_credentials.username') }}</code></li>
        <li><strong>Password:</strong> <code>{{ session('sales_credentials.password') }}</code></li>
        <li><strong>Phone:</strong> <code>{{ session('sales_credentials.phone') }}</code></li>
    </ul>
</div>
@endif

<div class="row g-4">
    <div class="col-md-4">
        <div class="card stat-card">
            <div class="card-body">
                @if($employee->username)
                <p><strong>Username:</strong> <code>{{ $employee->username }}</code></p>
                @endif
                <p><strong>Email:</strong> {{ $employee->email }}</p>
                <p><strong>Phone:</strong> {{ $employee->phone ?? '-' }}</p>
                <p><strong>Role:</strong> {{ $employee->role->label() }}</p>
                <p><strong>Status:</strong> {{ $employee->employee_status->label() }}</p>
                <p><strong>Region:</strong> {{ $employee->region?->name ?? '-' }}</p>
                <p><strong>Zone:</strong> {{ $employee->zone?->name ?? '-' }}</p>
                <p><strong>District:</strong> {{ $employee->district?->name ?? '-' }}</p>
                @if($employee->contract_path)
                <p class="mb-0">
                    <strong>Contract:</strong>
                    <a href="{{ route('employees.contract', $employee) }}" class="btn btn-sm btn-outline-secondary ms-1">Download</a>
                </p>
                @endif
            </div>
        </div>
    </div>
    <div class="col-md-8">
        <div class="row g-3 mb-4">
            @foreach([['total_records','Total Records'],['approved','Approved'],['rejected','Rejected'],['pending','Pending']] as [$key, $label])
            <div class="col-6 col-md-3">
                <div class="card stat-card text-center p-3">
                    <div class="text-muted small">{{ $label }}</div>
                    <div class="fs-4 fw-bold">{{ $stats[$key] }}</div>
                </div>
            </div>
            @endforeach
            <div class="col-6 col-md-3">
                <div class="card stat-card text-center p-3">
                    <div class="text-muted small">Approval Rate</div>
                    <div class="fs-4 fw-bold">{{ $stats['approval_rate'] }}%</div>
                </div>
            </div>
        </div>
        <div class="card stat-card">
            <div class="card-header bg-white"><strong>Activity History</strong></div>
            <div class="list-group list-group-flush">
                @forelse($activity as $log)
                <div class="list-group-item">
                    <span class="badge bg-secondary">{{ $log->action->value }}</span>
                    {{ $log->description ?? 'Action performed' }}
                    <small class="text-muted float-end">{{ $log->created_at->diffForHumans() }}</small>
                </div>
                @empty
                <div class="list-group-item text-muted">No activity recorded</div>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection
