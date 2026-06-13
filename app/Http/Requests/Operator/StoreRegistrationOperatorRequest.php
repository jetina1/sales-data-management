<?php

namespace App\Http\Requests\Operator;

use App\Enums\Sex;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreRegistrationOperatorRequest extends FormRequest
{
    public function authorize(): bool
    {
        $registration = $this->route('registration');

        return $registration && ($this->user()?->can('createOperator', $registration) ?? false);
    }

    public function rules(): array
    {
        return [
            'first_name' => ['required', 'string', 'max:100'],
            'last_name' => ['required', 'string', 'max:100'],
            'phone_number' => ['required', 'string', 'max:20', 'regex:/^[\d+\-\s()]{9,20}$/'],
            'age' => ['required', 'integer', 'min:18', 'max:100'],
            'sex' => ['required', Rule::enum(Sex::class)],
        ];
    }

    public function messages(): array
    {
        return [
            'phone_number.regex' => 'Enter a valid phone number (at least 9 digits).',
        ];
    }
}
