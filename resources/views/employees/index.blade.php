@extends('layouts.app')
@section('title', 'Employees')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="mb-1">Employees</h4>
        <p class="text-muted small mb-0">
            @if(auth()->user()->isSalesManager())
                Manage your sales team — register new sales staff and update their details.
            @else
                All staff — sales, data entry, supervisors, and admins.
            @endif
        </p>
    </div>
    @can('create', App\Models\User::class)
    <div class="d-flex gap-2">
        <a href="{{ route('employees.sales.create') }}" class="btn btn-primary"><i class="bi bi-person-plus"></i> Register Staff</a>
        @if(auth()->user()->isAdmin())
        <a href="{{ route('employees.create') }}" class="btn btn-outline-primary"><i class="bi bi-plus-lg"></i> Add Employee</a>
        @endif
    </div>
    @endcan
</div>
<div class="card stat-card mb-4">
    <div class="card-body">
        <form method="GET" action="{{ route('employees.index') }}" class="row g-2 align-items-end">
            <div class="col-md-3">
                <label class="form-label small text-muted mb-1">Search</label>
                <input type="text" name="search" class="form-control form-control-sm" placeholder="Name, username, phone..." value="{{ $filters['search'] ?? '' }}">
            </div>
            <div class="col-md-2">
                <label class="form-label small text-muted mb-1">Parent org code</label>
                <input type="text" name="parent_short_code" class="form-control form-control-sm" placeholder="e.g. 405900" value="{{ $filters['parent_short_code'] ?? '' }}">
            </div>
            <div class="col-md-2">
                <label class="form-label small text-muted mb-1">Role</label>
                <select name="role" class="form-select form-select-sm">
                    <option value="">All Roles</option>
                    @foreach($roles as $val => $label)
                    <option value="{{ $val }}" @selected(($filters['role'] ?? '') == $val)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label small text-muted mb-1">Status</label>
                <select name="employee_status" class="form-select form-select-sm">
                    <option value="">All Status</option>
                    <option value="active" @selected(($filters['employee_status'] ?? '') == 'active')>Active</option>
                    <option value="inactive" @selected(($filters['employee_status'] ?? '') == 'inactive')>Inactive</option>
                </select>
            </div>
            @include('employees._geography-fields', [
                'regions' => $regions,
                'filters' => $filters,
                'small' => true,
                'colClass' => 'col-md-2',
                'regionLabel' => 'Region',
                'zoneLabel' => 'Zone',
                'districtLabel' => 'Area',
                'regionPlaceholder' => 'All Regions',
                'zonePlaceholder' => 'All Zones',
                'districtPlaceholder' => 'All Areas',
            ])
            <div class="col-md-1">
                <button type="submit" class="btn btn-sm btn-secondary w-100">Filter</button>
            </div>
            <div class="col-md-1">
                <a href="{{ route('employees.index') }}" class="btn btn-sm btn-outline-secondary w-100">Clear</a>
            </div>
        </form>
    </div>
</div>
<div class="card stat-card">
    <div class="table-responsive">
        <table class="table table-hover mb-0 align-middle">
            <thead class="table-light">
                <tr>
                    <th>Name</th>
                    <th>Username</th>
                    <th>Phone</th>
                    <th>Role</th>
                    <th>Region / Area</th>
                    <th>Parent org codes</th>
                    <th>Status</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @forelse($employees as $e)
                @php
                    $parentCodes = $e->salesRegistrations
                        ->pluck('parent_short_code')
                        ->filter()
                        ->unique()
                        ->values();
                @endphp
                <tr>
                    <td>
                        <div class="fw-semibold">{{ $e->name }}</div>
                        <div class="text-muted small">{{ $e->email }}</div>
                    </td>
                    <td class="font-monospace small">{{ $e->username ?? '—' }}</td>
                    <td class="small">{{ $e->phone ?? '—' }}</td>
                    <td><span class="badge bg-info">{{ $e->role->label() }}</span></td>
                    <td class="small">
                        {{ $e->region?->name ?? '—' }}
                        @if($e->district?->name)
                        <span class="text-muted">/ {{ $e->district->name }}</span>
                        @endif
                    </td>
                    <td class="small font-monospace">
                        @if($parentCodes->isNotEmpty())
                            {{ $parentCodes->take(3)->join(', ') }}
                            @if($parentCodes->count() > 3)
                            <span class="text-muted">+{{ $parentCodes->count() - 3 }}</span>
                            @endif
                        @else
                            —
                        @endif
                    </td>
                    <td><span class="badge {{ $e->employee_status->value === 'active' ? 'bg-success' : 'bg-secondary' }}">{{ $e->employee_status->label() }}</span></td>
                    <td><a href="{{ route('employees.show', $e) }}" class="btn btn-sm btn-outline-primary">View</a></td>
                </tr>
                @empty
                <tr><td colspan="8" class="text-center text-muted py-4">No employees found</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="card-footer">{{ $employees->links() }}</div>
</div>
@endsection
