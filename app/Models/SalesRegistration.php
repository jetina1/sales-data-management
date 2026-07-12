<?php

namespace App\Models;

use App\Enums\AgentRegistrationScope;
use App\Enums\RegistrationType;
use App\Enums\SalesBusinessType;
use App\Enums\SalesRegistrationStatus;
use App\Enums\Sex;
use App\Enums\UserRole;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Collection;

/**
 * @property int $id
 * @property string $reference_code
 * @property string|null $agent_code
 * @property string|null $parent_short_code
 * @property int|null $sales_rep_id
 * @property \Illuminate\Support\Carbon|null $registration_date
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 */
class SalesRegistration extends Model
{
    protected $fillable = [
        'reference_code', 'type', 'registration_scope', 'source_agent_registration_id', 'registration_date', 'sales_rep_id',
        'sales_name', 'sales_phone_number', 'organization_name', 'phone_number',
        'parent_short_code', 'tin_number', 'trade_licence_number', 'owner_name', 'sex', 'city',
        'agent_code', 'agent_name', 'region', 'district', 'kebele', 'business_type', 'business_category', 'latitude', 'longitude', 'status',
        'cbe_short_code', 'cbe_account_number', 'return_reason', 'returned_at', 'activated_at',
    ];

    protected function casts(): array
    {
        return [
            'type' => RegistrationType::class,
            'registration_scope' => AgentRegistrationScope::class,
            'business_type' => SalesBusinessType::class,
            'status' => SalesRegistrationStatus::class,
            'sex' => Sex::class,
            'latitude' => 'float',
            'longitude' => 'float',
            'registration_date' => 'date',
            'returned_at' => 'datetime',
            'activated_at' => 'datetime',
        ];
    }

    public function salesRep(): BelongsTo
    {
        return $this->belongsTo(User::class, 'sales_rep_id');
    }

    /** @param  Builder<self>  $query */
    public function scopeFromSalesTeamOf(Builder $query, User $manager): Builder
    {
        return $query->whereHas('salesRep', function (Builder $salesRepQuery) use ($manager) {
            $salesRepQuery
                ->where('role', UserRole::FieldCollector)
                ->where('region_id', $manager->region_id)
                ->where('zone_id', $manager->zone_id)
                ->where('district_id', $manager->district_id);
        });
    }

    public function canBeMarkedInvalidByManager(): bool
    {
        if ($this->type !== RegistrationType::Agent) {
            return false;
        }

        if ($this->isDraft() || $this->isActivated() || $this->isReturnedForCorrection()) {
            return false;
        }

        return in_array($this->status, [
            SalesRegistrationStatus::Submitted,
            SalesRegistrationStatus::InDataEntry,
        ], true);
    }

    public function documents(): HasMany
    {
        return $this->hasMany(SalesRegistrationDocument::class);
    }

    public function queueItem(): HasOne
    {
        return $this->hasOne(DataEntryQueueItem::class);
    }

    public function linkedMerchantRegistration(): HasOne
    {
        return $this->hasOne(self::class, 'source_agent_registration_id');
    }

    public function sourceAgentRegistration(): BelongsTo
    {
        return $this->belongsTo(self::class, 'source_agent_registration_id');
    }

    public function includesLinkedMerchant(): bool
    {
        return $this->type === RegistrationType::Agent
            && $this->registration_scope?->includesMerchant() === true;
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

    public function isActivationPending(): bool
    {
        return $this->status === SalesRegistrationStatus::ActivationPending;
    }

    public function isActivated(): bool
    {
        return $this->status === SalesRegistrationStatus::Activated;
    }

    public function isAgentRegistrationComplete(): bool
    {
        return $this->type === RegistrationType::Agent
            && $this->hasOperators()
            && $this->allOperatorsActivated();
    }

    public function statusLabel(): string
    {
        if ($this->awaitingOperatorSetup()) {
            return 'Incomplete — No Operator';
        }

        return $this->status->label();
    }

    public function statusBadgeClass(): string
    {
        if ($this->awaitingOperatorSetup()) {
            return 'bg-secondary';
        }

        return $this->status->badgeClass();
    }

    public function awaitingOperatorSetup(): bool
    {
        return $this->type === RegistrationType::Agent
            && ($this->operators_count ?? $this->operators()->count()) === 0
            && ! $this->isActivated();
    }

    public function hasPendingOperators(): bool
    {
        if ($this->relationLoaded('operators')) {
            return $this->operators->contains(fn (RegistrationOperator $operator) => ! $operator->isActivated());
        }

        return $this->operators()->whereNull('activated_at')->exists();
    }

    public function allOperatorsActivated(): bool
    {
        if (! $this->hasOperators()) {
            return false;
        }

        if ($this->relationLoaded('operators')) {
            return $this->operators->every(fn (RegistrationOperator $operator) => $operator->isActivated());
        }

        return ! $this->operators()->whereNull('activated_at')->exists();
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
