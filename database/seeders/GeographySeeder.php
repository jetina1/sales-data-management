<?php

namespace Database\Seeders;

use App\Models\District;
use App\Models\Kebele;
use App\Models\Region;
use App\Models\Zone;
use Illuminate\Database\Seeder;

class GeographySeeder extends Seeder
{
    public function run(): void
    {
        $regions = [
            'Oromia' => ['East Shewa' => ['Adama', 'Bishoftu'], 'West Shewa' => ['Ambo', 'Weliso']],
            'Amhara' => ['North Gondar' => ['Gondar', 'Debark'], 'South Wollo' => ['Dessie', 'Kombolcha']],
            'SNNPR' => ['Hadiya' => ['Hosaena', 'Shone'], 'Gurage' => ['Wolkite', 'Butajira']],
            'Tigray' => ['Central' => ['Mekelle', 'Abi Adi']],
            'Sidama' => ['Sidama' => ['Hawassa', 'Yirgalem']],
        ];

        foreach ($regions as $regionName => $zones) {
            $region = Region::create([
                'name' => $regionName,
                'code' => strtoupper(substr($regionName, 0, 3)),
                'is_active' => true,
            ]);

            foreach ($zones as $zoneName => $districts) {
                $zone = Zone::create([
                    'region_id' => $region->id,
                    'name' => $zoneName,
                    'code' => strtoupper(substr($zoneName, 0, 3)),
                    'is_active' => true,
                ]);

                foreach ($districts as $districtName) {
                    $district = District::create([
                        'zone_id' => $zone->id,
                        'name' => $districtName.' Woreda',
                        'code' => strtoupper(substr($districtName, 0, 3)),
                        'is_active' => true,
                    ]);

                    for ($i = 1; $i <= 2; $i++) {
                        Kebele::create([
                            'district_id' => $district->id,
                            'name' => $districtName." Kebele {$i}",
                            'code' => "K{$i}",
                            'is_active' => true,
                        ]);
                    }
                }
            }
        }
    }
}
