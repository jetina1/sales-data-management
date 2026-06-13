<?php

namespace App\Models;

use App\Enums\RegistrationType;
use App\Enums\SalesBusinessType;
use App\Enums\SalesRegistrationStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Collection;

class SalesRegistration extends Model
{
    protected $fillable = [
        'reference_code', 'type', 'registration_date', 'sales_rep_id',
        'sales_name', 'sales_phone_number', 'organization_name', 'phone_number',
        'parent_short_code', 'tin_number', 'trade_licence_number', 'owner_name', 'city',
        'agent_code', 'agent_name', 'region', 'kebele', 'business_type', 'status',
        'cbe_short_code', 'return_reason', 'returned_at',
    ];

    protected function casts(): array
    {
        return [
            'type' => RegistrationType::class,
            'business_type' => SalesBusinessType::class,
            'status' => SalesRegistrationStatus::class,
            'registration_date' => 'date',
            'returned_at' => 'datetime',
        ];
    }

    public function salesRep(): BelongsTo
    {
        return $this->belongsTo(User::class, 'sales_rep_id');
    }

    public function documents(): HasMany
    {
        return $this->hasMany(SalesRegistrationDocument::class);
    }

    public function queueItem(): HasOne
    {
        return $this->hasOne(DataEntryQueueItem::class);
    }

    public function operators(): HasMany
    {
        return $this->hasMany(RegistrationOperator::class);
    }

    public function hasOperators(): bool
    {
        return $this->operators()->exists();
    }

    public function displayTitle(): string
    {
        return sprintf('%s — %s', $this->type->label(), $this->organization_name);
    }

    public function isDraft(): bool
    {
        return $this->status === SalesRegistrationStatus::Draft;
    }

    public function isReturnedForCorrection(): bool
    {
        return $this->status === SalesRegistrationStatus::ReturnedForCorrection;
    }

    public function isEditableBySales(): bool
    {
        return $this->isDraft() || $this->isReturnedForCorrection();
    }

    public function displayShortCode(): ?string
    {
        return $this->cbe_short_code
            ?? ($this->type === RegistrationType::Agent
                ? $this->parent_short_code
                : $this->agent_code);
    }

    /** @return list<string> */
    public function operatorReferenceDocumentKeys(): array
    {
        return $this->type === RegistrationType::Agent
            ? ['id_front', 'id_back']
            : ['owner_id_image'];
    }

    /** @return Collection<int, SalesRegistrationDocument> */
    public function operatorReferenceDocuments(): Collection
    {
        $keys = $this->operatorReferenceDocumentKeys();

        $documents = $this->relationLoaded('documents')
            ? $this->documents
            : $this->documents()->whereIn('document_key', $keys)->get();

        return $documents
            ->whereIn('document_key', $keys)
            ->sortBy(fn (SalesRegistrationDocument $doc) => array_search($doc->document_key, $keys, true))
            ->values();
    }

    /** @return list<string> */
    public function referencePhoneNumbers(): array
    {
        return collect([
            $this->phone_number,
            $this->sales_phone_number,
        ])
            ->map(fn (?string $phone) => trim((string) $phone))
            ->filter()
            ->unique()
            ->values()
            ->all();
    }

    /** @return array{first_name: string, last_name: string}|null */
    public function suggestedOperatorName(): ?array
    {
        $fullName = trim((string) ($this->owner_name ?: $this->agent_name ?: ''));

        if ($fullName === '') {
            return null;
        }

        $parts = preg_split('/\s+/', $fullName, 2) ?: [];

        return [
            'first_name' => $parts[0] ?? '',
            'last_name' => $parts[1] ?? '',
        ];
    }
}
