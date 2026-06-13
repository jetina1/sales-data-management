<?php

namespace Database\Seeders;

use App\Enums\BusinessType;
use App\Enums\NationalIdType;
use App\Models\Branch;
use App\Models\BusinessSector;
use App\Models\Kebele;
use App\Models\User;
use App\Services\MerchantService;
use Illuminate\Database\Seeder;

class MerchantDemoSeeder extends Seeder
{
    public function run(): void
    {
        $collector = User::where('role', 'field_collector')->first();
        if (! $collector) {
            return;
        }

        $kebele = Kebele::with('district.zone.region')->first();
        if (! $kebele) {
            return;
        }

        $branch = Branch::first();
        $sector = BusinessSector::first();

        app(MerchantService::class)->create([
            'registered_trade_name' => 'Demo Merchants PLC',
            'business_type' => BusinessType::SoleProprietorship->value,
            'business_sector_id' => $sector?->id,
            'trade_license_number' => 'TL-2024-00123',
            'trade_license_expiry' => now()->addYear()->format('Y-m-d'),
            'tin_number' => '0001234567',
            'msisdn' => '0911234567',
            'alternative_phone' => '0111234567',
            'email' => 'demo@merchant.et',
            'address' => [
                'region_id' => $kebele->district->zone->region_id,
                'zone_id' => $kebele->district->zone_id,
                'district_id' => $kebele->district_id,
                'kebele_id' => $kebele->id,
                'house_number' => 'H-123',
                'landmark' => 'Near main road',
            ],
            'bank_account' => [
                'account_name' => 'Demo Merchants PLC',
                'account_number' => '1000123456789',
                'branch_id' => $branch->id,
            ],
            'operator' => [
                'full_name' => 'Abebe Kebede',
                'position' => 'Owner',
                'national_id_type' => NationalIdType::KebeleId->value,
                'id_number' => 'KEB-123456',
                'date_of_birth' => '1990-05-15',
                'mobile_number' => '0911234567',
            ],
        ], $collector->id);
    }
}
