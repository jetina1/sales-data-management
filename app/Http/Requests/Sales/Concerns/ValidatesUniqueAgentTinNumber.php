<?php

namespace App\Http\Requests\Sales\Concerns;

use App\Enums\RegistrationType;
use Illuminate\Validation\Rule;

trait ValidatesUniqueAgentTinNumber
{
    /** @return list<string|Rule> */
    protected function uniqueAgentTinNumberRules(): array
    {
        $rule = Rule::unique('sales_registrations', 'tin_number')
            ->where('type', RegistrationType::Agent->value);

        $ignoreId = $this->input('draft_id') ?? $this->route('registration')?->id;

        if ($ignoreId) {
            $rule->ignore($ignoreId);
        }

        return ['string', 'max:50', $rule];
    }

    /** @return array<string, string> */
    protected function uniqueAgentTinNumberMessages(): array
    {
        return [
            'tin_number.unique' => 'This TIN number is already registered for an agent.',
        ];
    }
}
