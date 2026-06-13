<?php

namespace App\Http\Controllers;

use App\Repositories\Eloquent\GeographyRepository;
use App\Services\ReportService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ReportController extends Controller
{
    public function __construct(
        protected ReportService $reportService,
        protected GeographyRepository $geography,
    ) {}

    public function index(): View
    {
        $this->authorize('export-reports');

        return view('reports.index', [
            'regions' => $this->geography->allRegions(),
        ]);
    }

    public function export(Request $request, string $format)
    {
        $this->authorize('export-reports');
        $filters = $request->only([
            'date_from', 'date_to', 'region_id', 'district_id', 'collector_id', 'status',
        ]);

        return match ($format) {
            'excel' => $this->reportService->exportExcel($filters),
            'csv' => $this->reportService->exportCsv($filters),
            'pdf' => $this->reportService->exportPdf($filters),
            default => abort(404),
        };
    }
}
