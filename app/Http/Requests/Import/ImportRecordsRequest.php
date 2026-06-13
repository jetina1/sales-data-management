<?php

namespace App\Http\Requests\Import;

use Illuminate\Foundation\Http\FormRequest;

class ImportRecordsRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('bulk-import');
    }

    public function rules(): array
    {
        return [
            'file' => ['required', 'file', 'mimes:xlsx,xls,csv', 'max:10240'],
            'region_id' => ['required', 'exists:regions,id'],
            'zone_id' => ['required', 'exists:zones,id'],
            'district_id' => ['required', 'exists:districts,id'],
        ];
    }
}
