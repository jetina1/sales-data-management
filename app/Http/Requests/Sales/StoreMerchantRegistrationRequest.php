<?php

namespace App\Http\Requests\Sales;

use App\Enums\SalesBusinessType;
use App\Http\Requests\Sales\Concerns\MergesSalesRepIdentity;
use App\Models\SalesRegistration;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreMerchantRegistrationRequest extends FormRequest
{
    use MergesSalesRepIdentity;
    public function authorize(): bool
    {
        return $this->user()->can('create', \App\Models\SalesRegistration::class);
    }

    public function rules(): array
    {
        return [
            'draft_id' => ['nullable', 'integer', 'exists:sales_registrations,id'],
            'registration_date' => ['required', 'date'],
            'sales_name' => ['required', 'string', 'max:255'],
            'sales_phone_number' => ['required', 'string', 'max:20'],
            'agent_code' => ['required', 'string', 'max:50'],
            'agent_name' => ['nullable', 'string', 'max:255'],
            'region' => ['required', 'string', Rule::in(config('fdcms.regions', []))],
            'business_type' => ['required', Rule::enum(SalesBusinessType::class)],
            'organization_name' => ['required', 'string', 'max:255'],
            'trade_licence_number' => ['required', 'string', 'max:100'],
            'kebele' => ['required', 'string', 'max:100'],
            'phone_number' => ['required', 'string', 'max:20'],
            'trade_licence' => $this->fileRule('trade_licence'),
            'owner_id_image' => $this->fileRule('owner_id_image'),
            'contract_page1' => $this->fileRule('contract_page1'),
            'contract_page5' => $this->fileRule('contract_page5'),
        ];
    }

    /** @return array<int, string> */
    protected function fileRule(string $key): array
    {
        $image = ['file', 'mimes:jpg,jpeg,png,pdf', 'max:10240'];

        if ($this->draftHasDocument($key)) {
            return ['nullable', ...$image];
        }

        return ['required', ...$image];
    }

    protected function draftHasDocument(string $key): bool
    {
        if (! $this->filled('draft_id')) {
            return false;
        }

        $draft = SalesRegistration::query()
            ->with('documents')
            ->where('sales_rep_id', $this->user()->id)
            ->find($this->integer('draft_id'));

        return $draft?->documents->contains('document_key', $key) ?? false;
    }
}
