<?php

namespace App\Models;

use App\Enums\BusinessType;
use App\Enums\MerchantStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;

class Merchant extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'application_id',
        'registered_trade_name',
        'business_type',
        'business_sector_id',
        'trade_license_number',
        'trade_license_expiry',
        'tin_number',
        'msisdn',
        'alternative_phone',
        'email',
        'lawful_business_declared',
        'status',
        'sales_rep_id',
        'merchant_id',
        'registration_reference',
        'ready_for_cbe_submission',
        'cbe_submission_at',
        'verification_checklist',
        'reviewer_id', 'review_claimed_at',
    ];

    protected function casts(): array
    {
        return [
            'business_type' => BusinessType::class,
            'status' => MerchantStatus::class,
            'trade_license_expiry' => 'date',
            'lawful_business_declared' => 'boolean',
            'ready_for_cbe_submission' => 'boolean',
            'cbe_submission_at' => 'datetime',
            'verification_checklist' => 'array',
            'review_claimed_at' => 'datetime',
        ];
    }

    public function salesRep(): BelongsTo
    {
        return $this->belongsTo(User::class, 'sales_rep_id');
    }

    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reviewer_id');
    }

    public function businessSector(): BelongsTo
    {
        return $this->belongsTo(BusinessSector::class);
    }

    public function address(): HasOne
    {
        return $this->hasOne(MerchantAddress::class);
    }

    public function bankAccount(): HasOne
    {
        return $this->hasOne(MerchantBankAccount::class);
    }

    public function operator(): HasOne
    {
        return $this->hasOne(MerchantOperator::class);
    }

    public function documents(): HasMany
    {
        return $this->hasMany(MerchantDocument::class);
    }

    public function statusHistory(): HasMany
    {
        return $this->hasMany(ApplicationStatus::class)->latest();
    }

    public function comments(): HasMany
    {
        return $this->hasMany(ApplicationComment::class)->latest();
    }

    public function isEditable(): bool
    {
        return in_array($this->status, [MerchantStatus::Draft, MerchantStatus::Rejected], true);
    }

    public function requiresCompanyDocuments(): bool
    {
        return $this->business_type?->requiresCompanyDocuments() ?? false;
    }

    public function defaultVerificationChecklist(): array
    {
        return [
            'trade_license_valid' => false,
            'tin_certificate_verified' => false,
            'id_verified' => false,
            'passport_photos_attached' => false,
            'bank_account_verified' => false,
            'additional_company_documents_verified' => false,
        ];
    }
}
