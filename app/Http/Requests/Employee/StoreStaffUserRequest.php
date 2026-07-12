<?php

namespace App\Http\Requests\Employee;

use App\Enums\UserRole;
use App\Http\Requests\Employee\Concerns\RequiresSalesManagerGeography;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreStaffUserRequest extends FormRequest
{
    use RequiresSalesManagerGeography;
    public function authorize(): bool
    {
        return $this->user()->can('create', \App\Models\User::class);
    }

    public function rules(): array
    {
        $allowedRoles = $this->user()->isAdmin()
            ? [
                UserRole::FieldCollector->value,
                UserRole::SalesManager->value,
                UserRole::Distributor->value,
                UserRole::DataEntryOfficer->value,
                UserRole::Supervisor->value,
                UserRole::Admin->value,
            ]
            : ($this->user()->isAreaScopedManager()
                ? [
                    UserRole::FieldCollector->value,
                    UserRole::SalesManager->value,
                ]
                : [UserRole::FieldCollector->value]);

        $geographyRules = $this->user()->isAreaScopedManager()
            ? [
                'region_id' => ['required', 'exists:regions,id'],
                'zone_id' => ['required', 'exists:zones,id'],
                'district_id' => ['required', 'exists:districts,id'],
            ]
            : $this->salesManagerGeographyRules();

        return array_merge([
            'first_name' => ['required', 'string', 'max:100'],
            'last_name' => ['required', 'string', 'max:100'],
            'phone' => ['required', 'string', 'max:20'],
            'role' => ['required', Rule::in($allowedRoles)],
            'contract' => ['required', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:10240'],
        ], $geographyRules);
    }

    protected function prepareForValidation(): void
    {
        if (! $this->user()->isAreaScopedManager()) {
            return;
        }

        $manager = $this->user();

        $this->merge([
            'region_id' => $manager->region_id,
            'zone_id' => $manager->zone_id,
            'district_id' => $manager->district_id,
        ]);
    }

    public function withValidator($validator): void
    {
        $validator->after(function ($validator) {
            if (! $this->user()->isAreaScopedManager()) {
                return;
            }

            $manager = $this->user();

            if (! $manager->region_id || ! $manager->zone_id || ! $manager->district_id) {
                $validator->errors()->add(
                    'region_id',
                    'Your account has no assigned region, zone, or area. Contact an administrator before registering sales staff.',
                );
            }
        });
    }
}
