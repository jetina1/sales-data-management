<?php

namespace App\Http\Controllers;

use App\Services\DashboardService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __construct(protected DashboardService $dashboardService) {}

    public function index(): View|RedirectResponse
    {
        if (auth()->user()->isDataEntryOfficer()) {
            return redirect()->route('entry-queue.index');
        }

        if (auth()->user()->isFieldCollector()) {
            return redirect()->route('sales.register');
        }

        $collectorId = auth()->user()->isFieldCollector() ? auth()->id() : null;
        $stats = $this->dashboardService->getStats($collectorId);

        return view('dashboard.index', compact('stats'));
    }
}
