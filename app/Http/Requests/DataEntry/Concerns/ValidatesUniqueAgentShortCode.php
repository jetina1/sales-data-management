<?php

namespace App\Http\Requests\DataEntry\Concerns;

use App\Enums\DataEntryQueueStatus;
use App\Models\DataEntryQueueItem;
use App\Rules\AgentShortCodeInQuota;
use Illuminate\Validation\Rule;

trait ValidatesUniqueAgentShortCode
{
    /** @return list<string|Rule> */
    protected function uniqueAgentShortCodeRules(?DataEntryQueueItem $item = null): array
    {
        $rules = ['string', 'max:50'];

        if ($this->input('status') !== DataEntryQueueStatus::Submitted->value) {
            return $rules;
        }

        $rules[] = new AgentShortCodeInQuota;

        $rules[] = Rule::unique('sales_registrations', 'cbe_short_code')
            ->whereNotNull('cbe_short_code')
            ->ignore($item?->sales_registration_id);

        $rules[] = Rule::unique('data_entry_queue', 'external_reference')
            ->where('status', DataEntryQueueStatus::Submitted->value)
            ->ignore($item?->id);

        return $rules;
    }

    /** @return array<string, string> */
    protected function uniqueAgentShortCodeMessages(): array
    {
        return [
            'external_reference.unique' => 'This operator ID is already used.',
        ];
    }
}
