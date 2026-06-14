<?php

namespace Tests\Feature;

use App\Enums\AgentRegistrationScope;
use App\Enums\DataEntryQueueStatus;
use App\Enums\RegistrationType;
use App\Enums\SalesBusinessType;
use App\Enums\SalesRegistrationStatus;
use App\Enums\UserRole;
use App\Models\DataEntryQueueItem;
use App\Models\SalesRegistration;
use App\Models\SalesRegistrationDocument;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AgentAndMerchantQueueTest extends TestCase
{
    use RefreshDatabase;

    /** @return array{0: DataEntryQueueItem, 1: SalesRegistration} */
    private function createAgentQueueItem(
        User $officer,
        AgentRegistrationScope $scope,
        string $referenceCode = 'DE-2026-00300',
    ): array {
        Storage::fake('public');

        $salesRep = User::factory()->create(['role' => UserRole::FieldCollector]);

        $registration = SalesRegistration::create([
            'reference_code' => 'AG-2026-00300',
            'type' => RegistrationType::Agent,
            'registration_scope' => $scope,
            'registration_date' => now()->toDateString(),
            'sales_rep_id' => $salesRep->id,
            'sales_name' => $salesRep->name,
            'sales_phone_number' => '0911111111',
            'organization_name' => 'Combo Org',
            'phone_number' => '0922222222',
            'parent_short_code' => '892989',
            'tin_number' => '0011223344',
            'trade_licence_number' => 'TL-9001',
            'owner_name' => 'Jane Owner',
            'region' => 'Addis Ababa',
            'district' => 'North Addis Ababa',
            'city' => 'Bole',
            'status' => SalesRegistrationStatus::InDataEntry,
        ]);

        foreach ([
            'id_front' => 'id-front.jpg',
            'trade_licence_page1' => 'trade-licence.jpg',
            'contract_page1' => 'contract-1.pdf',
            'contract_page2' => 'contract-2.pdf',
        ] as $key => $fileName) {
            $path = "sales-registrations/{$registration->id}/{$fileName}";
            Storage::disk('public')->put($path, 'test-content');

            SalesRegistrationDocument::create([
                'sales_registration_id' => $registration->id,
                'document_key' => $key,
                'file_name' => $fileName,
                'file_path' => $path,
                'mime_type' => str_ends_with($fileName, '.pdf') ? 'application/pdf' : 'image/jpeg',
                'file_size' => 100,
            ]);
        }

        $item = DataEntryQueueItem::create([
            'reference_code' => $referenceCode,
            'title' => $registration->displayTitle(),
            'file_name' => 'id-front.jpg',
            'file_path' => "sales-registrations/{$registration->id}/id-front.jpg",
            'mime_type' => 'image/jpeg',
            'file_size' => 100,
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

    public function test_agent_and_merchant_scope_creates_merchant_queue_after_agent_submit(): void
    {
        $officer = User::factory()->create(['role' => UserRole::DataEntryOfficer]);
        [$item, $agent] = $this->createAgentQueueItem($officer, AgentRegistrationScope::AgentAndMerchant);

        $this->actingAs($officer)
            ->post(route('entry-queue.status', $item), [
                'status' => 'submitted',
                'external_reference' => '405901',
            ])
            ->assertRedirect()
            ->assertSessionHas('info');

        $agent->refresh();
        $this->assertSame('405901', $agent->parent_short_code);
        $this->assertSame(SalesRegistrationStatus::Completed, $agent->status);

        $merchant = SalesRegistration::query()
            ->where('source_agent_registration_id', $agent->id)
            ->first();

        $this->assertNotNull($merchant);
        $this->assertSame(RegistrationType::Merchant, $merchant->type);
        $this->assertSame('405901', $merchant->agent_code);
        $this->assertSame('Jane Owner', $merchant->agent_name);
        $this->assertSame('Combo Org', $merchant->organization_name);
        $this->assertSame('Bole', $merchant->kebele);
        $this->assertSame(SalesBusinessType::SoleProprietorship, $merchant->business_type);
        $this->assertSame(SalesRegistrationStatus::InDataEntry, $merchant->status);

        $merchantDocs = $merchant->documents()->pluck('document_key')->sort()->values()->all();
        $this->assertSame([
            'contract_page1',
            'contract_page5',
            'owner_id_image',
            'trade_licence',
        ], $merchantDocs);

        $merchantQueue = $merchant->queueItem;
        $this->assertNotNull($merchantQueue);
        $this->assertSame(DataEntryQueueStatus::Doing, $merchantQueue->status);
        $this->assertSame($officer->id, $merchantQueue->assigned_to);
    }

    public function test_agent_only_scope_does_not_create_merchant_queue(): void
    {
        $officer = User::factory()->create(['role' => UserRole::DataEntryOfficer]);
        [$item, $agent] = $this->createAgentQueueItem(
            $officer,
            AgentRegistrationScope::AgentOnly,
            'DE-2026-00301',
        );

        $this->actingAs($officer)
            ->post(route('entry-queue.status', $item), [
                'status' => 'submitted',
                'external_reference' => '405902',
            ])
            ->assertRedirect()
            ->assertSessionMissing('info');

        $this->assertNull(
            SalesRegistration::query()->where('source_agent_registration_id', $agent->id)->first()
        );
    }
}
