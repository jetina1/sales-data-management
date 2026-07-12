<?php

namespace Tests\Feature;

use App\Enums\RegistrationType;
use App\Enums\SalesRegistrationStatus;
use App\Enums\Sex;
use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class SalesManagerTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Notification::fake();
    }

    protected function createSalesManagerWithArea(): User
    {
        $this->seed(\Database\Seeders\GeographySeeder::class);

        $region = \App\Models\Region::firstOrFail();
        $zone = \App\Models\Zone::where('region_id', $region->id)->firstOrFail();
        $district = \App\Models\District::where('zone_id', $zone->id)->firstOrFail();

        return User::factory()->salesManager()->create([
            'username' => 'SALESMGR',
            'region_id' => $region->id,
            'zone_id' => $zone->id,
            'district_id' => $district->id,
        ]);
    }

    public function test_sales_manager_can_create_and_manage_sales_users(): void
    {
        Storage::fake('public');

        $manager = $this->createSalesManagerWithArea();

        $this->assertTrue($manager->can('create', User::class));
        $this->assertTrue($manager->can('viewAny', User::class));

        $response = $this->actingAs($manager)->post(route('employees.sales.store'), [
            'first_name' => 'Marta',
            'last_name' => 'Haile',
            'phone' => '+251922334455',
            'role' => UserRole::FieldCollector->value,
            'contract' => UploadedFile::fake()->create('contract.pdf', 100, 'application/pdf'),
        ]);

        $salesUser = User::query()->where('first_name', 'Marta')->firstOrFail();

        $response->assertRedirect(route('employees.show', $salesUser));
        $this->assertSame(UserRole::FieldCollector, $salesUser->role);
        $this->assertSame($manager->region_id, $salesUser->region_id);
        $this->assertSame($manager->zone_id, $salesUser->zone_id);
        $this->assertSame($manager->district_id, $salesUser->district_id);

        $this->actingAs($manager)
            ->get(route('employees.show', $salesUser))
            ->assertOk();

        $this->actingAs($manager)->put(route('employees.update', $salesUser), [
            'name' => 'Marta Haile Updated',
            'username' => $salesUser->username,
            'email' => $salesUser->email,
            'phone' => $salesUser->phone,
            'role' => UserRole::FieldCollector->value,
            'employee_status' => 'active',
        ])->assertRedirect(route('employees.show', $salesUser));

        $this->assertSame('Marta Haile Updated', $salesUser->fresh()->name);
    }

    public function test_sales_manager_registration_form_hides_geography_fields(): void
    {
        $manager = $this->createSalesManagerWithArea();

        $this->actingAs($manager)
            ->get(route('employees.sales.create'))
            ->assertOk()
            ->assertDontSee('Assigned area')
            ->assertDontSee('name="region_id"', false);
    }

    public function test_sales_manager_cannot_create_non_sales_staff(): void
    {
        Storage::fake('public');

        $manager = $this->createSalesManagerWithArea();

        $this->actingAs($manager)->post(route('employees.sales.store'), [
            'first_name' => 'Bad',
            'last_name' => 'Request',
            'phone' => '+251900000001',
            'role' => UserRole::Admin->value,
            'contract' => UploadedFile::fake()->create('contract.pdf', 100, 'application/pdf'),
        ])->assertSessionHasErrors('role');
    }

    public function test_sales_manager_cannot_manage_other_roles(): void
    {
        $manager = $this->createSalesManagerWithArea();
        $officer = User::factory()->create([
            'username' => 'DATAENTRY9',
            'role' => UserRole::DataEntryOfficer,
        ]);

        $this->assertFalse($manager->can('view', $officer));
        $this->assertFalse($manager->can('update', $officer));
    }

    public function test_sales_manager_can_view_team_agent_registrations(): void
    {
        $manager = $this->createSalesManagerWithArea();

        $salesRep = User::factory()->create([
            'username' => 'SALES001',
            'region_id' => $manager->region_id,
            'zone_id' => $manager->zone_id,
            'district_id' => $manager->district_id,
        ]);

        $otherRep = User::factory()->create(['username' => 'OTHER001']);

        $teamAgent = \App\Models\SalesRegistration::create([
            'reference_code' => 'AG-2026-00001',
            'type' => \App\Enums\RegistrationType::Agent,
            'registration_date' => now()->toDateString(),
            'sales_rep_id' => $salesRep->id,
            'sales_name' => $salesRep->name,
            'sales_phone_number' => '0911111111',
            'organization_name' => 'Team Agent Shop',
            'phone_number' => '0922222222',
            'tin_number' => '0001234567',
            'status' => \App\Enums\SalesRegistrationStatus::InDataEntry,
        ]);

        \App\Models\SalesRegistration::create([
            'reference_code' => 'AG-2026-00002',
            'type' => \App\Enums\RegistrationType::Agent,
            'registration_date' => now()->toDateString(),
            'sales_rep_id' => $otherRep->id,
            'sales_name' => $otherRep->name,
            'sales_phone_number' => '0933333333',
            'organization_name' => 'Outside Team Agent',
            'phone_number' => '0944444444',
            'tin_number' => '0007654321',
            'status' => \App\Enums\SalesRegistrationStatus::InDataEntry,
        ]);

        $this->actingAs($manager)
            ->get(route('sales.registrations.index'))
            ->assertOk()
            ->assertSee('Registered Agent')
            ->assertSee('Team Agent Shop')
            ->assertSee($salesRep->name)
            ->assertDontSee('Outside Team Agent');

        $this->actingAs($manager)
            ->get(route('sales.registrations.show', $teamAgent))
            ->assertOk()
            ->assertSee('Created by')
            ->assertSee($salesRep->name);
    }

    public function test_sales_manager_can_filter_team_agent_registrations_by_owner_sex(): void
    {
        $manager = $this->createSalesManagerWithArea();

        $salesRep = User::factory()->create([
            'username' => 'SALES003',
            'region_id' => $manager->region_id,
            'zone_id' => $manager->zone_id,
            'district_id' => $manager->district_id,
        ]);

        $maleAgent = \App\Models\SalesRegistration::create([
            'reference_code' => 'AG-2026-00005',
            'type' => RegistrationType::Agent,
            'registration_date' => now()->toDateString(),
            'sales_rep_id' => $salesRep->id,
            'sales_name' => $salesRep->name,
            'sales_phone_number' => '0911111112',
            'organization_name' => 'Male Owner Agent',
            'phone_number' => '0922222223',
            'tin_number' => '0001112234',
            'sex' => Sex::Male,
            'status' => SalesRegistrationStatus::InDataEntry,
        ]);

        $femaleAgent = \App\Models\SalesRegistration::create([
            'reference_code' => 'AG-2026-00006',
            'type' => RegistrationType::Agent,
            'registration_date' => now()->toDateString(),
            'sales_rep_id' => $salesRep->id,
            'sales_name' => $salesRep->name,
            'sales_phone_number' => '0911111113',
            'organization_name' => 'Female Owner Agent',
            'phone_number' => '0922222224',
            'tin_number' => '0001112235',
            'sex' => Sex::Female,
            'status' => SalesRegistrationStatus::InDataEntry,
        ]);

        \App\Models\SalesRegistration::create([
            'reference_code' => 'AG-2026-00007',
            'type' => RegistrationType::Merchant,
            'registration_date' => now()->toDateString(),
            'sales_rep_id' => $salesRep->id,
            'sales_name' => $salesRep->name,
            'sales_phone_number' => '0911111114',
            'organization_name' => 'Merchant With Male Owner',
            'phone_number' => '0922222225',
            'tin_number' => '0001112236',
            'sex' => Sex::Male,
            'status' => SalesRegistrationStatus::InDataEntry,
        ]);

        $this->actingAs($manager)
            ->get(route('sales.registrations.index', ['sex' => Sex::Male->value]))
            ->assertOk()
            ->assertSee($maleAgent->reference_code)
            ->assertDontSee($femaleAgent->reference_code)
            ->assertDontSee('Merchant With Male Owner');
    }

    public function test_sales_manager_can_mark_team_agent_invalid_with_reason(): void
    {
        $manager = $this->createSalesManagerWithArea();

        $salesRep = User::factory()->create([
            'username' => 'SALES002',
            'region_id' => $manager->region_id,
            'zone_id' => $manager->zone_id,
            'district_id' => $manager->district_id,
        ]);

        $registration = \App\Models\SalesRegistration::create([
            'reference_code' => 'AG-2026-00003',
            'type' => \App\Enums\RegistrationType::Agent,
            'registration_date' => now()->toDateString(),
            'sales_rep_id' => $salesRep->id,
            'sales_name' => $salesRep->name,
            'sales_phone_number' => '0911111111',
            'organization_name' => 'Bad Data Agent',
            'phone_number' => '0922222222',
            'tin_number' => '0009876543',
            'status' => \App\Enums\SalesRegistrationStatus::InDataEntry,
        ]);

        $queueItem = \App\Models\DataEntryQueueItem::create([
            'reference_code' => 'DE-2026-00001',
            'title' => $registration->displayTitle(),
            'file_name' => 'doc.pdf',
            'file_path' => 'data-entry-queue/doc.pdf',
            'mime_type' => 'application/pdf',
            'file_size' => 1000,
            'status' => \App\Enums\DataEntryQueueStatus::Todo,
            'sales_registration_id' => $registration->id,
            'collector_id' => $salesRep->id,
            'created_by' => $salesRep->id,
        ]);

        $this->actingAs($manager)
            ->post(route('sales.registrations.mark-invalid', $registration), [
                'invalid_reason' => 'Blurry ID photo and wrong TIN number on the form.',
            ])
            ->assertRedirect(route('sales.registrations.index'))
            ->assertSessionHas('success');

        $registration->refresh();
        $queueItem->refresh();

        $this->assertSame(\App\Enums\SalesRegistrationStatus::ReturnedForCorrection, $registration->status);
        $this->assertSame('Blurry ID photo and wrong TIN number on the form.', $registration->return_reason);
        $this->assertNotNull($registration->returned_at);
        $this->assertSame(\App\Enums\DataEntryQueueStatus::Invalid, $queueItem->status);
        $this->assertSame($manager->id, $queueItem->invalidated_by);
        $this->assertNotNull($queueItem->sales_notified_at);

        \Illuminate\Support\Facades\Notification::assertSentTo(
            $salesRep,
            \App\Notifications\RegistrationReturnedForCorrection::class,
        );
    }

    public function test_sales_manager_cannot_mark_invalid_outside_their_team(): void
    {
        $manager = $this->createSalesManagerWithArea();
        $otherRep = User::factory()->create(['username' => 'OTHER002']);

        $registration = \App\Models\SalesRegistration::create([
            'reference_code' => 'AG-2026-00004',
            'type' => \App\Enums\RegistrationType::Agent,
            'registration_date' => now()->toDateString(),
            'sales_rep_id' => $otherRep->id,
            'sales_name' => $otherRep->name,
            'sales_phone_number' => '0911111111',
            'organization_name' => 'Outside Agent',
            'phone_number' => '0922222222',
            'tin_number' => '0001112233',
            'status' => \App\Enums\SalesRegistrationStatus::InDataEntry,
        ]);

        $this->actingAs($manager)
            ->post(route('sales.registrations.mark-invalid', $registration), [
                'invalid_reason' => 'This should not be allowed for outside team.',
            ])
            ->assertForbidden();
    }
}
