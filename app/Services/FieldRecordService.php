<?php

namespace App\Services;

use App\Enums\AuditAction;
use App\Enums\MerchantStatus;
use App\Enums\RecordStatus;
use App\Exceptions\ReviewStateException;
use App\Models\FieldRecord;
use App\Models\Merchant;
use App\Models\User;
use App\Repositories\Eloquent\FieldRecordRepository;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class FieldRecordService
{
    public function __construct(
        protected FieldRecordRepository $repository,
        protected AuditService $auditService,
        protected NotificationService $notificationService,
        protected ReviewLockService $reviewLock,
    ) {}

    public function create(array $data, ?array $attachments = null): FieldRecord
    {
        $data['status'] = RecordStatus::Pending->value;
        $data['collector_id'] = $data['collector_id'] ?? auth()->id();

        return DB::transaction(function () use ($data, $attachments) {
            $record = $this->repository->create($data);

            if ($attachments) {
                $this->storeAttachments($record, $attachments);
            }

            $this->auditService->log(AuditAction::Created, $record, newValues: $record->toArray());

            return $record->load(['attachments', 'region', 'zone', 'district']);
        });
    }

    public function update(int $id, array $data, ?array $attachments = null, ?string $expectedUpdatedAt = null): FieldRecord
    {
        return DB::transaction(function () use ($id, $data, $attachments, $expectedUpdatedAt) {
            $record = FieldRecord::query()->lockForUpdate()->findOrFail($id);
            $old = $record->replicate();

            if ($expectedUpdatedAt !== null) {
                $this->assertUpdatedAtMatches($record, $expectedUpdatedAt);
            }

            $user = auth()->user();
            if ($user?->isDataEntryOfficer() && $record->status === RecordStatus::UnderReview) {
                $this->reviewLock->assertCanAct($user, $record);
            }

            $record = $this->repository->update($id, $data);

            if ($attachments) {
                $this->storeAttachments($record, $attachments);
            }

            $this->auditService->log(AuditAction::Updated, $record, $old->toArray(), $record->toArray());

            return $record->load(['attachments', 'region', 'zone', 'district', 'reviewer']);
        });
    }

    public function submitForReview(int $id): FieldRecord
    {
        return $this->repository->update($id, [
            'status' => RecordStatus::UnderReview->value,
        ]);
    }

    public function approve(int $id, int $verifierId, ?string $comment = null): FieldRecord
    {
        return DB::transaction(function () use ($id, $verifierId, $comment) {
            $record = FieldRecord::query()->lockForUpdate()->findOrFail($id);
            $this->assertReviewable($record);

            $verifier = User::findOrFail($verifierId);
            $this->reviewLock->assertCanAct($verifier, $record);

            $record->update([
                'status' => RecordStatus::Approved->value,
                'verified_by' => $verifierId,
                'verified_at' => now(),
                'verification_comment' => $comment,
            ]);

            $this->reviewLock->clear($record);
            $this->auditService->log(AuditAction::Approved, $record, description: 'Record approved');
            $this->notifyCollector($record, 'approved');

            return $record->fresh()->load(['region', 'zone', 'district', 'collector', 'reviewer']);
        });
    }

    public function reject(int $id, int $verifierId, string $comment): FieldRecord
    {
        return DB::transaction(function () use ($id, $verifierId, $comment) {
            $record = FieldRecord::query()->lockForUpdate()->findOrFail($id);
            $this->assertReviewable($record);

            $verifier = User::findOrFail($verifierId);
            $this->reviewLock->assertCanAct($verifier, $record);

            $record->update([
                'status' => RecordStatus::Rejected->value,
                'verified_by' => $verifierId,
                'verified_at' => now(),
                'verification_comment' => $comment,
            ]);

            $this->reviewLock->clear($record);
            $this->auditService->log(AuditAction::Rejected, $record, description: 'Record rejected');
            $this->notifyCollector($record, 'rejected');

            return $record->fresh()->load(['region', 'zone', 'district', 'collector', 'reviewer']);
        });
    }

    public function delete(int $id): bool
    {
        $record = $this->repository->find($id);
        foreach ($record?->attachments ?? [] as $attachment) {
            Storage::disk('public')->delete($attachment->file_path);
        }
        $result = $this->repository->delete($id);
        if ($result) {
            $this->auditService->log(AuditAction::Deleted, description: "Deleted record: {$record?->full_name}");
        }

        return $result;
    }

    protected function assertReviewable(FieldRecord $record): void
    {
        if (! in_array($record->status, [RecordStatus::Pending, RecordStatus::UnderReview], true)) {
            throw new ReviewStateException('This record has already been processed.');
        }
    }

    protected function assertUpdatedAtMatches(FieldRecord $record, string $expectedUpdatedAt): void
    {
        if ($record->updated_at?->toIso8601String() !== $expectedUpdatedAt) {
            throw new ReviewStateException('This record was modified by someone else. Please refresh and try again.');
        }
    }

    protected function storeAttachments(FieldRecord $record, array $files): void
    {
        foreach ($files as $file) {
            if ($file instanceof UploadedFile) {
                $path = $file->store("records/{$record->id}", 'public');
                $record->attachments()->create([
                    'file_name' => $file->getClientOriginalName(),
                    'file_path' => $path,
                    'mime_type' => $file->getMimeType(),
                    'file_size' => $file->getSize(),
                ]);
            }
        }
    }

    protected function notifyCollector(FieldRecord $record, string $status): void
    {
        $collector = User::find($record->collector_id);
        if ($collector) {
            $this->notificationService->notifyRecordStatus(
                $collector,
                $status,
                $record->full_name,
                $record->id
            );
        }
    }
}
