<?php

namespace App\Http\Requests\Record;

use Illuminate\Foundation\Http\FormRequest;

class VerifyFieldRecordRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('verify', $this->route('record'));
    }

    public function rules(): array
    {
        return [
            'verification_comment' => ['required_if:action,reject', 'nullable', 'string', 'max:1000'],
            'action' => ['required', 'in:approve,reject'],
        ];
    }
}
