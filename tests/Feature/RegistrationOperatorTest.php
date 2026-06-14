<?php

namespace Tests\Feature;

use App\Enums\DataEntryQueueStatus;
use App\Enums\RegistrationType;
use App\Enums\SalesRegistrationStatus;
use App\Enums\Sex;
use App\Enums\UserRole;
use App\Models\DataEntryQueueItem;
use App\Models\SalesRegistration;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RegistrationOperatorTest extends TestCase
{
    use RefreshDatabase;

    protected function createSubmittedRegistration(?User $officer = null): SalesRegistration
    {
        $salesRep = User::factory()->create(['role' => UserRole::FieldCollector]);

        $registration = SalesRegistration::create([
            'reference_code' => 'AG-2026-00099',
            'type' => RegistrationType::Agent,
            'registration_date' => now()->toDateString(),
            'sales_rep_id' => $salesRep->id,
            'sales_name' => $salesRep->name,
            'sales_phone_number' => '0911111111',
            'organization_name' => 'Test Organization',
            'phone_number' => '0922222222',
            'status' => SalesRegistrationStatus::Completed,
        ]);

        DataEntryQueueItem::create([
            'reference_code' => 'DE-2026-00099',
            'title' => $registration->displayTitle(),
            'file_name' => 'doc.pdf',
            'file_path' => 'data-entry-queue/doc.pdf',
            'mime_type' => 'application/pdf',
            'file_size' => 1000,
            'status' => DataEntryQueueStatus::Submitted,
            'sales_registration_id' => $registration->id,
            'collector_id' => $salesRep->id,
            'assigned_to' => $officer?->id,
            'assigned_by' => $officer?->id,
            'created_by' => $salesRep->id,
            'external_reference' => '405900',
            'submitted_at' => now(),
        ]);

        return $registration;
    }

    public function test_admin_can_create_operator_with_generated_credentials(): void
    {
        $admin = User::factory()->create(['role' => UserRole::Admin]);
        $registration = $this->createSubmittedRegistration();

        $this->actingAs($admin)
            ->post(route('operators.store', $registration), [
                'first_name' => 'John',
                'last_name' => 'Doe',
                'phone_number' => '0912345678',
                'age' => 30,
                'sex' => Sex::Male->value,
            ])
            ->assertRedirect(route('operators.show', $registration));

        $this->assertDatabaseHas('registration_operators', [
            'sales_registration_id' => $registration->id,
            'operator_code' => 'JOHN78',
            'username' => 'JOHNAR',
            'first_name' => 'John',
            'last_name' => 'Doe',
            'phone_number' => '0912345678',
            'age' => 30,
            'sex' => Sex::Male->value,
            'created_by' => $admin->id,
        ]);

        $this->assertSame(SalesRegistrationStatus::ActivationPending, $registration->fresh()->status);
    }

    public function test_data_entry_officer_can_create_operator_for_assigned_organization(): void
    {
        $officer = User::factory()->create(['role' => UserRole::DataEntryOfficer]);
        $registration = $this->createSubmittedRegistration($officer);

        $this->actingAs($officer)
            ->post(route('operators.store', $registration), [
                'first_name' => 'Abebe',
                'last_name' => 'Kebede',
                'phone_number' => '0911223344',
                'age' => 25,
                'sex' => Sex::Male->value,
            ])
            ->assertRedirect(route('operators.show', $registration));

        $this->assertDatabaseHas('registration_operators', [
            'sales_registration_id' => $registration->id,
            'operator_code' => 'ABEBE44',
            'username' => 'ABEBEAR',
            'created_by' => $officer->id,
        ]);
    }

    public function test_data_entry_officer_cannot_create_operator_for_unassigned_organization(): void
    {
        $officer = User::factory()->create(['role' => UserRole::DataEntryOfficer]);
        $otherOfficer = User::factory()->create(['role' => UserRole::DataEntryOfficer]);
        $registration = $this->createSubmittedRegistration($otherOfficer);

        $this->actingAs($officer)
            ->post(route('operators.store', $registration), [
                'first_name' => 'Abebe',
                'last_name' => 'Kebede',
                'phone_number' => '0911223344',
                'age' => 25,
                'sex' => Sex::Male->value,
            ])
            ->assertForbidden();
    }

    public function test_data_entry_officer_can_access_operator_setup_for_assigned_items(): void
    {
        $officer = User::factory()->create(['role' => UserRole::DataEntryOfficer]);
        $registration = $this->createSubmittedRegistration($officer);

        $this->actingAs($officer)
            ->get(route('operators.index'))
            ->assertOk()
            ->assertSee($registration->organization_name);
    }

    public function test_data_entry_officer_cannot_register_agent(): void
    {
        $officer = User::factory()->create(['role' => UserRole::DataEntryOfficer]);

        $this->actingAs($officer)
            ->get(route('sales.register'))
            ->assertForbidden();

        $this->assertFalse($officer->can('create', \App\Models\SalesRegistration::class));
    }

    public function test_organization_can_have_multiple_operators(): void
    {
        $admin = User::factory()->create(['role' => UserRole::Admin]);
        $registration = $this->createSubmittedRegistration();

        $this->actingAs($admin)->post(route('operators.store', $registration), [
            'first_name' => 'John',
            'last_name' => 'Doe',
            'phone_number' => '0912345678',
            'age' => 30,
            'sex' => Sex::Male->value,
        ])->assertRedirect();

        $this->actingAs($admin)->post(route('operators.store', $registration), [
            'first_name' => 'Jane',
            'last_name' => 'Smith',
            'phone_number' => '0998765432',
            'age' => 28,
            'sex' => Sex::Female->value,
        ])->assertRedirect();

        $this->assertSame(2, $registration->operators()->count());
    }

    public function test_supervisor_cannot_access_operator_setup(): void
    {
        $supervisor = User::factory()->create(['role' => UserRole::Supervisor]);

        $this->actingAs($supervisor)
            ->get(route('operators.index'))
            ->assertForbidden();
    }

    public function test_operator_preview_returns_generated_values(): void
    {
        $admin = User::factory()->create(['role' => UserRole::Admin]);

        $this->actingAs($admin)
            ->getJson(route('operators.preview', [
                'first_name' => 'Abebe',
                'phone_number' => '0911223344',
            ]))
            ->assertOk()
            ->assertJson([
                'operator_code' => 'ABEBE44',
                'username' => 'ABEBEAR',
            ]);
    }

    public function test_operator_setup_page_shows_id_reference_documents(): void
    {
        $admin = User::factory()->create(['role' => UserRole::Admin]);
        $registration = $this->createSubmittedRegistration();

        $registration->documents()->create([
            'document_key' => 'id_front',
            'file_name' => 'id-front.jpg',
            'file_path' => 'sales-registrations/1/id-front.jpg',
            'mime_type' => 'image/jpeg',
            'file_size' => 1000,
        ]);

        $registration->documents()->create([
            'document_key' => 'id_back',
            'file_name' => 'id-back.jpg',
            'file_path' => 'sales-registrations/1/id-back.jpg',
            'mime_type' => 'image/jpeg',
            'file_size' => 1000,
        ]);

        $this->actingAs($admin)
            ->get(route('operators.show', $registration))
            ->assertOk()
            ->assertSee('ID reference')
            ->assertSee('ID — Front')
            ->assertSee('ID — Back')
            ->assertSee('Use phone: '.$registration->phone_number);
    }
}
