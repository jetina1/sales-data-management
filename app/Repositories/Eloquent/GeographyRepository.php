<?php

namespace App\Repositories\Eloquent;

use App\Models\District;
use App\Models\Kebele;
use App\Models\Region;
use App\Models\Zone;
use Illuminate\Support\Collection;

class GeographyRepository
{
    public function allRegions(): Collection
    {
        return Region::where('is_active', true)->orderBy('name')->get();
    }

    public function zonesByRegion(int $regionId): Collection
    {
        return Zone::where('region_id', $regionId)
            ->where('is_active', true)
            ->orderBy('name')
            ->get();
    }

    public function districtsByZone(int $zoneId): Collection
    {
        return District::where('zone_id', $zoneId)
            ->where('is_active', true)
            ->orderBy('name')
            ->get();
    }

    public function kebelesByDistrict(int $districtId): Collection
    {
        return Kebele::where('district_id', $districtId)
            ->where('is_active', true)
            ->orderBy('name')
            ->get();
    }
}
