<?php

namespace App\Services;

use App\Enums\AgentRegistrationScope;
use App\Enums\DataEntryQueueStatus;
use App\Enums\RegistrationType;
use App\Enums\SalesBusinessType;
use App\Enums\SalesRegistrationStatus;
use App\Enums\UserRole;
use App\Models\DataEntryQueueItem;
use App\Models\RegistrationOperator;
use App\Models\SalesRegistration;
use App\Models\SalesRegistrationDocument;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class SalesRegistrationService
{
    /** @var array<string, list<string>> */
    public const REQUIRED_DOCUMENTS = [
        'agent' => [
            'id_front',
            'trade_licence_page1',
            'contract_page1',
        ],
        'merchant' => [
            'trade_licence', 'owner_id_image',
            'contract_page1', 'contract_page5',
        ],
    ];

    public function __construct(
        protected DataEntryQueueService $queueService,
        protected NotificationService $notificationService,
    ) {}

    public function generateReferenceCode(RegistrationType $type): string
    {
        $prefix = $type === RegistrationType::Agent ? 'AG' : 'MR';
        $year = now()->format('Y');
        $last = SalesRegistration::query()
            ->where('reference_code', 'like', "{$prefix}-{$year}-%")
            ->orderByDesc('id')
            ->value('reference_code');

        $sequence = 1;
        if ($last && preg_match("/{$prefix}-\d{4}-(\d+)/", $last, $matches)) {
            $sequence = (int) $matches[1] + 1;
        }

        return sprintf('%s-%s-%05d', $prefix, $year, $sequence);
    }

    /**
     * @param  array<string, mixed>  $data
     * @param  array<string, UploadedFile|null>  $files
     */
    public function saveDraft(
        RegistrationType $type,
        array $data,
        array $files,
        User $salesRep,
        ?SalesRegistration $existing = null,
    ): SalesRegistration {
        return DB::transaction(function () use ($type, $data, $files, $salesRep, $existing) {
            $attributes = $this->draftAttributes($type, $data, $salesRep);

            if ($existing) {
                abort_unless($existing->isEditableBySales(), 422, 'Only drafts or returned registrations can be updated.');
                abort_unless($existing->type === $type, 422, 'Draft type mismatch.');
                if ($existing->isReturnedForCorrection()) {
                    $attributes['status'] = SalesRegistrationStatus::ReturnedForCorrection;
                }
                $existing->update($attributes);
                $registration = $existing;
            } else {
                $registration = SalesRegistration::create(array_merge($attributes, [
                    'reference_code' => $this->generateReferenceCode($type),
                    'type' => $type,
                    'sales_rep_id' => $salesRep->id,
                    'status' => SalesRegistrationStatus::Draft,
                ]));
            }

            $this->storeDraftDocuments($registration, $files);

            return $registration->fresh()->load('documents');
        });
    }

    /**
     * @param  array<string, mixed>  $data
     * @param  array<string, UploadedFile|null>  $files
     */
    public function create(RegistrationType $type, array $data, array $files, User $salesRep): SalesRegistration
    {
        return DB::transaction(function () use ($type, $data, $files, $salesRep) {
            $registration = SalesRegistration::create([
                'reference_code' => $this->generateReferenceCode($type),
                'type' => $type,
                'registration_scope' => $data['registration_scope'] ?? null,
                'registration_date' => $data['registration_date'],
                'sales_rep_id' => $salesRep->id,
                'sales_name' => $data['sales_name'],
                'sales_phone_number' => $data['sales_phone_number'],
                'organization_name' => $data['organization_name'],
                'phone_number' => $data['phone_number'],
                'parent_short_code' => $data['parent_short_code'] ?? null,
                'tin_number' => $data['tin_number'] ?? null,
                'trade_licence_number' => $data['trade_licence_number'] ?? null,
                'owner_name' => $data['owner_name'] ?? null,
                'sex' => $data['sex'] ?? null,
                'city' => $data['city'] ?? null,
                'agent_code' => $data['agent_code'] ?? null,
                'agent_name' => $data['agent_name'] ?? null,
                'region' => $data['region'] ?? null,
                'district' => $data['district'] ?? null,
                'kebele' => $data['kebele'] ?? null,
                'business_category' => $data['business_category'] ?? null,
                'business_type' => $data['business_type'] ?? null,
                'latitude' => $data['latitude'] ?? null,
                'longitude' => $data['longitude'] ?? null,
                'status' => SalesRegistrationStatus::Submitted,
            ]);

            $this->storeDraftDocuments($registration, $files);
            $this->assertAllRequiredDocumentsPresent($registration);
            $this->enqueueIfDocumentsPresent($registration, $salesRep);

            return $registration->fresh()->load(['documents', 'queueItem']);
        });
    }

    /**
     * @param  array<string, mixed>  $data
     * @param  array<string, UploadedFile|null>  $files
     */
    public function submitDraft(SalesRegistration $draft, array $data, array $files, User $salesRep): SalesRegistration
    {
        abort_unless($draft->isDraft(), 422, 'This registration is not a draft.');

        return $this->submitRegistration($draft, $data, $files, $salesRep);
    }

    /**
     * @param  array<string, mixed>  $data
     * @param  array<string, UploadedFile|null>  $files
     */
    public function resubmitCorrection(SalesRegistration $registration, array $data, array $files, User $salesRep): SalesRegistration
    {
        abort_unless($registration->isReturnedForCorrection(), 422, 'This registration is not awaiting correction.');
        abort_unless($registration->sales_rep_id === $salesRep->id, 403, 'You can only correct your own registrations.');

        return $this->submitRegistration($registration, $data, $files, $salesRep, true);
    }

    /**
     * @param  array<string, mixed>  $data
     * @param  array<string, UploadedFile|null>  $files
     */
    protected function submitRegistration(
        SalesRegistration $registration,
        array $data,
        array $files,
        User $salesRep,
        bool $isCorrection = false,
    ): SalesRegistration {
        return DB::transaction(function () use ($registration, $data, $files, $salesRep, $isCorrection) {
            $registration->update([
                'registration_date' => $data['registration_date'],
                'registration_scope' => $data['registration_scope'] ?? null,
                'sales_name' => $data['sales_name'],
                'sales_phone_number' => $data['sales_phone_number'],
                'organization_name' => $data['organization_name'],
                'phone_number' => $data['phone_number'],
                'parent_short_code' => $data['parent_short_code'] ?? null,
                'tin_number' => $data['tin_number'] ?? null,
                'trade_licence_number' => $data['trade_licence_number'] ?? null,
                'owner_name' => $data['owner_name'] ?? null,
                'sex' => $data['sex'] ?? null,
                'city' => $data['city'] ?? null,
                'agent_code' => $data['agent_code'] ?? null,
                'agent_name' => $data['agent_name'] ?? null,
                'region' => $data['region'] ?? null,
                'district' => $data['district'] ?? null,
                'kebele' => $data['kebele'] ?? null,
                'business_category' => $data['business_category'] ?? null,
                'business_type' => $data['business_type'] ?? null,
                'latitude' => $data['latitude'] ?? null,
                'longitude' => $data['longitude'] ?? null,
                'status' => SalesRegistrationStatus::Submitted,
                'return_reason' => null,
                'returned_at' => null,
            ]);

            $this->storeDraftDocuments($registration, $files);
            $this->assertAllRequiredDocumentsPresent($registration);

            if ($isCorrection) {
                $this->resetQueueAfterCorrection($registration);
            }

            $this->enqueueIfDocumentsPresent($registration, $salesRep);

            return $registration->fresh()->load(['documents', 'queueItem']);
        });
    }

    public function deleteDraft(SalesRegistration $registration): void
    {
        abort_unless($registration->isDraft(), 422, 'Only drafts can be deleted.');

        DB::transaction(function () use ($registration) {
            foreach ($registration->documents as $document) {
                Storage::disk('public')->delete($document->file_path);
            }

            $registration->delete();
        });
    }

    public function deleteCollectedRegistration(SalesRegistration $registration): void
    {
        abort_if($registration->isDraft(), 422, 'Only collected registrations can be deleted.');

        DB::transaction(function () use ($registration) {
            foreach ($registration->documents as $document) {
                Storage::disk('public')->delete($document->file_path);
            }

            $registration->delete();
        });
    }

    /**
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>
     */
    protected function draftAttributes(RegistrationType $type, array $data, User $salesRep): array
    {
        $attributes = [
            'registration_date' => $data['registration_date'] ?? now()->toDateString(),
            'sales_name' => trim((string) ($data['sales_name'] ?? '')) ?: $salesRep->name,
            'sales_phone_number' => trim((string) ($data['sales_phone_number'] ?? '')) ?: ($salesRep->phone ?? ''),
            'organization_name' => trim((string) ($data['organization_name'] ?? '')) ?: 'Untitled Draft',
            'phone_number' => trim((string) ($data['phone_number'] ?? '')) ?: '',
            'region' => $data['region'] ?? null,
            'district' => $data['district'] ?? null,
            'trade_licence_number' => $data['trade_licence_number'] ?? null,
            'status' => SalesRegistrationStatus::Draft,
        ];

        if ($type === RegistrationType::Agent) {
            $attributes['registration_scope'] = $data['registration_scope'] ?? null;
            $attributes['parent_short_code'] = $data['parent_short_code'] ?? null;
            $attributes['tin_number'] = $data['tin_number'] ?? null;
            $attributes['owner_name'] = $data['owner_name'] ?? null;
            $attributes['sex'] = $data['sex'] ?? null;
            $attributes['city'] = $data['city'] ?? null;
            $attributes['district'] = $data['district'] ?? null;
            $attributes['business_category'] = $data['business_category'] ?? null;
            $attributes['latitude'] = $data['latitude'] ?? null;
            $attributes['longitude'] = $data['longitude'] ?? null;
        } else {
            $attributes['agent_code'] = $data['agent_code'] ?? null;
            $attributes['agent_name'] = $data['agent_name'] ?? null;
            $attributes['business_type'] = $data['business_type'] ?? null;
            $attributes['kebele'] = $data['kebele'] ?? null;
        }

        return $attributes;
    }

    /**
     * @param  array<string, UploadedFile|null>  $files
     */
    protected function storeDraftDocuments(SalesRegistration $registration, array $files): void
    {
        foreach ($files as $key => $file) {
            if (! $file instanceof UploadedFile) {
                continue;
            }

            $path = $file->store("sales-registrations/{$registration->id}", 'public');

            /** @var SalesRegistrationDocument|null $existing */
            $existing = $registration->documents()->where('document_key', $key)->first();
            if ($existing) {
                Storage::disk('public')->delete($existing->file_path);
                $existing->update([
                    'file_name' => $file->getClientOriginalName(),
                    'file_path' => $path,
                    'mime_type' => $file->getMimeType(),
                    'file_size' => $file->getSize(),
                ]);

                continue;
            }

            $registration->documents()->create([
                'document_key' => $key,
                'file_name' => $file->getClientOriginalName(),
                'file_path' => $path,
                'mime_type' => $file->getMimeType(),
                'file_size' => $file->getSize(),
            ]);
        }
    }

    protected function assertAllRequiredDocumentsPresent(SalesRegistration $registration): void
    {
        $required = self::REQUIRED_DOCUMENTS[$registration->type->value] ?? [];
        $present = $registration->documents()->pluck('document_key')->all();
        $missing = array_diff($required, $present);

        if ($missing !== []) {
            abort(422, 'All required documents must be uploaded before submission.');
        }
    }

    protected function enqueueIfDocumentsPresent(SalesRegistration $registration, User $salesRep): void
    {
        $storedDocs = $registration->documents()->get();

        if ($registration->queueItem) {
            $registration->update(['status' => SalesRegistrationStatus::InDataEntry]);

            return;
        }

        $primary = $storedDocs->first();
        $queueAttributes = [
            'reference_code' => $this->queueService->generateReferenceCode(),
            'title' => $registration->displayTitle(),
            'description' => "Sales registration {$registration->reference_code} — {$storedDocs->count()} document(s)",
            'file_name' => $primary->file_name,
            'file_path' => $primary->file_path,
            'mime_type' => $primary->mime_type,
            'file_size' => $primary->file_size,
            'status' => DataEntryQueueStatus::Todo,
            'sales_registration_id' => $registration->id,
            'collector_id' => $salesRep->id,
            'created_by' => $salesRep->id,
        ];

        if ($salesRep->isDataEntryOfficer()) {
            $queueAttributes['assigned_to'] = $salesRep->id;
            $queueAttributes['assigned_by'] = $salesRep->id;
        }

        DataEntryQueueItem::create($queueAttributes);

        $registration->update(['status' => SalesRegistrationStatus::InDataEntry]);
    }

    protected function resetQueueAfterCorrection(SalesRegistration $registration): void
    {
        $item = $registration->queueItem;

        if (! $item) {
            return;
        }

        $item->update([
            'status' => DataEntryQueueStatus::Todo,
            'assigned_to' => null,
            'assigned_by' => null,
            'started_at' => null,
            'submitted_at' => null,
            'external_reference' => null,
            'invalid_reason' => null,
            'invalidated_at' => null,
            'invalidated_by' => null,
            'sales_notified_at' => null,
        ]);
    }

    public function activateOperator(
        SalesRegistration $registration,
        RegistrationOperator $operator,
        User $user,
    ): RegistrationOperator {
        abort_unless($operator->sales_registration_id === $registration->id, 404);
        abort_unless($registration->type === RegistrationType::Agent, 422, 'Only agent registrations have operators to activate.');
        abort_unless(! $operator->isActivated(), 422, 'This operator is already activated.');

        $operator->update([
            'activated_at' => now(),
            'activated_by' => $user->id,
        ]);

        $this->syncAgentActivationStatus($registration->fresh(['operators']));

        return $operator->fresh(['activator']);
    }

    public function markInvalidByManager(SalesRegistration $registration, User $manager, string $reason): SalesRegistration
    {
        abort_unless($manager->isAreaScopedManager(), 403);
        abort_unless($registration->canBeMarkedInvalidByManager(), 422, 'This registration cannot be marked invalid.');

        $registration->loadMissing('salesRep', 'queueItem');
        abort_unless(
            $registration->salesRep && $manager->managesSalesRep($registration->salesRep),
            403,
            'You can only review registrations from your sales team.',
        );

        $reason = trim($reason);
        abort_if($reason === '', 422, 'A reason is required when marking invalid.');

        return DB::transaction(function () use ($registration, $manager, $reason) {
            $registration->update([
                'status' => SalesRegistrationStatus::ReturnedForCorrection,
                'return_reason' => $reason,
                'returned_at' => now(),
            ]);

            $item = $registration->queueItem;
            if ($item && $item->status !== DataEntryQueueStatus::Invalid) {
                $item->update([
                    'status' => DataEntryQueueStatus::Invalid,
                    'invalid_reason' => $reason,
                    'invalidated_at' => now(),
                    'invalidated_by' => $manager->id,
                    'sales_notified_at' => now(),
                ]);
            }

            $salesRep = $registration->salesRep;
            if ($salesRep) {
                $this->notificationService->notifyRegistrationReturned(
                    $salesRep,
                    $registration->reference_code,
                    $registration->organization_name,
                    $registration->id,
                    $reason,
                );
            }

            return $registration->fresh(['salesRep', 'queueItem']);
        });
    }

    public function syncAgentActivationStatus(SalesRegistration $registration): void
    {
        if ($registration->type !== RegistrationType::Agent) {
            return;
        }

        if (! $registration->hasOperators()) {
            if ($registration->status === SalesRegistrationStatus::ActivationPending) {
                $registration->update([
                    'status' => SalesRegistrationStatus::Completed,
                    'activated_at' => null,
                ]);
            }

            return;
        }

        if ($registration->allOperatorsActivated()) {
            $registration->update([
                'status' => SalesRegistrationStatus::Activated,
                'activated_at' => $registration->activated_at ?? now(),
            ]);

            return;
        }

        $registration->update([
            'status' => SalesRegistrationStatus::ActivationPending,
            'activated_at' => null,
        ]);
    }

    public function enqueueLinkedMerchantFromAgent(
        SalesRegistration $agent,
        string $agentShortCode,
        DataEntryQueueItem $agentQueueItem,
    ): ?DataEntryQueueItem {
        if (! $agent->includesLinkedMerchant()) {
            return null;
        }

        $agent->loadMissing(['documents', 'linkedMerchantRegistration.queueItem']);

        if ($agent->linkedMerchantRegistration) {
            return $agent->linkedMerchantRegistration->queueItem;
        }

        return DB::transaction(function () use ($agent, $agentShortCode, $agentQueueItem) {
            $merchant = SalesRegistration::create([
                'reference_code' => $this->generateReferenceCode(RegistrationType::Merchant),
                'type' => RegistrationType::Merchant,
                'source_agent_registration_id' => $agent->id,
                'registration_date' => $agent->registration_date,
                'sales_rep_id' => $agent->sales_rep_id,
                'sales_name' => $agent->sales_name,
                'sales_phone_number' => $agent->sales_phone_number,
                'organization_name' => $agent->organization_name,
                'phone_number' => $agent->phone_number,
                'agent_code' => $agentShortCode,
                'agent_name' => $agent->owner_name,
                'region' => $agent->region,
                'kebele' => $agent->city,
                'trade_licence_number' => $agent->trade_licence_number,
                'business_type' => SalesBusinessType::SoleProprietorship,
                'status' => SalesRegistrationStatus::InDataEntry,
            ]);

            $this->copyAgentDocumentsForMerchant($agent, $merchant);
            $this->assertAllRequiredDocumentsPresent($merchant);

            $primary = $merchant->documents()->firstOrFail();
            $assigneeId = $agentQueueItem->assigned_to;

            return DataEntryQueueItem::create([
                'reference_code' => $this->queueService->generateReferenceCode(),
                'title' => $merchant->displayTitle(),
                'description' => "Linked merchant for agent {$agent->reference_code} — {$merchant->documents()->count()} document(s)",
                'file_name' => $primary->file_name,
                'file_path' => $primary->file_path,
                'mime_type' => $primary->mime_type,
                'file_size' => $primary->file_size,
                'status' => $assigneeId ? DataEntryQueueStatus::Doing : DataEntryQueueStatus::Todo,
                'sales_registration_id' => $merchant->id,
                'collector_id' => $agent->sales_rep_id,
                'assigned_to' => $assigneeId,
                'assigned_by' => $assigneeId ? ($agentQueueItem->assigned_by ?? $assigneeId) : null,
                'created_by' => $agent->sales_rep_id,
                'started_at' => $assigneeId ? now() : null,
            ]);
        });
    }

    protected function copyAgentDocumentsForMerchant(SalesRegistration $agent, SalesRegistration $merchant): void
    {
        $map = [
            'trade_licence_page1' => 'trade_licence',
            'id_front' => 'owner_id_image',
            'contract_page1' => 'contract_page1',
        ];

        foreach ($map as $sourceKey => $targetKey) {
            $sourceDoc = $agent->documents->firstWhere('document_key', $sourceKey);

            if ($sourceDoc instanceof SalesRegistrationDocument) {
                $this->copyDocumentToRegistration($sourceDoc, $merchant, $targetKey);
            }
        }

        $contractSource = $agent->documents->firstWhere('document_key', 'contract_page2')
            ?? $agent->documents->firstWhere('document_key', 'contract_page1');

        if ($contractSource instanceof SalesRegistrationDocument) {
            $this->copyDocumentToRegistration($contractSource, $merchant, 'contract_page5');
        }
    }

    protected function copyDocumentToRegistration(
        SalesRegistrationDocument $source,
        SalesRegistration $target,
        string $targetKey,
    ): void {
        $extension = pathinfo($source->file_name, PATHINFO_EXTENSION) ?: 'bin';
        $destPath = "sales-registrations/{$target->id}/{$targetKey}.{$extension}";

        Storage::disk('public')->copy($source->file_path, $destPath);

        $target->documents()->create([
            'document_key' => $targetKey,
            'file_name' => $source->file_name,
            'file_path' => $destPath,
            'mime_type' => $source->mime_type,
            'file_size' => $source->file_size,
        ]);
    }
}
