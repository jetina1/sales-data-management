<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\DashboardService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function __construct(protected DashboardService $dashboardService) {}

    public function index(Request $request): JsonResponse
    {
        $collectorId = $request->user()->isFieldCollector() ? $request->user()->id : null;
        $stats = $this->dashboardService->getStats($collectorId);

        return response()->json([
            'total_users' => $stats['total_users'],
            'total_employees' => $stats['total_employees'],
            'registered_agents' => $stats['registered_agents'],
            'total_records' => $stats['total_records'],
            'pending_approvals' => $stats['pending_approvals'],
            'approved_records' => $stats['approved_records'],
            'rejected_records' => $stats['rejected_records'],
            'pending_tasks' => $stats['pending_tasks'],
            'records_by_region' => $stats['records_by_region'],
            'records_by_district' => $stats['records_by_district'],
            'daily_submissions' => $stats['daily_submissions'],
            'monthly_stats' => $stats['monthly_stats'],
            'top_collectors' => $stats['top_collectors'],
        ]);
    }
}
