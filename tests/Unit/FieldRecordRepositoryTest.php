<?php

namespace Tests\Unit;

use App\Models\FieldRecord;
use App\Repositories\Eloquent\FieldRecordRepository;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FieldRecordRepositoryTest extends TestCase
{
    use RefreshDatabase;

    public function test_duplicate_detection(): void
    {
        $this->seed(\Database\Seeders\GeographySeeder::class);
        $user = \App\Models\User::factory()->create();
        $region = \App\Models\Region::first();

        FieldRecord::factory()->create([
            'full_name' => 'Abebe Kebede',
            'phone_number' => '0911223344',
            'collector_id' => $user->id,
            'region_id' => $region->id,
            'zone_id' => $region->zones()->first()->id,
            'district_id' => $region->zones()->first()->districts()->first()->id,
        ]);

        $repo = new FieldRecordRepository;

        $this->assertTrue($repo->isDuplicate('0911223344', 'Abebe Kebede'));
        $this->assertFalse($repo->isDuplicate('0911223344', 'Different Name'));
    }
}
