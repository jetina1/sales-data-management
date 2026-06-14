<?php

namespace Tests\Feature;

use App\Enums\AgentRegistrationScope;
use App\Enums\RegistrationType;
use App\Enums\SalesRegistrationStatus;
use App\Models\SalesRegistration;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AgentRegistrationTinUniqueTest extends TestCase
{
    use RefreshDatabase;

    /** @return array<string, mixed> */
    private function agentPayload(string $tin, ?int $draftId = null): array
    {
        $payload = [
            'registration_scope' => AgentRegistrationScope::AgentOnly->value,
            'registration_date' => now()->toDateString(),
            'parent_short_code' => '405900',
            'tin_number' => $tin,
            'trade_licence_number' => 'TL-10001',
            'organization_name' => 'Test Organization',
            'owner_name' => 'Test Owner',
            'region' => 'Addis Ababa',
            'district' => 'North Addis Ababa',
            'city' => 'Bole',
            'phone_number' => '0911223344',
            'id_front' => UploadedFile::fake()->image('id_front.jpg'),
            'trade_licence_page1' => UploadedFile::fake()->image('trade_licence_page1.jpg'),
            'contract_page1' => UploadedFile::fake()->image('contract_page1.jpg'),
        ];

        if ($draftId !== null) {
            $payload['draft_id'] = $draftId;
        }

        return $payload;
    }

    public function test_agent_tin_number_must_be_unique(): void
    {
        Storage::fake('public');

        $salesRep = User::factory()->create();

        SalesRegistration::create([
            'reference_code' => 'AG-2026-00001',
            'type' => RegistrationType::Agent,
            'registration_date' => now()->toDateString(),
            'sales_rep_id' => $salesRep->id,
            'sales_name' => $salesRep->name,
            'sales_phone_number' => '0911111111',
            'organization_name' => 'Existing Agent Org',
            'phone_number' => '0922222222',
            'tin_number' => '0001234567',
            'status' => SalesRegistrationStatus::Submitted,
        ]);

        $this->actingAs(User::factory()->create())
            ->post(route('sales.register.agent'), $this->agentPayload('0001234567'))
            ->assertSessionHasErrors(['tin_number' => 'This TIN number is already registered for an agent.']);
    }

    public function test_agent_can_reuse_tin_on_own_draft_when_submitting(): void
    {
        Storage::fake('public');

        $salesRep = User::factory()->create();

        $draft = SalesRegistration::create([
            'reference_code' => 'AG-2026-00002',
            'type' => RegistrationType::Agent,
            'registration_date' => now()->toDateString(),
            'sales_rep_id' => $salesRep->id,
            'sales_name' => $salesRep->name,
            'sales_phone_number' => '0911111111',
            'organization_name' => 'Draft Agent Org',
            'phone_number' => '0922222222',
            'tin_number' => '0007654321',
            'status' => SalesRegistrationStatus::Draft,
        ]);

        $this->actingAs($salesRep)
            ->post(route('sales.register.agent'), $this->agentPayload('0007654321', $draft->id))
            ->assertRedirect(route('sales.register'))
            ->assertSessionHas('registration_success');

        $this->assertSame('0007654321', $draft->fresh()->tin_number);
        $this->assertFalse($draft->fresh()->isDraft());
    }
}
