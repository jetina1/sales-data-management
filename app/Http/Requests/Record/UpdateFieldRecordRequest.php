<?php

namespace App\Http\Requests\Record;

use App\Enums\Gender;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateFieldRecordRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('update', $this->route('record'));
    }

    public function rules(): array
    {
        return [
            'full_name' => ['sometimes', 'string', 'max:255'],
            'phone_number' => ['sometimes', 'string', 'max:20'],
            'gender' => ['sometimes', Rule::enum(Gender::class)],
            'address' => ['sometimes', 'string'],
            'category' => ['sometimes', 'string', 'max:100'],
            'notes' => ['nullable', 'string'],
            'latitude' => ['nullable', 'numeric', 'between:-90,90'],
            'longitude' => ['nullable', 'numeric', 'between:-180,180'],
            'region_id' => ['sometimes', 'exists:regions,id'],
            'zone_id' => ['sometimes', 'exists:zones,id'],
            'district_id' => ['sometimes', 'exists:districts,id'],
            'kebele_id' => ['nullable', 'exists:kebeles,id'],
            'updated_at' => ['nullable', 'date'],
            'attachments' => ['nullable', 'array'],
            'attachments.*' => ['file', 'max:10240', 'mimes:jpg,jpeg,png,pdf,doc,docx'],
        ];
    }
}
