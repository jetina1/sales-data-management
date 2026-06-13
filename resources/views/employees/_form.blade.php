<div class="row g-3">
    <div class="col-md-6">
        <label class="form-label">Username *</label>
        <input type="text" name="username" class="form-control" value="{{ old('username', $employee->username ?? '') }}" required autocomplete="off">
        <div class="form-text">Used for login (stored uppercase).</div>
    </div>
    <div class="col-md-6">
        <label class="form-label">Display Name *</label>
        <input type="text" name="name" class="form-control" value="{{ old('name', $employee->name ?? '') }}" required>
    </div>
    <div class="col-md-6">
        <label class="form-label">Email *</label>
        <input type="email" name="email" class="form-control" value="{{ old('email', $employee->email ?? '') }}" required>
    </div>
    <div class="col-md-6">
        <label class="form-label">Phone</label>
        <input type="text" name="phone" class="form-control" value="{{ old('phone', $employee->phone ?? '') }}">
    </div>
    <div class="col-md-6">
        <label class="form-label">Password {{ isset($employee) ? '' : '*' }}</label>
        <input type="password" name="password" class="form-control" {{ isset($employee) ? '' : 'required' }}>
    </div>
    <div class="col-md-6">
        <label class="form-label">Confirm Password</label>
        <input type="password" name="password_confirmation" class="form-control">
    </div>
    <div class="col-md-3">
        <label class="form-label">Role *</label>
        <select name="role" class="form-select" required>
            @foreach($roles as $val => $label)
            <option value="{{ $val }}" @selected(old('role', $employee?->role->value ?? '') == $val)>{{ $label }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-md-3">
        <label class="form-label">Status *</label>
        <select name="employee_status" class="form-select" required>
            <option value="active" @selected(old('employee_status', $employee?->employee_status->value ?? 'active') == 'active')>Active</option>
            <option value="inactive" @selected(old('employee_status', $employee?->employee_status->value ?? '') == 'inactive')>Inactive</option>
        </select>
    </div>
    @include('employees._geography-fields', ['employee' => $employee ?? null, 'regions' => $regions])
</div>
