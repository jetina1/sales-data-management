<?php

namespace App\Services;

use App\Enums\AuditAction;
use App\Exports\FieldRecordsExport;
use App\Repositories\Eloquent\FieldRecordRepository;
use Barryvdh\DomPDF\Facade\Pdf;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class ReportService
{
    public function __construct(
        protected FieldRecordRepository $repository,
        protected AuditService $auditService,
    ) {}

    public function exportExcel(array $filters): BinaryFileResponse
    {
        $records = $this->repository->getForExport($filters);
        $this->auditService->log(AuditAction::Exported, description: 'Excel export: field records');

        return Excel::download(
            new FieldRecordsExport($records),
            'field-records-'.now()->format('Y-m-d').'.xlsx'
        );
    }

    public function exportCsv(array $filters): BinaryFileResponse
    {
        $records = $this->repository->getForExport($filters);
        $this->auditService->log(AuditAction::Exported, description: 'CSV export: field records');

        return Excel::download(
            new FieldRecordsExport($records),
            'field-records-'.now()->format('Y-m-d').'.csv',
            \Maatwebsite\Excel\Excel::CSV
        );
    }

    public function exportPdf(array $filters)
    {
        $records = $this->repository->getForExport($filters);
        $this->auditService->log(AuditAction::Exported, description: 'PDF export: field records');

        $pdf = Pdf::loadView('reports.records-pdf', [
            'records' => $records,
            'generatedAt' => now()->format('Y-m-d H:i'),
            'filters' => $filters,
        ]);

        return $pdf->download('field-records-'.now()->format('Y-m-d').'.pdf');
    }
}
