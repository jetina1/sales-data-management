<?php

namespace App\Http\Requests\DataEntry;

use App\Http\Requests\DataEntry\Concerns\ValidatesUniqueAgentShortCode;
use App\Models\DataEntryQueueItem;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateDataEntryQueueStatusRequest extends FormRequest
{
    use ValidatesUniqueAgentShortCode;

    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        if ($this->has('external_reference')) {
            $this->merge([
                'external_reference' => trim((string) $this->input('external_reference')),
            ]);
        }
    }

    /** @return array<string, mixed> */
    public function rules(): array
    {
        /** @var DataEntryQueueItem|null $item */
        $item = $this->route('entryQueue');

        return [
            'status' => ['required', Rule::in(['todo', 'doing', 'submitted', 'invalid'])],
            'external_reference' => array_merge(
                ['required_if:status,submitted', 'nullable'],
                $this->uniqueAgentShortCodeRules($item),
            ),
            'invalid_reason' => ['required_if:status,invalid', 'nullable', 'string', 'max:2000'],
            'notes' => ['nullable', 'string', 'max:2000'],
        ];
    }

    /** @return array<string, string> */
    public function messages(): array
    {
        return array_merge($this->uniqueAgentShortCodeMessages(), [
            'external_reference.required_if' => 'Operator ID is required when marking submitted.',
            'invalid_reason.required_if' => 'A reason is required when marking invalid.',
        ]);
    }
}
