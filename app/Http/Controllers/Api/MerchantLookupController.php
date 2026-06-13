<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Branch;
use App\Models\BusinessSector;
use Illuminate\Http\JsonResponse;

class MerchantLookupController extends Controller
{
    public function branches(): JsonResponse
    {
        return response()->json(
            Branch::where('is_active', true)->orderBy('name')->get(['id', 'name', 'code', 'region_id'])
        );
    }

    public function sectors(): JsonResponse
    {
        return response()->json(
            BusinessSector::where('is_active', true)->orderBy('name')->get(['id', 'name', 'code'])
        );
    }
}
