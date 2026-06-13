<?php

namespace App\Models;

use App\Enums\Gender;
use App\Enums\RecordStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class FieldRecord extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'full_name', 'phone_number', 'gender', 'address', 'category',
        'notes', 'latitude', 'longitude', 'status', 'collector_id',
        'region_id', 'zone_id', 'district_id', 'kebele_id',
        'verified_by', 'verified_at', 'verification_comment',
        'reviewer_id', 'review_claimed_at',
    ];

    protected function casts(): array
    {
        return [
            'gender' => Gender::class,
            'status' => RecordStatus::class,
            'latitude' => 'decimal:7',
            'longitude' => 'decimal:7',
            'verified_at' => 'datetime',
            'review_claimed_at' => 'datetime',
        ];
    }

    public function collector(): BelongsTo
    {
        return $this->belongsTo(User::class, 'collector_id');
    }

    public function verifier(): BelongsTo
    {
        return $this->belongsTo(User::class, 'verified_by');
    }

    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reviewer_id');
    }

    public function region(): BelongsTo
    {
        return $this->belongsTo(Region::class);
    }

    public function zone(): BelongsTo
    {
        return $this->belongsTo(Zone::class);
    }

    public function district(): BelongsTo
    {
        return $this->belongsTo(District::class);
    }

    public function kebele(): BelongsTo
    {
        return $this->belongsTo(Kebele::class);
    }

    public function attachments(): HasMany
    {
        return $this->hasMany(FieldRecordAttachment::class);
    }
}
