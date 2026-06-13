<?php

namespace App\Http\Controllers;

use App\Repositories\Eloquent\GeographyRepository;
use Illuminate\Http\JsonResponse;

class GeographyController extends Controller
{
    public function __construct(protected GeographyRepository $repository) {}

    public function zones(int $regionId): JsonResponse
    {
        return response()->json($this->repository->zonesByRegion($regionId));
    }

    public function districts(int $zoneId): JsonResponse
    {
        return response()->json($this->repository->districtsByZone($zoneId));
    }

    public function kebeles(int $districtId): JsonResponse
    {
        return response()->json($this->repository->kebelesByDistrict($districtId));
    }
}
