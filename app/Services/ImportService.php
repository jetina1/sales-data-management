<?php

namespace App\Services;

use App\Enums\AuditAction;
use App\Enums\RecordStatus;
use App\Imports\FieldRecordsImport;
use App\Models\ImportBatch;
use App\Repositories\Eloquent\FieldRecordRepository;
use Maatwebsite\Excel\Facades\Excel;

class ImportService
{
    public function __construct(
        protected FieldRecordRepository $recordRepository,
        protected FieldRecordService $fieldRecordService,
        protected AuditService $auditService,
    ) {}

    public function importFromFile(string $path, string $extension, int $userId, array $defaults): ImportBatch
    {
        $batch = ImportBatch::create([
            'user_id' => $userId,
            'file_name' => basename($path),
            'file_type' => $extension,
            'status' => 'processing',
        ]);

        $import = new FieldRecordsImport(
            $this->recordRepository,
            $defaults,
            $userId
        );

        Excel::import($import, $path);

        $batch->update([
            'total_rows' => $import->getTotalRows(),
            'success_count' => $import->getSuccessCount(),
            'failed_count' => $import->getFailedCount(),
            'duplicate_count' => $import->getDuplicateCount(),
            'failed_rows' => $import->getFailedRows(),
            'status' => 'completed',
        ]);

        $this->auditService->log(
            AuditAction::Imported,
            description: "Imported {$import->getSuccessCount()} records from {$batch->file_name}"
        );

        return $batch->fresh();
    }
}
