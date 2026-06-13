<?php

namespace App\Services;

use App\Enums\AuditAction;
use App\Models\Document;
use App\Repositories\Eloquent\DocumentRepository;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class DocumentService
{
    public const ALLOWED_MIMES = [
        'application/pdf',
        'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
        'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        'image/jpeg',
        'image/png',
    ];

    public function __construct(
        protected DocumentRepository $repository,
        protected AuditService $auditService,
    ) {}

    public function upload(array $data, UploadedFile $file): Document
    {
        $path = $file->store('documents/'.date('Y/m'), 'documents');

        $document = $this->repository->create([
            'title' => $data['title'],
            'description' => $data['description'] ?? null,
            'file_name' => $file->getClientOriginalName(),
            'file_path' => $path,
            'mime_type' => $file->getMimeType(),
            'file_size' => $file->getSize(),
            'region_id' => $data['region_id'] ?? null,
            'district_id' => $data['district_id'] ?? null,
            'uploaded_by' => auth()->id(),
        ]);

        $this->auditService->log(AuditAction::Created, $document, newValues: ['title' => $document->title]);

        return $document;
    }

    public function delete(int $id): bool
    {
        $document = $this->repository->find($id);
        if ($document) {
            Storage::disk('documents')->delete($document->file_path);
        }
        $result = $this->repository->delete($id);
        if ($result) {
            $this->auditService->log(AuditAction::Deleted, description: "Deleted document: {$document?->title}");
        }

        return $result;
    }
}
