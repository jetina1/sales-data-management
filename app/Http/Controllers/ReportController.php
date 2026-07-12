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

        $regions = $this->geography->allRegions();
        
        // Scoped managers can only see reports from their area
        if (auth()->user()->isAreaScopedManager()) {
            $regions = $regions->where('id', auth()->user()->region_id);
        }

        return view('reports.index', [
            'regions' => $regions,
        ]);
    }

    public function export(Request $request, string $format)
    {
        $this->authorize('export-reports');
        $filters = $request->only([
            'date_from', 'date_to', 'region_id', 'district_id', 'collector_id', 'status',
        ]);

        // Scoped managers can only export reports from their area
        if (auth()->user()->isAreaScopedManager()) {
            $filters['region_id'] = auth()->user()->region_id;
            $filters['zone_id'] = auth()->user()->zone_id;
            $filters['district_id'] = auth()->user()->district_id;
        }

        $dataset = $request->get('dataset');

        if ($dataset === 'sales_registrations') {
            return match ($format) {
                'excel' => $this->reportService->exportSalesExcel($filters),
                'csv' => $this->reportService->exportSalesCsv($filters),
                'pdf' => $this->reportService->exportSalesPdf($filters),
                default => abort(404),
            };
        }

        return match ($format) {
            'excel' => $this->reportService->exportExcel($filters),
            'csv' => $this->reportService->exportCsv($filters),
            'pdf' => $this->reportService->exportPdf($filters),
            default => abort(404),
        };
    }
}
