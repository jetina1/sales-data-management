<?php

namespace App\Http\Requests\Merchant;

use App\Enums\BusinessType;
use App\Enums\NationalIdType;
use App\Enums\MerchantDocumentType;
use App\Enums\Sex;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SaveMerchantDraftRequest extends FormRequest
{
    public function authorize(): bool
    {
        $merchant = $this->route('merchant');

        if ($merchant) {
            return $this->user()->can('update', $merchant);
        }

        return $this->user()->can('create', \App\Models\Merchant::class);
    }

    public function rules(): array
    {
        $docMimes = 'mimes:jpg,jpeg,png,pdf';
        $docMax = 'max:5120';

        $rules = [
            'registered_trade_name' => ['required', 'string', 'max:255'],
            'business_type' => ['nullable', Rule::enum(BusinessType::class)],
            'business_sector_id' => ['nullable', 'exists:business_sectors,id'],
            'trade_license_number' => ['nullable', 'string', 'max:100'],
            'trade_license_expiry' => ['nullable', 'date'],
            'tin_number' => ['nullable', 'string', 'max:20'],
            'msisdn' => ['nullable', 'string', 'max:20'],
            'alternative_phone' => ['nullable', 'string', 'max:20'],
            'email' => ['nullable', 'email', 'max:255'],

            'address' => ['nullable', 'array'],
            'address.region_id' => ['nullable', 'exists:regions,id'],
            'address.zone_id' => ['nullable', 'exists:zones,id'],
            'address.district_id' => ['nullable', 'exists:districts,id'],
            'address.kebele_id' => ['nullable', 'exists:kebeles,id'],
            'address.house_number' => ['nullable', 'string', 'max:50'],
            'address.landmark' => ['nullable', 'string', 'max:255'],

            'bank_account' => ['nullable', 'array'],
            'bank_account.account_name' => ['nullable', 'string', 'max:255'],
            'bank_account.account_number' => ['nullable', 'string', 'max:30'],
            'bank_account.branch_id' => ['nullable', 'exists:branches,id'],

            'operator' => ['nullable', 'array'],
            'operator.full_name' => ['nullable', 'string', 'max:255'],
            'operator.position' => ['nullable', 'string', 'max:100'],
            'operator.national_id_type' => ['nullable', Rule::enum(NationalIdType::class)],
            'operator.sex' => ['nullable', Rule::enum(Sex::class)],
            'operator.id_number' => ['nullable', 'string', 'max:50'],
            'operator.date_of_birth' => ['nullable', 'date'],
            'operator.mobile_number' => ['nullable', 'string', 'max:20'],

            'save_draft' => ['sometimes', 'boolean'],
            'submit' => ['sometimes', 'boolean'],
        ];

        foreach (MerchantDocumentType::cases() as $type) {
            $rules["documents.{$type->value}"] = ['nullable', 'file', $docMimes, $docMax];
        }

        return $rules;
    }
}
