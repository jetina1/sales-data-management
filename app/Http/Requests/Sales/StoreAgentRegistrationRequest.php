<?php

namespace App\Http\Requests\Sales;

use App\Enums\AgentRegistrationScope;
use App\Enums\Sex;
use App\Http\Requests\Sales\Concerns\MergesSalesRepIdentity;
use App\Http\Requests\Sales\Concerns\ValidatesUniqueAgentTinNumber;
use App\Models\SalesRegistration;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreAgentRegistrationRequest extends FormRequest
{
    use MergesSalesRepIdentity, ValidatesUniqueAgentTinNumber;

    /** @var list<string> */
    private const OPTIONAL_DOCUMENTS = [
        'id_back',
        'trade_licence_page2',
        'contract_page2',
    ];
    public function authorize(): bool
    {
        return $this->user()->can('create', \App\Models\SalesRegistration::class);
    }

    public function rules(): array
    {
        return [
            'draft_id' => ['nullable', 'integer', 'exists:sales_registrations,id'],
            'registration_scope' => ['required', Rule::enum(AgentRegistrationScope::class)],
            'registration_date' => ['required', 'date'],
            'sales_name' => ['required', 'string', 'max:255'],
            'sales_phone_number' => ['required', 'string', 'max:20'],
            'parent_short_code' => ['required', 'string', 'max:50'],
            'tin_number' => array_merge(['required'], $this->uniqueAgentTinNumberRules()),
            'trade_licence_number' => ['required', 'string', 'max:100'],
            'organization_name' => ['required', 'string', 'max:255'],
            'owner_name' => ['required', 'string', 'max:255'],
            'sex' => ['required', Rule::enum(Sex::class)],
            'region' => ['required', 'string', Rule::in(config('fdcms.regions', []))],
            'district' => ['required', 'string', Rule::in(config('fdcms.agent_districts', []))],
            'city' => ['required', 'string', 'max:100'],
            'phone_number' => ['required', 'string', 'max:20'],
            'business_category' => ['required', 'string', 'max:255'],
            'latitude' => ['required', 'numeric'],
            'longitude' => ['required', 'numeric'],
            'id_front' => $this->fileRule('id_front'),
            'id_back' => $this->fileRule('id_back'),
            'trade_licence_page1' => $this->fileRule('trade_licence_page1'),
            'trade_licence_page2' => $this->fileRule('trade_licence_page2'),
            'contract_page1' => $this->fileRule('contract_page1'),
            'contract_page2' => $this->fileRule('contract_page2'),
        ];
    }

    /** @return array<int, string> */
    protected function fileRule(string $key): array
    {
        $image = ['file', 'mimes:jpg,jpeg,png,pdf', 'max:10240'];

        if (in_array($key, self::OPTIONAL_DOCUMENTS, true) || $this->draftHasDocument($key)) {
            return ['nullable', ...$image];
        }

        return ['required', ...$image];
    }

    public function messages(): array
    {
        return $this->uniqueAgentTinNumberMessages();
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
