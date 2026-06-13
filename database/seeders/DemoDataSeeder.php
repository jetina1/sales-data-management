<?php

namespace Database\Seeders;

use App\Enums\RecordStatus;
use App\Enums\UserRole;
use App\Models\District;
use App\Models\FieldRecord;
use App\Models\Kebele;
use App\Models\Region;
use App\Models\Task;
use App\Models\User;
use App\Models\Zone;
use Illuminate\Database\Seeder;

class DemoDataSeeder extends Seeder
{
    public function run(): void
    {
        $collector = User::where('role', UserRole::FieldCollector)->first();
        $admin = User::where('role', UserRole::Admin)->first();
        $region = Region::first();
        $zone = Zone::where('region_id', $region->id)->first();
        $district = District::where('zone_id', $zone->id)->first();
        $kebele = Kebele::where('district_id', $district->id)->first();

        $statuses = [
            RecordStatus::Pending,
            RecordStatus::UnderReview,
            RecordStatus::Approved,
            RecordStatus::Rejected,
        ];

        for ($i = 0; $i < 50; $i++) {
            FieldRecord::factory()->create([
                'collector_id' => $collector->id,
                'region_id' => $region->id,
                'zone_id' => $zone->id,
                'district_id' => $district->id,
                'kebele_id' => $kebele->id,
                'status' => $statuses[$i % 4],
                'verified_by' => in_array($statuses[$i % 4], [RecordStatus::Approved, RecordStatus::Rejected])
                    ? User::where('role', UserRole::DataEntryOfficer)->value('id')
                    : null,
                'verified_at' => in_array($statuses[$i % 4], [RecordStatus::Approved, RecordStatus::Rejected])
                    ? now()->subDays(rand(1, 10))
                    : null,
            ]);
        }

        Task::create([
            'title' => 'Collect household data in Adama Woreda',
            'description' => 'Complete field surveys for all assigned kebeles.',
            'due_date' => now()->addDays(14),
            'priority' => 'high',
            'assigned_by' => $admin->id,
            'assigned_to' => $collector->id,
        ]);
    }
}
