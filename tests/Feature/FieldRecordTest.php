<?php

namespace Tests\Feature;

use App\Enums\RecordStatus;
use App\Enums\UserRole;
use App\Models\District;
use App\Models\FieldRecord;
use App\Models\Region;
use App\Models\User;
use App\Models\Zone;
use App\Services\ReviewLockService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FieldRecordTest extends TestCase
{
    use RefreshDatabase;

    protected function createGeography(): array
    {
        $region = Region::factory()->create();
        $zone = Zone::create(['region_id' => $region->id, 'name' => 'Test Zone', 'code' => 'TZ']);
        $district = District::create(['zone_id' => $zone->id, 'name' => 'Test District', 'code' => 'TD']);

        return compact('region', 'zone', 'district');
    }

    protected function createRecord(array $overrides = []): FieldRecord
    {
        $geo = $this->createGeography();
        $collector = User::factory()->create(['role' => UserRole::FieldCollector]);

        return FieldRecord::factory()->create(array_merge([
            'collector_id' => $collector->id,
            'region_id' => $geo['region']->id,
            'zone_id' => $geo['zone']->id,
            'district_id' => $geo['district']->id,
            'status' => RecordStatus::UnderReview,
        ], $overrides));
    }

    public function test_collector_can_create_record(): void
    {
        $geo = $this->createGeography();
        $collector = User::factory()->create(['role' => UserRole::FieldCollector]);

        $response = $this->actingAs($collector)->post('/records', [
            'full_name' => 'Test Person',
            'phone_number' => '0911111111',
            'gender' => 'male',
            'address' => 'Addis Ababa',
            'category' => 'Health',
            'region_id' => $geo['region']->id,
            'zone_id' => $geo['zone']->id,
            'district_id' => $geo['district']->id,
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('field_records', [
            'full_name' => 'Test Person',
            'collector_id' => $collector->id,
            'status' => RecordStatus::Pending->value,
        ]);
    }

    public function test_data_entry_officer_can_approve_record(): void
    {
        $officer = User::factory()->create(['role' => UserRole::DataEntryOfficer]);
        $record = $this->createRecord();

        $this->actingAs($officer)->postJson("/api/records/{$record->id}/claim-review")->assertOk();

        $response = $this->actingAs($officer)->postJson("/api/records/{$record->id}/verify", [
            'action' => 'approve',
            'verification_comment' => 'Verified successfully',
        ]);

        $response->assertOk();
        $this->assertEquals(RecordStatus::Approved->value, $record->fresh()->status->value);
        $this->assertNull($record->fresh()->reviewer_id);
    }

    public function test_second_officer_cannot_claim_locked_record(): void
    {
        $first = User::factory()->create(['role' => UserRole::DataEntryOfficer, 'name' => 'Officer One']);
        $second = User::factory()->create(['role' => UserRole::DataEntryOfficer, 'name' => 'Officer Two']);
        $record = $this->createRecord();

        $this->actingAs($first)->postJson("/api/records/{$record->id}/claim-review")->assertOk();

        $response = $this->actingAs($second)->postJson("/api/records/{$record->id}/claim-review");

        $response->assertStatus(409);
    }

    public function test_cannot_verify_already_processed_record(): void
    {
        $officer = User::factory()->create(['role' => UserRole::DataEntryOfficer]);
        $record = $this->createRecord(['status' => RecordStatus::Approved]);

        $response = $this->actingAs($officer)->postJson("/api/records/{$record->id}/verify", [
            'action' => 'approve',
        ]);

        $response->assertStatus(422);
    }

    public function test_expired_review_lock_can_be_reclaimed(): void
    {
        $first = User::factory()->create(['role' => UserRole::DataEntryOfficer]);
        $second = User::factory()->create(['role' => UserRole::DataEntryOfficer]);
        $record = $this->createRecord([
            'reviewer_id' => $first->id,
            'review_claimed_at' => now()->subMinutes(ReviewLockService::LOCK_MINUTES + 1),
        ]);

        $this->actingAs($second)->postJson("/api/records/{$record->id}/claim-review")->assertOk();
        $this->assertEquals($second->id, $record->fresh()->reviewer_id);
    }
}
