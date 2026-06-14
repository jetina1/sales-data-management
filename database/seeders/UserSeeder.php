<?php

namespace Database\Seeders;

use App\Enums\EmployeeStatus;
use App\Enums\UserRole;
use App\Models\District;
use App\Models\Region;
use App\Models\User;
use App\Models\Zone;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $region = Region::first();
        $zone = Zone::where('region_id', $region->id)->first();
        $district = District::where('zone_id', $zone->id)->first();

        $defaults = [
            'employee_status' => EmployeeStatus::Active,
            'region_id' => $region->id,
            'zone_id' => $zone->id,
            'district_id' => $district->id,
        ];

        $admins = [
            [
                'name' => 'Eyerusalemta',
                'username' => 'EYERUSALEMTA',
                'email' => 'eyerusalemta@arcane.local',
                'phone' => '+251920128232',
                'password' => 'Ee192168.',
                'role' => UserRole::Admin,
            ],
            [
                'name' => 'Ananiyasw',
                'username' => 'ANANIYASW',
                'email' => 'ananiyasw@arcane.local',
                'phone' => '+251927358579',
                'password' => 'Arcane@3527',
                'role' => UserRole::Admin,
            ],
            [
                'name' => 'Frehiwotke',
                'username' => 'FREHIWOTKE',
                'email' => 'frehiwotke@arcane.local',
                'phone' => '+251946419430',
                'password' => 'Arcane@3127',
                'role' => UserRole::Admin,
            ],
        ];

        foreach ($admins as $data) {
            User::updateOrCreate(
                ['username' => User::normalizeUsername($data['username'])],
                array_merge($defaults, $data),
            );
        }

        $demoUsers = [
            ['name' => 'Regional Supervisor', 'username' => 'SUPERVISOR', 'email' => 'supervisor@fdcms.local', 'role' => UserRole::Supervisor],
            ['name' => 'Area Sales Manager', 'username' => 'SALESMGR', 'email' => 'salesmgr@fdcms.local', 'role' => UserRole::SalesManager],
            ['name' => 'Field Collector One', 'username' => 'COLLECTOR1', 'email' => 'collector1@fdcms.local', 'role' => UserRole::FieldCollector],
            ['name' => 'Field Collector Two', 'username' => 'COLLECTOR2', 'email' => 'collector2@fdcms.local', 'role' => UserRole::FieldCollector],
            ['name' => 'Data Entry Officer One', 'username' => 'DATAENTRY1', 'email' => 'dataentry1@fdcms.local', 'role' => UserRole::DataEntryOfficer],
            ['name' => 'Data Entry Officer Two', 'username' => 'DATAENTRY2', 'email' => 'dataentry2@fdcms.local', 'role' => UserRole::DataEntryOfficer],
        ];

        foreach ($demoUsers as $data) {
            User::updateOrCreate(
                ['email' => $data['email']],
                array_merge($defaults, $data, [
                    'phone' => '251911000000',
                    'password' => 'password',
                ]),
            );
        }
    }
}
