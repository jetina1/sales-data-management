<?php

namespace App\Services;

use App\Enums\AuditAction;
use App\Enums\BusinessType;
use App\Enums\MerchantDocumentType;
use App\Enums\MerchantStatus;
use App\Enums\NationalIdType;
use App\Exceptions\ReviewStateException;
use App\Models\Merchant;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class MerchantService
{
    public function __construct(
        protected AuditService $auditService,
        protected NotificationService $notificationService,
        protected ReviewLockService $reviewLock,
    ) {}

    public function generateApplicationId(): string
    {
        $year = now()->format('Y');
        $last = Merchant::withTrashed()
            ->where('application_id', 'like', "CBE-{$year}-%")
            ->orderByDesc('id')
            ->value('application_id');

        $sequence = 1;
        if ($last && preg_match('/CBE-\d{4}-(\d+)/', $last, $matches)) {
            $sequence = (int) $matches[1] + 1;
        }

        return sprintf('CBE-%s-%05d', $year, $sequence);
    }

    public function create(array $data, int $salesRepId, ?array $documents = null): Merchant
    {
        return DB::transaction(function () use ($data, $salesRepId, $documents) {
            $merchant = Merchant::create([
                'application_id' => $this->generateApplicationId(),
                'registered_trade_name' => $data['registered_trade_name'],
                'business_type' => $data['business_type'],
                'business_sector_id' => $data['business_sector_id'] ?? null,
                'trade_license_number' => $data['trade_license_number'],
                'trade_license_expiry' => $data['trade_license_expiry'],
                'tin_number' => $data['tin_number'],
                'msisdn' => $data['msisdn'],
                'alternative_phone' => $data['alternative_phone'] ?? null,
                'email' => $data['email'] ?? null,
                'lawful_business_declared' => (bool) ($data['lawful_business_declared'] ?? false),
                'status' => MerchantStatus::Draft,
                'sales_rep_id' => $salesRepId,
                'verification_checklist' => (new Merchant)->defaultVerificationChecklist(),
            ]);

            $merchant->address()->create($data['address']);
            $merchant->bankAccount()->create($data['bank_account']);
            $merchant->operator()->create(array_merge($data['operator'], [
                'sex' => $data['operator']['sex'] ?? null,
            ]));

            if ($documents) {
                $this->storeDocuments($merchant, $documents);
            }

            $this->recordStatus($merchant, MerchantStatus::Draft, $salesRepId, 'Application created', 'created');
            $this->auditService->log(AuditAction::Created, $merchant, newValues: ['application_id' => $merchant->application_id]);

            return $this->loadRelations($merchant);
        });
    }

    public function update(Merchant $merchant, array $data, ?array $documents = null): Merchant
    {
        if (! $merchant->isEditable()) {
            throw new \InvalidArgumentException('This application cannot be edited in its current status.');
        }

        return DB::transaction(function () use ($merchant, $data, $documents) {
            $merchant->update([
                'registered_trade_name' => $data['registered_trade_name'],
                'business_type' => $data['business_type'],
                'business_sector_id' => $data['business_sector_id'] ?? null,
                'trade_license_number' => $data['trade_license_number'],
                'trade_license_expiry' => $data['trade_license_expiry'],
                'tin_number' => $data['tin_number'],
                'msisdn' => $data['msisdn'],
                'alternative_phone' => $data['alternative_phone'] ?? null,
                'email' => $data['email'] ?? null,
                'lawful_business_declared' => (bool) ($data['lawful_business_declared'] ?? $merchant->lawful_business_declared),
            ]);

            $merchant->address()->updateOrCreate(
                ['merchant_id' => $merchant->id],
                $data['address']
            );

            $merchant->bankAccount()->updateOrCreate(
                ['merchant_id' => $merchant->id],
                $data['bank_account']
            );

            $merchant->operator()->updateOrCreate(
                ['merchant_id' => $merchant->id],
                $data['operator']
            );

            if ($documents) {
                $this->storeDocuments($merchant, $documents);
            }

            $this->auditService->log(AuditAction::Updated, $merchant);

            return $this->loadRelations($merchant->fresh());
        });
    }

    public function saveDraft(?Merchant $merchant, array $data, ?array $documents, int $userId): Merchant
    {
        return DB::transaction(function () use ($merchant, $data, $documents, $userId) {
            if ($merchant) {
                if (! $merchant->isEditable()) {
                    throw new \InvalidArgumentException('This application cannot be edited in its current status.');
                }

                $merchant->update($this->merchantAttributesFromDraft($data, $merchant));
                $this->syncDraftRelations($merchant, $data);

                if ($documents) {
                    $this->storeDocuments($merchant, $documents);
                }

                if ($merchant->status === MerchantStatus::Rejected) {
                    $merchant->update(['status' => MerchantStatus::Draft]);
                }

                $this->recordStatus($merchant, MerchantStatus::Draft, $userId, 'Draft saved', 'draft_saved');
                $this->auditService->log(AuditAction::Updated, $merchant, description: 'Draft saved');

                return $this->loadRelations($merchant->fresh());
            }

            $merchant = Merchant::create(array_merge(
                $this->merchantAttributesFromDraft($data),
                [
                    'application_id' => $this->generateApplicationId(),
                    'status' => MerchantStatus::Draft,
                    'sales_rep_id' => $userId,
                    'verification_checklist' => (new Merchant)->defaultVerificationChecklist(),
                ]
            ));

            $this->syncDraftRelations($merchant, $data);

            if ($documents) {
                $this->storeDocuments($merchant, $documents);
            }

            $this->recordStatus($merchant, MerchantStatus::Draft, $userId, 'Draft created', 'draft_saved');
            $this->auditService->log(AuditAction::Created, $merchant, newValues: ['application_id' => $merchant->application_id]);

            return $this->loadRelations($merchant);
        });
    }

    protected function merchantAttributesFromDraft(array $data, ?Merchant $existing = null): array
    {
        return [
            'registered_trade_name' => $data['registered_trade_name'],
            'business_type' => $data['business_type'] ?? $existing?->business_type ?? BusinessType::SoleProprietorship,
            'business_sector_id' => $data['business_sector_id'] ?? null,
            'trade_license_number' => $data['trade_license_number'] ?? $existing?->trade_license_number ?? '—',
            'trade_license_expiry' => $data['trade_license_expiry'] ?? $existing?->trade_license_expiry ?? now()->addYear()->toDateString(),
            'tin_number' => $data['tin_number'] ?? $existing?->tin_number ?? '—',
            'msisdn' => $data['msisdn'] ?? $existing?->msisdn ?? '—',
            'alternative_phone' => $data['alternative_phone'] ?? null,
            'email' => $data['email'] ?? null,
            'lawful_business_declared' => (bool) ($data['lawful_business_declared'] ?? $existing?->lawful_business_declared ?? false),
        ];
    }

    protected function syncDraftRelations(Merchant $merchant, array $data): void
    {
        $address = $data['address'] ?? [];
        if (! empty($address['region_id']) && ! empty($address['zone_id']) && ! empty($address['district_id'])) {
            $merchant->address()->updateOrCreate(
                ['merchant_id' => $merchant->id],
                [
                    'region_id' => $address['region_id'],
                    'zone_id' => $address['zone_id'],
                    'district_id' => $address['district_id'],
                    'kebele_id' => $address['kebele_id'] ?? null,
                    'house_number' => $address['house_number'] ?? null,
                    'landmark' => $address['landmark'] ?? null,
                ]
            );
        }

        $bank = $data['bank_account'] ?? [];
        if (! empty($bank['account_name']) && ! empty($bank['account_number']) && ! empty($bank['branch_id'])) {
            $merchant->bankAccount()->updateOrCreate(
                ['merchant_id' => $merchant->id],
                [
                    'account_name' => $bank['account_name'],
                    'account_number' => $bank['account_number'],
                    'branch_id' => $bank['branch_id'],
                ]
            );
        }

        $operator = $data['operator'] ?? [];
        if (! empty($operator['full_name']) && ! empty($operator['position']) && ! empty($operator['id_number'])) {
            $merchant->operator()->updateOrCreate(
                ['merchant_id' => $merchant->id],
                [
                    'full_name' => $operator['full_name'],
                    'position' => $operator['position'],
                    'national_id_type' => $operator['national_id_type'] ?? NationalIdType::KebeleId,
                    'sex' => $operator['sex'] ?? null,
                    'id_number' => $operator['id_number'],
                    'date_of_birth' => $operator['date_of_birth'] ?? now()->subYears(25)->toDateString(),
                    'mobile_number' => $operator['mobile_number'] ?? $data['msisdn'] ?? '—',
                ]
            );
        }
    }

    public function submit(Merchant $merchant, int $userId): Merchant
    {
        if (! $merchant->isEditable()) {
            throw new \InvalidArgumentException('Only draft or rejected applications can be submitted.');
        }

        $this->assertMandatoryDocuments($merchant);

        if (! $merchant->lawful_business_declared) {
            throw new \InvalidArgumentException('You must confirm the merchant is engaged in valid and lawful business.');
        }

        $merchant->update(['status' => MerchantStatus::Submitted]);
        $this->recordStatus($merchant, MerchantStatus::Submitted, $userId, 'Submitted for review', 'submitted');

        return $this->loadRelations($merchant->fresh());
    }

    public function moveToReview(Merchant $merchant, int $userId, ?string $comment = null): Merchant
    {
        return DB::transaction(function () use ($merchant, $userId, $comment) {
            $merchant = $this->lockMerchant($merchant);
            $this->assertStatus($merchant, [MerchantStatus::Submitted], 'Only submitted applications can be moved to review.');

            $user = User::findOrFail($userId);
            $this->reviewLock->assertCanAct($user, $merchant);

            $merchant->update(['status' => MerchantStatus::UnderReview]);
            $this->recordStatus($merchant, MerchantStatus::UnderReview, $userId, $comment, 'moved_to_review');

            return $this->loadRelations($merchant->fresh());
        });
    }

    public function approve(Merchant $merchant, int $userId, array $checklist, ?string $comment = null): Merchant
    {
        return DB::transaction(function () use ($merchant, $userId, $checklist, $comment) {
            $merchant = $this->lockMerchant($merchant);
            $this->assertStatus($merchant, [MerchantStatus::Submitted, MerchantStatus::UnderReview], 'This application is not available for approval.');

            if (! $this->isChecklistComplete($checklist, $merchant->requiresCompanyDocuments())) {
                throw new \InvalidArgumentException('All required verification items must be checked before approval.');
            }

            $user = User::findOrFail($userId);
            $this->reviewLock->assertCanAct($user, $merchant);

            $merchant->update([
                'status' => MerchantStatus::Approved,
                'verification_checklist' => $checklist,
            ]);

            $this->recordStatus($merchant, MerchantStatus::Approved, $userId, $comment, 'approved');
            $this->reviewLock->clear($merchant);
            $this->notifySalesRep($merchant, 'approved');

            return $this->loadRelations($merchant->fresh());
        });
    }

    public function reject(Merchant $merchant, int $userId, string $comment): Merchant
    {
        return DB::transaction(function () use ($merchant, $userId, $comment) {
            $merchant = $this->lockMerchant($merchant);
            $this->assertStatus($merchant, [MerchantStatus::Submitted, MerchantStatus::UnderReview], 'This application is not available for rejection.');

            $user = User::findOrFail($userId);
            $this->reviewLock->assertCanAct($user, $merchant);

            $merchant->update(['status' => MerchantStatus::Rejected]);
            $merchant->comments()->create(['user_id' => $userId, 'comment' => $comment]);
            $this->recordStatus($merchant, MerchantStatus::Rejected, $userId, $comment, 'rejected');
            $this->reviewLock->clear($merchant);
            $this->notifySalesRep($merchant, 'rejected');

            return $this->loadRelations($merchant->fresh());
        });
    }

    public function activate(Merchant $merchant, int $userId): Merchant
    {
        return DB::transaction(function () use ($merchant, $userId) {
            $merchant = $this->lockMerchant($merchant);
            $this->assertStatus($merchant, [MerchantStatus::Approved], 'Only approved applications can be activated.');

            $user = User::findOrFail($userId);
            $this->reviewLock->assertCanAct($user, $merchant);

            $merchant->update([
                'status' => MerchantStatus::Activated,
                'merchant_id' => $merchant->merchant_id ?? 'MID-'.strtoupper(Str::random(8)),
                'registration_reference' => $merchant->registration_reference ?? 'REF-'.now()->format('Ymd').'-'.str_pad((string) $merchant->id, 5, '0', STR_PAD_LEFT),
                'ready_for_cbe_submission' => true,
                'cbe_submission_at' => now(),
            ]);

            $this->recordStatus($merchant, MerchantStatus::Activated, $userId, 'Merchant activated and ready for CBE submission', 'activated');
            $this->reviewLock->clear($merchant);

            return $this->loadRelations($merchant->fresh());
        });
    }

    public function returnForCorrection(Merchant $merchant, int $userId, string $comment): Merchant
    {
        return DB::transaction(function () use ($merchant, $userId, $comment) {
            $merchant = $this->lockMerchant($merchant);
            $this->assertStatus($merchant, [MerchantStatus::Submitted, MerchantStatus::UnderReview], 'This application cannot be returned for correction.');

            $user = User::findOrFail($userId);
            $this->reviewLock->assertCanAct($user, $merchant);

            $merchant->update(['status' => MerchantStatus::Draft]);
            $merchant->comments()->create(['user_id' => $userId, 'comment' => $comment]);
            $this->recordStatus($merchant, MerchantStatus::Draft, $userId, $comment, 'returned_for_correction');
            $this->reviewLock->clear($merchant);
            $this->notifySalesRep($merchant, 'returned');

            return $this->loadRelations($merchant->fresh());
        });
    }

    protected function lockMerchant(Merchant $merchant): Merchant
    {
        return Merchant::query()->lockForUpdate()->findOrFail($merchant->id);
    }

    protected function assertStatus(Merchant $merchant, array $allowed, string $message): void
    {
        if (! in_array($merchant->status, $allowed, true)) {
            throw new ReviewStateException($message);
        }
    }

    protected function recordStatus(Merchant $merchant, MerchantStatus $status, int $userId, ?string $comment, string $action): void
    {
        $merchant->statusHistory()->create([
            'status' => $status,
            'user_id' => $userId,
            'comment' => $comment,
            'action_taken' => $action,
        ]);
    }

    protected function storeDocuments(Merchant $merchant, array $documents): void
    {
        foreach ($documents as $type => $file) {
            if (! $file instanceof UploadedFile) {
                continue;
            }

            $merchant->documents()
                ->where('document_type', $type)
                ->each(fn ($doc) => \Illuminate\Support\Facades\Storage::disk('public')->delete($doc->file_path));

            $merchant->documents()->where('document_type', $type)->delete();

            $path = $file->store("merchants/{$merchant->id}", 'public');
            $merchant->documents()->create([
                'document_type' => $type,
                'file_name' => $file->getClientOriginalName(),
                'file_path' => $path,
                'mime_type' => $file->getMimeType(),
                'file_size' => $file->getSize(),
            ]);
        }
    }

    protected function assertMandatoryDocuments(Merchant $merchant): void
    {
        $uploaded = $merchant->documents()->pluck('document_type')->map(fn ($t) => $t->value)->all();
        $required = collect(MerchantDocumentType::requiredForBusinessType($merchant->business_type))
            ->map->value;

        $missing = $required->diff($uploaded);
        if ($missing->isNotEmpty()) {
            $labels = $missing
                ->map(fn (string $v) => MerchantDocumentType::tryFrom($v)?->label() ?? $v)
                ->implode(', ');

            throw new \InvalidArgumentException('Missing required documents: '.$labels);
        }
    }

    protected function isChecklistComplete(array $checklist, bool $requiresCompanyDocs): bool
    {
        $required = [
            'trade_license_valid',
            'tin_certificate_verified',
            'id_verified',
            'passport_photos_attached',
            'bank_account_verified',
        ];

        if ($requiresCompanyDocs) {
            $required[] = 'additional_company_documents_verified';
        }

        foreach ($required as $key) {
            if (empty($checklist[$key])) {
                return false;
            }
        }

        return true;
    }

    protected function loadRelations(Merchant $merchant): Merchant
    {
        return $merchant->load([
            'address.region', 'address.zone', 'address.district', 'address.kebele',
            'bankAccount.branch', 'operator', 'documents', 'businessSector',
            'salesRep', 'statusHistory.user', 'comments.user', 'reviewer',
        ]);
    }

    protected function notifySalesRep(Merchant $merchant, string $status): void
    {
        $rep = User::find($merchant->sales_rep_id);
        if ($rep) {
            $this->notificationService->notifyRecordStatus(
                $rep,
                $status,
                $merchant->registered_trade_name,
                $merchant->id
            );
        }
    }
}
