<?php

namespace App\Http\Requests\Merchant;

use App\Enums\BusinessType;
use App\Enums\NationalIdType;
use App\Enums\MerchantDocumentType;
use App\Enums\Sex;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreMerchantRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('create', \App\Models\Merchant::class);
    }

    public function rules(): array
    {
        $docMimes = 'mimes:jpg,jpeg,png,pdf';
        $docMax = 'max:5120';

        $rules = [
            'registered_trade_name' => ['required', 'string', 'max:255'],
            'business_type' => ['required', Rule::enum(BusinessType::class)],
            'business_sector_id' => ['nullable', 'exists:business_sectors,id'],
            'trade_license_number' => ['required', 'string', 'max:100'],
            'trade_license_expiry' => ['required', 'date', 'after_or_equal:today'],
            'tin_number' => ['required', 'string', 'max:20'],
            'msisdn' => ['required', 'string', 'max:20'],
            'alternative_phone' => ['nullable', 'string', 'max:20'],
            'email' => ['nullable', 'email', 'max:255'],

            'address.region_id' => ['required', 'exists:regions,id'],
            'address.zone_id' => ['required', 'exists:zones,id'],
            'address.district_id' => ['required', 'exists:districts,id'],
            'address.kebele_id' => ['required', 'exists:kebeles,id'],
            'address.house_number' => ['nullable', 'string', 'max:50'],
            'address.landmark' => ['nullable', 'string', 'max:255'],

            'bank_account.account_name' => ['required', 'string', 'max:255'],
            'bank_account.account_number' => ['required', 'string', 'max:30'],
            'bank_account.branch_id' => ['required', 'exists:branches,id'],

            'operator.full_name' => ['required', 'string', 'max:255'],
            'operator.position' => ['required', 'string', 'max:100'],
            'operator.national_id_type' => ['required', Rule::enum(NationalIdType::class)],
            'operator.sex' => ['required', Rule::enum(Sex::class)],
            'operator.id_number' => ['required', 'string', 'max:50'],
            'operator.date_of_birth' => ['required', 'date', 'before:-18 years'],
            'operator.mobile_number' => ['required', 'string', 'max:20'],

            'submit' => ['sometimes', 'boolean'],
            'lawful_business_declared' => ['sometimes', 'boolean'],
        ];

        $businessType = BusinessType::tryFrom($this->input('business_type', ''));
        $requiredDocs = $businessType
            ? MerchantDocumentType::requiredForBusinessType($businessType)
            : MerchantDocumentType::mandatoryTypes();

        foreach ($requiredDocs as $type) {
            $rules["documents.{$type->value}"] = ['nullable', 'file', $docMimes, $docMax];
        }

        foreach (MerchantDocumentType::optionalTypes() as $type) {
            $rules["documents.{$type->value}"] = ['nullable', 'file', $docMimes, $docMax];
        }

        if ($this->boolean('submit')) {
            $rules['lawful_business_declared'] = ['accepted'];
        }

        return $rules;
    }

    protected function requiresCompanyDocuments(): bool
    {
        $type = $this->input('business_type');
        if (! $type) {
            return false;
        }

        return BusinessType::tryFrom($type)?->requiresCompanyDocuments() ?? false;
    }
}
