<?php

namespace Tests\Feature;

use App\Enums\RegistrationType;
use App\Enums\SalesRegistrationStatus;
use App\Models\SalesRegistration;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SalesRegistrationDraftTest extends TestCase
{
    use RefreshDatabase;

    public function test_sales_rep_only_sees_their_own_drafts(): void
    {
        $owner = User::factory()->create();
        $other = User::factory()->create();

        $ownDraft = SalesRegistration::create([
            'reference_code' => 'AG-2026-00001',
            'type' => RegistrationType::Agent,
            'registration_date' => now()->toDateString(),
            'sales_rep_id' => $owner->id,
            'sales_name' => $owner->name,
            'sales_phone_number' => '0911111111',
            'organization_name' => 'My Draft Org',
            'phone_number' => '0922222222',
            'status' => SalesRegistrationStatus::Draft,
        ]);

        SalesRegistration::create([
            'reference_code' => 'AG-2026-00002',
            'type' => RegistrationType::Agent,
            'registration_date' => now()->toDateString(),
            'sales_rep_id' => $other->id,
            'sales_name' => $other->name,
            'sales_phone_number' => '0933333333',
            'organization_name' => 'Other Draft Org',
            'phone_number' => '0944444444',
            'status' => SalesRegistrationStatus::Draft,
        ]);

        $this->actingAs($owner)
            ->get(route('sales.registrations.drafts'))
            ->assertOk()
            ->assertSee($ownDraft->organization_name)
            ->assertDontSee('Other Draft Org');
    }

    public function test_sales_rep_cannot_open_another_users_draft(): void
    {
        $owner = User::factory()->create();
        $other = User::factory()->create();

        $draft = SalesRegistration::create([
            'reference_code' => 'MR-2026-00001',
            'type' => RegistrationType::Merchant,
            'registration_date' => now()->toDateString(),
            'sales_rep_id' => $owner->id,
            'sales_name' => $owner->name,
            'sales_phone_number' => '0911111111',
            'organization_name' => 'Private Draft',
            'phone_number' => '0922222222',
            'status' => SalesRegistrationStatus::Draft,
        ]);

        $this->actingAs($other)
            ->get(route('sales.register', ['draft' => $draft->id]))
            ->assertNotFound();
    }
}
