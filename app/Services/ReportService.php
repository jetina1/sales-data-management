<?php

namespace App\Services;

use App\Enums\AuditAction;
use App\Exports\FieldRecordsExport;
use App\Exports\SalesRegistrationsExport;
use App\Models\SalesRegistration;
use App\Repositories\Eloquent\FieldRecordRepository;
use Illuminate\Support\Collection;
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

    /**
     * Return records for previewing in the UI.
     *
     * @return Collection
     */
    public function records(array $filters): Collection
    {
        return $this->repository->getForExport($filters);
    }

    public function exportSalesExcel(array $filters): BinaryFileResponse
    {
        $records = $this->salesForExport($filters);
        $this->auditService->log(AuditAction::Exported, description: 'Excel export: sales registrations');

        return Excel::download(
            new SalesRegistrationsExport($records),
            'sales-registrations-'.now()->format('Y-m-d').'.xlsx'
        );
    }

    public function exportSalesCsv(array $filters): BinaryFileResponse
    {
        $records = $this->salesForExport($filters);
        $this->auditService->log(AuditAction::Exported, description: 'CSV export: sales registrations');

        return Excel::download(
            new SalesRegistrationsExport($records),
            'sales-registrations-'.now()->format('Y-m-d').'.csv',
            \Maatwebsite\Excel\Excel::CSV
        );
    }

    public function exportSalesPdf(array $filters)
    {
        $records = $this->salesForExport($filters);
        $this->auditService->log(AuditAction::Exported, description: 'PDF export: sales registrations');

        $pdf = Pdf::loadView('reports.sales-registrations-pdf', [
            'records' => $records,
            'generatedAt' => now()->format('Y-m-d H:i'),
            'filters' => $filters,
        ]);

        return $pdf->download('sales-registrations-'.now()->format('Y-m-d').'.pdf');
    }

    protected function salesForExport(array $filters)
    {
        $query = SalesRegistration::query()->with('operators');

        if (! empty($filters['region_id'])) {
            $query->where('region', $filters['region_id']);
        }
        if (! empty($filters['district_id'])) {
            $query->where('district', $filters['district_id']);
        }
        if (! empty($filters['sex'])) {
            $query->where('sex', $filters['sex']);
        }
        if (! empty($filters['date_from'])) {
            $query->whereDate('registration_date', '>=', $filters['date_from']);
        }
        if (! empty($filters['date_to'])) {
            $query->whereDate('registration_date', '<=', $filters['date_to']);
        }
        if (! empty($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        return $query->get();
    }

    /**
     * Public accessor for sales records preview.
     */
    public function salesRecords(array $filters): Collection
    {
        return $this->salesForExport($filters);
    }
}
