<?php

namespace Tests\Feature;

use App\Enums\DataEntryQueueStatus;
use App\Enums\RegistrationType;
use App\Enums\SalesRegistrationStatus;
use App\Enums\UserRole;
use App\Models\DataEntryQueueItem;
use App\Models\SalesRegistration;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Notifications\DatabaseNotification;
use Tests\TestCase;

class AgentShortCodeUniqueTest extends TestCase
{
    use RefreshDatabase;

    /** @return array{0: DataEntryQueueItem, 1: SalesRegistration} */
    private function createDoingQueueItem(User $officer, string $referenceCode = 'DE-2026-00200'): array
    {
        $salesRep = User::factory()->create(['role' => UserRole::FieldCollector]);

        $registration = SalesRegistration::create([
            'reference_code' => 'AG-2026-00200',
            'type' => RegistrationType::Agent,
            'registration_date' => now()->toDateString(),
            'sales_rep_id' => $salesRep->id,
            'sales_name' => $salesRep->name,
            'sales_phone_number' => '0911111111',
            'organization_name' => 'Pending Agent Org',
            'phone_number' => '0922222222',
            'parent_short_code' => '892989',
            'status' => SalesRegistrationStatus::Submitted,
        ]);

        $item = DataEntryQueueItem::create([
            'reference_code' => $referenceCode,
            'title' => $registration->displayTitle(),
            'file_name' => 'doc.pdf',
            'file_path' => 'data-entry-queue/doc.pdf',
            'mime_type' => 'application/pdf',
            'file_size' => 1000,
            'status' => DataEntryQueueStatus::Doing,
            'sales_registration_id' => $registration->id,
            'collector_id' => $salesRep->id,
            'assigned_to' => $officer->id,
            'assigned_by' => $officer->id,
            'created_by' => $salesRep->id,
            'started_at' => now(),
        ]);

        return [$item, $registration];
    }

    public function test_agent_short_code_must_be_unique_when_marking_submitted(): void
    {
        $officer = User::factory()->create(['role' => UserRole::DataEntryOfficer]);

        SalesRegistration::create([
            'reference_code' => 'AG-2026-00199',
            'type' => RegistrationType::Agent,
            'registration_date' => now()->toDateString(),
            'sales_rep_id' => User::factory()->create(['role' => UserRole::FieldCollector])->id,
            'sales_name' => 'Existing Rep',
            'sales_phone_number' => '0911111111',
            'organization_name' => 'Existing Agent Org',
            'phone_number' => '0922222222',
            'cbe_short_code' => '405900',
            'status' => SalesRegistrationStatus::Completed,
        ]);

        [$item] = $this->createDoingQueueItem($officer, 'DE-2026-00201');

        $this->actingAs($officer)
            ->post(route('entry-queue.status', $item), [
                'status' => 'submitted',
                'external_reference' => '405900',
            ])
            ->assertSessionHasErrors([
                'external_reference' => 'This operator ID is already used.',
            ]);
    }

    public function test_agent_short_code_must_be_within_quota_range(): void
    {
        $officer = User::factory()->create(['role' => UserRole::DataEntryOfficer]);
        [$item] = $this->createDoingQueueItem($officer, 'DE-2026-00203');

        $this->actingAs($officer)
            ->post(route('entry-queue.status', $item), [
                'status' => 'submitted',
                'external_reference' => '892989',
            ])
            ->assertSessionHasErrors([
                'external_reference' => 'Operator ID must be between 405900 and 405924.',
            ]);
    }

    public function test_submitting_unique_agent_short_code_succeeds(): void
    {
        $officer = User::factory()->create(['role' => UserRole::DataEntryOfficer]);
        [$item, $registration] = $this->createDoingQueueItem($officer, 'DE-2026-00202');

        $this->actingAs($officer)
            ->post(route('entry-queue.status', $item), [
                'status' => 'submitted',
                'external_reference' => '405901',
            ])
            ->assertRedirect()
            ->assertSessionHasNoErrors();

        $registration->refresh();
        $this->assertSame('405901', $registration->cbe_short_code);
        $this->assertSame('405901', $item->fresh()->external_reference);
        $this->assertSame(SalesRegistrationStatus::Completed, $registration->status);
    }

    public function test_admin_is_notified_when_quota_drops_below_threshold(): void
    {
        $admin = User::factory()->create(['role' => UserRole::Admin]);
        $officer = User::factory()->create(['role' => UserRole::DataEntryOfficer]);
        $salesRep = User::factory()->create(['role' => UserRole::FieldCollector]);

        for ($code = 405900; $code <= 405914; $code++) {
            SalesRegistration::create([
                'reference_code' => "AG-2026-{$code}",
                'type' => RegistrationType::Agent,
                'registration_date' => now()->toDateString(),
                'sales_rep_id' => $salesRep->id,
                'sales_name' => $salesRep->name,
                'sales_phone_number' => '0911111111',
                'organization_name' => "Org {$code}",
                'phone_number' => '0922222222',
                'cbe_short_code' => (string) $code,
                'status' => SalesRegistrationStatus::Completed,
            ]);
        }

        [$item] = $this->createDoingQueueItem($officer, 'DE-2026-00999');

        $this->actingAs($officer)
            ->post(route('entry-queue.status', $item), [
                'status' => 'submitted',
                'external_reference' => '405915',
            ])
            ->assertRedirect()
            ->assertSessionHasNoErrors();

        $notification = DatabaseNotification::query()
            ->where('notifiable_id', $admin->id)
            ->where('notifiable_type', User::class)
            ->latest()
            ->first();

        $this->assertNotNull($notification);
        $this->assertSame('short_code_quota_low', $notification->data['type']);
        $this->assertSame(9, $notification->data['available']);
    }

    public function test_submitting_when_quota_is_low_shows_session_warning(): void
    {
        $officer = User::factory()->create(['role' => UserRole::DataEntryOfficer]);
        $salesRep = User::factory()->create(['role' => UserRole::FieldCollector]);

        for ($code = 405900; $code <= 405914; $code++) {
            SalesRegistration::create([
                'reference_code' => "AG-2026-W-{$code}",
                'type' => RegistrationType::Agent,
                'registration_date' => now()->toDateString(),
                'sales_rep_id' => $salesRep->id,
                'sales_name' => $salesRep->name,
                'sales_phone_number' => '0911111111',
                'organization_name' => "Org {$code}",
                'phone_number' => '0922222222',
                'cbe_short_code' => (string) $code,
                'status' => SalesRegistrationStatus::Completed,
            ]);
        }

        [$item] = $this->createDoingQueueItem($officer, 'DE-2026-01000');

        $this->actingAs($officer)
            ->post(route('entry-queue.status', $item), [
                'status' => 'submitted',
                'external_reference' => '405915',
            ])
            ->assertRedirect()
            ->assertSessionHas('warning');
    }
}
