@extends('layouts.app')
@section('title', 'Register Staff')
@section('content')
<div class="d-flex justify-content-between align-items-start mb-4 flex-wrap gap-2">
    <div>
        <h4 class="mb-1">Register Staff</h4>
        <p class="text-muted small mb-0">
            @if($usesManagerGeography ?? false)
                Create a sales account in your assigned area — username and password are generated automatically.
            @else
                Create a staff account — username and password are generated automatically.
            @endif
        </p>
    </div>
    <a href="{{ route('employees.index') }}" class="btn btn-sm btn-outline-secondary">Back to Employees</a>
</div>

@if($errors->any())
<div class="alert alert-danger">
    @foreach($errors->all() as $error)<div>{{ $error }}</div>@endforeach
</div>
@endif

<div class="row g-4">
    <div class="col-lg-7">
        <div class="card stat-card">
            <div class="card-body">
                <form method="POST" action="{{ route('employees.sales.store') }}" enctype="multipart/form-data" id="staff-register-form">
                    @csrf
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">First name *</label>
                            <input type="text" name="first_name" id="first_name" class="form-control" value="{{ old('first_name') }}" required autofocus>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Last name *</label>
                            <input type="text" name="last_name" id="last_name" class="form-control" value="{{ old('last_name') }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Phone number *</label>
                            <input type="tel" name="phone" id="phone" class="form-control" value="{{ old('phone') }}" required placeholder="+251920128232">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Role *</label>
                            <select name="role" id="role" class="form-select" required>
                                <option value="">Select role</option>
                                @foreach($roles as $value => $label)
                                <option value="{{ $value }}" @selected(old('role') === $value)>{{ $label }}</option>
                                @endforeach
                            </select>
                        </div>
                        @unless($usesManagerGeography ?? false)
                        @include('employees._geography-fields', [
                            'regions' => $regions,
                            'required' => false,
                            'showSalesManagerGeographyNote' => true,
                            'showGeographyRequiredScript' => true,
                        ])
                        @endunless
                        <div class="col-md-6">
                            <label class="form-label">Username</label>
                            <input type="text" id="generated-username" class="form-control font-monospace bg-light" value="—" readonly tabindex="-1" aria-readonly="true">
                            <div class="form-text">Auto-generated from first name, phone, and role.</div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Password</label>
                            <input type="text" id="generated-password" class="form-control font-monospace bg-light" value="—" readonly tabindex="-1" aria-readonly="true">
                            <div class="form-text">Auto-generated — first name in capitals + 1234.</div>
                        </div>
                        <div class="col-12">
                            <label class="form-label">ID *</label>
                            <input type="file" name="contract" class="form-control" accept=".pdf,image/*" required>
                            <div class="form-text">Upload the signed ID or contract document (PDF or image).</div>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary mt-4">Create Account</button>
                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-5">
        <div class="card stat-card border-primary border-opacity-25">
            <div class="card-body">
                <h6 class="text-primary mb-3">Generated credentials (preview)</h6>
                <p class="small text-muted mb-3">Share these with the user after creation.</p>
                <dl class="row mb-0 small">
                    <dt class="col-sm-4">Username</dt>
                    <dd class="col-sm-8 font-monospace" id="preview-username">—</dd>
                    <dt class="col-sm-4">Password</dt>
                    <dd class="col-sm-8 font-monospace" id="preview-password">—</dd>
                </dl>
                <hr>
                <!-- <ul class="small text-muted mb-0 ps-3">
                    <li id="username-rule">Sales / area sales manager / data entry username = first name in capitals + last 2 phone digits</li>
                    <li>Admin username = first name in capitals + <code>AR</code></li>
                    <li>Password = first name in capitals + <code>1234</code> (all roles)</li>
                    <li>Login with username or phone + password</li>
                </ul> -->
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="{{ asset('js/sales-register-preview.js') }}"></script>
@endpush
