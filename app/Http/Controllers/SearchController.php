<?php

namespace App\Http\Controllers;

use App\Models\FieldRecord;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SearchController extends Controller
{
    public function index(Request $request): View
    {
        $query = $request->get('q', '');
        $results = collect();

        if (strlen($query) >= 2) {
            $records = FieldRecord::with(['region', 'district', 'collector'])
                ->where(function ($q) use ($query) {
                    $q->where('full_name', 'like', "%{$query}%")
                        ->orWhere('phone_number', 'like', "%{$query}%")
                        ->orWhere('address', 'like', "%{$query}%");
                })
                ->limit(20)
                ->get()
                ->map(fn ($r) => ['type' => 'record', 'item' => $r]);

            $employees = collect();
            if (auth()->user()->isAdmin() || auth()->user()->isSupervisor()) {
                $employees = User::where('name', 'like', "%{$query}%")
                    ->orWhere('email', 'like', "%{$query}%")
                    ->limit(10)
                    ->get()
                    ->map(fn ($u) => ['type' => 'employee', 'item' => $u]);
            }

            $results = $records->merge($employees);
        }

        return view('search.index', compact('query', 'results'));
    }
}
