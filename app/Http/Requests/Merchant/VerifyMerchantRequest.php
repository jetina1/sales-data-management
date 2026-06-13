<?php

namespace App\Http\Requests\Merchant;

use Illuminate\Foundation\Http\FormRequest;

class VerifyMerchantRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('verify', $this->route('merchant'));
    }

    public function rules(): array
    {
        return [
            'action' => ['required', 'in:approve,reject,return,activate,review'],
            'comment' => ['required_if:action,reject,return', 'nullable', 'string', 'max:2000'],
            'verification_checklist' => ['required_if:action,approve', 'array'],
            'verification_checklist.trade_license_valid' => ['boolean'],
            'verification_checklist.tin_certificate_verified' => ['boolean'],
            'verification_checklist.id_verified' => ['boolean'],
            'verification_checklist.passport_photos_attached' => ['boolean'],
            'verification_checklist.bank_account_verified' => ['boolean'],
            'verification_checklist.additional_company_documents_verified' => ['boolean'],
        ];
    }
}
