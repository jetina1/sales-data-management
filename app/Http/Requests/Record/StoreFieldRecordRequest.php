<?php

namespace App\Http\Requests\Record;

use App\Enums\Gender;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreFieldRecordRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('create', \App\Models\FieldRecord::class);
    }

    public function rules(): array
    {
        return [
            'full_name' => ['required', 'string', 'max:255'],
            'phone_number' => ['required', 'string', 'max:20'],
            'gender' => ['required', Rule::enum(Gender::class)],
            'address' => ['required', 'string'],
            'category' => ['required', 'string', 'max:100'],
            'notes' => ['nullable', 'string'],
            'latitude' => ['nullable', 'numeric', 'between:-90,90'],
            'longitude' => ['nullable', 'numeric', 'between:-180,180'],
            'region_id' => ['required', 'exists:regions,id'],
            'zone_id' => ['required', 'exists:zones,id'],
            'district_id' => ['required', 'exists:districts,id'],
            'kebele_id' => ['nullable', 'exists:kebeles,id'],
            'attachments' => ['nullable', 'array'],
            'attachments.*' => ['file', 'max:10240', 'mimes:jpg,jpeg,png,pdf,doc,docx'],
        ];
    }
}
