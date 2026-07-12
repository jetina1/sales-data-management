<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\ReportService;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class ReportController extends Controller
{
    public function __construct(protected ReportService $reportService) {}

    public function export(Request $request, string $format): BinaryFileResponse
    {
        $this->authorize('export-reports');

        $filters = $request->only([
            'date_from', 'date_to', 'region_id', 'district_id', 'collector_id', 'status', 'sex',
        ]);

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

    public function preview(Request $request)
    {
        $this->authorize('export-reports');

        $filters = $request->only([
            'date_from', 'date_to', 'region_id', 'district_id', 'collector_id', 'status', 'sex', 'search', 'category',
        ]);

        // Scoped managers can only preview reports from their area
        if (auth()->user()->isAreaScopedManager()) {
            $filters['region_id'] = auth()->user()->region_id;
            $filters['zone_id'] = auth()->user()->zone_id;
            $filters['district_id'] = auth()->user()->district_id;
        }

        $dataset = $request->get('dataset');

        if ($dataset === 'sales_registrations') {
            $records = $this->reportService->salesRecords($filters);

            return response()->json(['records' => $records]);
        }

        $records = $this->reportService->records($filters);

        return response()->json(['records' => $records]);
    }
}
