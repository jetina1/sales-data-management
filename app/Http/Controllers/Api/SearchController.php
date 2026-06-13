<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\FieldRecord;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class SearchController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $query = $request->get('q', '');

        if (strlen($query) < 2) {
            return response()->json(['records' => [], 'employees' => []]);
        }

        $records = FieldRecord::with(['region', 'district', 'collector'])
            ->where(function ($q) use ($query) {
                $q->where('full_name', 'like', "%{$query}%")
                    ->orWhere('phone_number', 'like', "%{$query}%")
                    ->orWhere('address', 'like', "%{$query}%");
            })
            ->when($request->user()->isFieldCollector(), fn ($q) => $q->where('collector_id', $request->user()->id))
            ->limit(20)
            ->get();

        $employees = collect();
        if ($request->user()->isAdmin() || $request->user()->isSupervisor()) {
            $employees = User::where('name', 'like', "%{$query}%")
                ->orWhere('email', 'like', "%{$query}%")
                ->limit(10)
                ->get(['id', 'name', 'email', 'role']);
        }

        return response()->json([
            'records' => $records,
            'employees' => $employees,
        ]);
    }
}
