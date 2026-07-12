<?php

namespace App\Http\Requests\Employee;

use App\Enums\EmployeeStatus;
use App\Enums\UserRole;
use App\Http\Requests\Employee\Concerns\RequiresSalesManagerGeography;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateEmployeeRequest extends FormRequest
{
    use RequiresSalesManagerGeography;
    public function authorize(): bool
    {
        return $this->user()->can('update', $this->route('employee'));
    }

    public function rules(): array
    {
        $userId = $this->route('employee')->id;
        $allowedRoles = $this->user()->isAdmin()
            ? null
            : ($this->user()->isAreaScopedManager()
                ? [UserRole::FieldCollector->value, UserRole::SalesManager->value]
                : null);

        return array_merge([
            'name' => ['required', 'string', 'max:255'],
            'username' => ['required', 'string', 'max:50', 'alpha_dash', Rule::unique('users', 'username')->ignore($userId)],
            'email' => ['required', 'email', Rule::unique('users', 'email')->ignore($userId)],
            'phone' => ['nullable', 'string', 'max:20'],
            'password' => ['nullable', 'string', 'min:8', 'confirmed'],
            'role' => ['sometimes', $allowedRoles ? Rule::in($allowedRoles) : Rule::enum(UserRole::class)],
            'employee_status' => ['sometimes', Rule::enum(EmployeeStatus::class)],
        ], $this->salesManagerGeographyRules());
    }
}
