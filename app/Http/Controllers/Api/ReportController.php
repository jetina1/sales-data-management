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
