<?php

namespace App\Http\Requests\Sales\Concerns;

trait MergesSalesRepIdentity
{
    protected function prepareForValidation(): void
    {
        $user = $this->user();

        $this->merge([
            'sales_name' => $user->name,
            'sales_phone_number' => $user->phone ?? '',
        ]);
    }
}
