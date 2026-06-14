<?php

namespace Tests\Feature;

use App\Enums\DataEntryQueueStatus;
use App\Enums\RegistrationType;
use App\Enums\SalesRegistrationStatus;
use App\Enums\Sex;
use App\Enums\UserRole;
use App\Models\DataEntryQueueItem;
use App\Models\RegistrationOperator;
use App\Models\SalesRegistration;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AgentActivationTest extends TestCase
{
    use RefreshDatabase;

    protected function createActivationPendingRegistration(User $salesRep): SalesRegistration
    {
        $registration = SalesRegistration::create([
            'reference_code' => 'AG-2026-00100',
            'type' => RegistrationType::Agent,
            'registration_date' => now()->toDateString(),
            'sales_rep_id' => $salesRep->id,
            'sales_name' => $salesRep->name,
            'sales_phone_number' => '0911111111',
            'organization_name' => 'Activation Test Org',
            'phone_number' => '0922222222',
            'status' => SalesRegistrationStatus::ActivationPending,
            'parent_short_code' => '405900',
            'cbe_short_code' => '405900',
        ]);

        DataEntryQueueItem::create([
            'reference_code' => 'DE-2026-00100',
            'title' => $registration->displayTitle(),
            'file_name' => 'doc.pdf',
            'file_path' => 'data-entry-queue/doc.pdf',
            'mime_type' => 'application/pdf',
            'file_size' => 1000,
            'status' => DataEntryQueueStatus::Submitted,
            'sales_registration_id' => $registration->id,
            'collector_id' => $salesRep->id,
            'created_by' => $salesRep->id,
            'external_reference' => '405900',
            'submitted_at' => now(),
        ]);

        RegistrationOperator::create([
            'sales_registration_id' => $registration->id,
            'operator_code' => 'TEST78',
            'username' => 'TESTAR',
            'first_name' => 'Test',
            'last_name' => 'Operator',
            'phone_number' => '0912345678',
            'age' => 30,
            'sex' => Sex::Male,
            'created_by' => $salesRep->id,
        ]);

        return $registration;
    }

    public function test_sales_rep_can_activate_operator_within_agent(): void
    {
        $salesRep = User::factory()->create(['role' => UserRole::FieldCollector]);
        $registration = $this->createActivationPendingRegistration($salesRep);
        $operator = $registration->operators()->firstOrFail();

        $this->actingAs($salesRep)
            ->post(route('sales.registrations.operators.activate', [$registration, $operator]))
            ->assertRedirect(route('sales.registrations.show', $registration))
            ->assertSessionHas('success');

        $operator->refresh();
        $registration->refresh();

        $this->assertNotNull($operator->activated_at);
        $this->assertSame($salesRep->id, $operator->activated_by);
        $this->assertSame(SalesRegistrationStatus::Activated, $registration->status);
        $this->assertTrue($registration->isAgentRegistrationComplete());
    }

    public function test_other_sales_rep_cannot_activate_operator(): void
    {
        $salesRep = User::factory()->create(['role' => UserRole::FieldCollector]);
        $otherSalesRep = User::factory()->create(['role' => UserRole::FieldCollector]);
        $registration = $this->createActivationPendingRegistration($salesRep);
        $operator = $registration->operators()->firstOrFail();

        $this->actingAs($otherSalesRep)
            ->post(route('sales.registrations.operators.activate', [$registration, $operator]))
            ->assertForbidden();
    }

    public function test_agent_without_operator_is_incomplete(): void
    {
        $salesRep = User::factory()->create(['role' => UserRole::FieldCollector]);

        $registration = SalesRegistration::create([
            'reference_code' => 'AG-2026-00101',
            'type' => RegistrationType::Agent,
            'registration_date' => now()->toDateString(),
            'sales_rep_id' => $salesRep->id,
            'sales_name' => $salesRep->name,
            'sales_phone_number' => '0911111111',
            'organization_name' => 'Incomplete Agent Org',
            'phone_number' => '0922222222',
            'status' => SalesRegistrationStatus::Completed,
        ]);

        $this->assertFalse($registration->isAgentRegistrationComplete());
        $this->assertTrue($registration->awaitingOperatorSetup());
        $this->assertSame('Incomplete — No Operator', $registration->statusLabel());
    }

    public function test_agent_stays_pending_until_all_operators_are_activated(): void
    {
        $salesRep = User::factory()->create(['role' => UserRole::FieldCollector]);
        $registration = $this->createActivationPendingRegistration($salesRep);

        RegistrationOperator::create([
            'sales_registration_id' => $registration->id,
            'operator_code' => 'TEST99',
            'username' => 'TEST2AR',
            'first_name' => 'Second',
            'last_name' => 'Operator',
            'phone_number' => '0999999999',
            'age' => 28,
            'sex' => Sex::Female,
            'created_by' => $salesRep->id,
        ]);

        $operators = $registration->operators()->orderBy('id')->get();

        $this->actingAs($salesRep)
            ->post(route('sales.registrations.operators.activate', [$registration, $operators[0]]))
            ->assertRedirect();

        $registration->refresh();
        $this->assertSame(SalesRegistrationStatus::ActivationPending, $registration->status);
        $this->assertFalse($registration->isAgentRegistrationComplete());

        $this->actingAs($salesRep)
            ->post(route('sales.registrations.operators.activate', [$registration, $operators[1]]))
            ->assertRedirect();

        $registration->refresh();
        $this->assertSame(SalesRegistrationStatus::Activated, $registration->status);
        $this->assertTrue($registration->isAgentRegistrationComplete());
    }
}
