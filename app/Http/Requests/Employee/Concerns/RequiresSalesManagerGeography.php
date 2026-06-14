<?php

namespace App\Http\Requests\Employee\Concerns;

use App\Enums\UserRole;
use Illuminate\Validation\Rule;

trait RequiresSalesManagerGeography
{
    /** @return array<string, list<mixed>> */
    protected function salesManagerGeographyRules(): array
    {
        $required = Rule::requiredIf(fn () => $this->input('role') === UserRole::SalesManager->value);

        return [
            'region_id' => ['nullable', $required, 'exists:regions,id'],
            'zone_id' => ['nullable', $required, 'exists:zones,id'],
            'district_id' => ['nullable', $required, 'exists:districts,id'],
        ];
    }
}
