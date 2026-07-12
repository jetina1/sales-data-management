<?php

namespace App\Http\Requests\Sales;

use App\Enums\AgentRegistrationScope;
use App\Enums\RegistrationType;
use App\Enums\SalesBusinessType;
use App\Http\Requests\Sales\Concerns\MergesSalesRepIdentity;
use App\Http\Requests\Sales\Concerns\ValidatesUniqueAgentTinNumber;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SaveSalesRegistrationDraftRequest extends FormRequest
{
    use MergesSalesRepIdentity, ValidatesUniqueAgentTinNumber;
    public function authorize(): bool
    {
        $registration = $this->route('registration');

        if ($registration) {
            return $this->user()->can('update', $registration);
        }

        if ($this->filled('draft_id')) {
            $draft = \App\Models\SalesRegistration::query()
                ->where('sales_rep_id', $this->user()->id)
                ->find($this->integer('draft_id'));

            return $draft && $this->user()->can('update', $draft);
        }

        return $this->user()->can('create', \App\Models\SalesRegistration::class);
    }

    public function rules(): array
    {
        $image = ['nullable', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:10240'];
        $type = $this->registrationType();

        $rules = [
            'draft_id' => ['nullable', 'integer', 'exists:sales_registrations,id'],
            'registration_date' => ['nullable', 'date'],
            'sales_name' => ['nullable', 'string', 'max:255'],
            'sales_phone_number' => ['nullable', 'string', 'max:20'],
            'organization_name' => ['nullable', 'string', 'max:255'],
            'phone_number' => ['nullable', 'string', 'max:20'],
            'trade_licence_number' => ['nullable', 'string', 'max:100'],
        ];

        if ($type === RegistrationType::Agent) {
            $rules = array_merge($rules, [
                'registration_scope' => ['nullable', Rule::enum(AgentRegistrationScope::class)],
                'parent_short_code' => ['nullable', 'string', 'max:50'],
                'tin_number' => array_merge(['nullable'], $this->uniqueAgentTinNumberRules()),
                'owner_name' => ['nullable', 'string', 'max:255'],
                'region' => ['nullable', 'string', Rule::in(config('fdcms.regions', []))],
                'district' => ['nullable', 'string', Rule::in(config('fdcms.agent_districts', []))],
                'city' => ['nullable', 'string', 'max:100'],
                'id_front' => $image,
                'id_back' => $image,
                'trade_licence_page1' => $image,
                'trade_licence_page2' => $image,
                'contract_page1' => $image,
                'contract_page2' => $image,
                'business_category' => ['nullable', 'string', 'max:255'],
                'latitude' => ['nullable', 'numeric'],
                'longitude' => ['nullable', 'numeric'],
            ]);
        } else {
            $rules = array_merge($rules, [
                'agent_code' => ['nullable', 'string', 'max:50'],
                'agent_name' => ['nullable', 'string', 'max:255'],
                'region' => ['nullable', 'string', Rule::in(config('fdcms.regions', []))],
                'business_type' => ['nullable', Rule::enum(SalesBusinessType::class)],
                'kebele' => ['nullable', 'string', 'max:100'],
                'trade_licence' => $image,
                'owner_id_image' => $image,
                'contract_page1' => $image,
                'contract_page5' => $image,
            ]);
        }

        return $rules;
    }

    public function messages(): array
    {
        return $this->uniqueAgentTinNumberMessages();
    }

    protected function registrationType(): RegistrationType
    {
        if ($this->route('registration')) {
            return $this->route('registration')->type;
        }

        return str_contains($this->path(), 'merchant')
            ? RegistrationType::Merchant
            : RegistrationType::Agent;
    }
}
