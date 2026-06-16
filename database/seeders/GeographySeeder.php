<?php

namespace Database\Seeders;

use App\Models\District;
use App\Models\Kebele;
use App\Models\Region;
use App\Models\User;
use App\Models\Zone;
use App\Support\GeographyData;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class GeographySeeder extends Seeder
{
    public function run(): void
    {
        foreach (GeographyData::regions() as $regionName => $zones) {
            $replaceExisting = Region::where('name', $regionName)->exists();
            $this->seedRegion($regionName, $zones, replaceExisting: $replaceExisting);
        }
    }

    /** @param  array<string, list<string>>  $zones */
    public function seedRegion(string $regionName, array $zones, bool $replaceExisting = false): Region
    {
        if ($replaceExisting) {
            $this->replaceRegionGeography($regionName, $zones);

            return Region::where('name', $regionName)->firstOrFail();
        }

        $region = Region::create([
            'name' => $regionName,
            'code' => GeographyData::regionCode($regionName),
            'is_active' => true,
        ]);

        $this->createZonesAndDistricts($region, $zones);

        return $region;
    }

    /** @param  array<string, list<string>>  $zones */
    protected function replaceRegionGeography(string $regionName, array $zones): void
    {
        DB::transaction(function () use ($regionName, $zones) {
            $region = Region::firstOrCreate(
                ['name' => $regionName],
                [
                    'code' => GeographyData::regionCode($regionName),
                    'is_active' => true,
                ],
            );

            if ($region->zones()->exists()) {
                $remappedUsers = $this->remapUsersBeforeReplace($region, $zones);

                $region->zones()->each(function (Zone $zone) {
                    $zone->districts()->each(function (District $district) {
                        $district->kebeles()->delete();
                    });
                    $zone->districts()->delete();
                });
                $region->zones()->delete();

                $this->applyUserRemaps($remappedUsers, $region);
            }

            $this->createZonesAndDistricts($region, $zones);
        });
    }

    /** @param  array<string, list<string>>  $zones */
    protected function createZonesAndDistricts(Region $region, array $zones): void
    {
        $zoneSequence = 1;

        foreach ($zones as $zoneName => $districts) {
            $zone = Zone::create([
                'region_id' => $region->id,
                'name' => $zoneName,
                'code' => GeographyData::scopedCode('Z', $zoneSequence++),
                'is_active' => true,
            ]);

            $districtSequence = 1;

            foreach ($districts as $districtName) {
                $district = District::create([
                    'zone_id' => $zone->id,
                    'name' => $districtName,
                    'code' => GeographyData::scopedCode('D', $districtSequence++),
                    'is_active' => true,
                ]);

                for ($i = 1; $i <= 2; $i++) {
                    Kebele::create([
                        'district_id' => $district->id,
                        'name' => "{$districtName} Kebele {$i}",
                        'code' => "K{$i}",
                        'is_active' => true,
                    ]);
                }
            }
        }
    }

    /**
     * @param  array<string, list<string>>  $zones
     * @return list<array{user_id: int, zone_name: string|null, district_name: string|null}>
     */
    protected function remapUsersBeforeReplace(Region $region, array $zones): array
    {
        $remaps = [];

        User::query()
            ->where('region_id', $region->id)
            ->with(['zone', 'district'])
            ->each(function (User $user) use (&$remaps) {
                $remaps[] = [
                    'user_id' => $user->id,
                    'zone_name' => $user->zone?->name,
                    'district_name' => $this->normalizeDistrictName($user->district?->name),
                ];
            });

        return $remaps;
    }

    /** @param  list<array{user_id: int, zone_name: string|null, district_name: string|null}>  $remaps */
    protected function applyUserRemaps(array $remaps, Region $region): void
    {
        $region->load('zones.districts');

        foreach ($remaps as $remap) {
            $zone = $region->zones->firstWhere('name', $remap['zone_name']);

            if (! $zone && $remap['district_name']) {
                $zone = $region->zones->first(
                    fn (Zone $candidate) => $candidate->districts->contains(
                        fn (District $district) => $this->normalizeDistrictName($district->name) === $remap['district_name']
                    )
                );
            }

            $district = $zone?->districts->first(
                fn (District $candidate) => $this->normalizeDistrictName($candidate->name) === $remap['district_name']
            );

            User::whereKey($remap['user_id'])->update([
                'region_id' => $region->id,
                'zone_id' => $zone?->id,
                'district_id' => $district?->id,
            ]);
        }
    }

    protected function normalizeDistrictName(?string $name): ?string
    {
        if ($name === null) {
            return null;
        }

        return trim(preg_replace('/\s+Woreda$/i', '', $name) ?? $name);
    }
}
