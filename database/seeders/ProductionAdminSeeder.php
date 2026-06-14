<?php

namespace Database\Seeders;

use App\Enums\EmployeeStatus;
use App\Enums\UserRole;
use App\Models\District;
use App\Models\Region;
use App\Models\User;
use App\Models\Zone;
use Illuminate\Database\Seeder;

class ProductionAdminSeeder extends Seeder
{
    public function run(): void
    {
        $region = Region::first();
        $zone = $region ? Zone::where('region_id', $region->id)->first() : null;
        $district = $zone ? District::where('zone_id', $zone->id)->first() : null;

        User::updateOrCreate(
            ['username' => User::normalizeUsername('EYERUSALEMTA')],
            [
                'name' => 'Eyerusalemta',
                'email' => 'eyerusalemta@arcaneplcs.com',
                'phone' => '+251920128232',
                'password' => env('PRODUCTION_ADMIN_PASSWORD', 'Ee192168.'),
                'role' => UserRole::Admin,
                'employee_status' => EmployeeStatus::Active,
                'region_id' => $region?->id,
                'zone_id' => $zone?->id,
                'district_id' => $district?->id,
            ],
        );
    }
}
