<?php

namespace App\Http\Requests\Sales;

use Illuminate\Foundation\Http\FormRequest;

class MarkSalesRegistrationInvalidRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('markInvalid', $this->route('registration'));
    }

    /** @return array<string, mixed> */
    public function rules(): array
    {
        return [
            'invalid_reason' => ['required', 'string', 'min:10', 'max:2000'],
        ];
    }

    /** @return array<string, string> */
    public function messages(): array
    {
        return [
            'invalid_reason.required' => 'A reason is required when marking invalid.',
            'invalid_reason.min' => 'Please provide a more detailed reason (at least 10 characters).',
        ];
    }
}
