<?php

namespace Database\Seeders;

use App\Models\Branch;
use App\Models\BusinessSector;
use App\Models\Region;
use Illuminate\Database\Seeder;

class MerchantLookupSeeder extends Seeder
{
    public function run(): void
    {
        $sectors = [
            ['name' => 'Retail Trade', 'code' => 'RETAIL'],
            ['name' => 'Wholesale Trade', 'code' => 'WHOLESALE'],
            ['name' => 'Food & Beverage', 'code' => 'F&B'],
            ['name' => 'Telecommunications', 'code' => 'TELECOM'],
            ['name' => 'Transport & Logistics', 'code' => 'TRANSPORT'],
            ['name' => 'Healthcare', 'code' => 'HEALTH'],
            ['name' => 'Education', 'code' => 'EDU'],
            ['name' => 'Agriculture', 'code' => 'AGRI'],
            ['name' => 'Manufacturing', 'code' => 'MFG'],
            ['name' => 'Services', 'code' => 'SERVICES'],
        ];

        foreach ($sectors as $sector) {
            BusinessSector::firstOrCreate(['code' => $sector['code']], $sector);
        }

        $region = Region::first();
        $branches = [
            ['name' => 'CBE Bole Branch', 'code' => 'BOLE-001'],
            ['name' => 'CBE Mexico Branch', 'code' => 'MEX-001'],
            ['name' => 'CBE Piazza Branch', 'code' => 'PIAZZA-001'],
            ['name' => 'CBE Merkato Branch', 'code' => 'MERK-001'],
            ['name' => 'CBE Hawassa Main', 'code' => 'HAW-001'],
            ['name' => 'CBE Bahir Dar Main', 'code' => 'BD-001'],
        ];

        foreach ($branches as $branch) {
            Branch::firstOrCreate(
                ['code' => $branch['code']],
                array_merge($branch, ['region_id' => $region?->id, 'is_active' => true])
            );
        }
    }
}
