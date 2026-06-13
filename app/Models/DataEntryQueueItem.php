<?php

namespace App\Models;

use App\Enums\DataEntryQueueStatus;
use App\Enums\RegistrationType;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Storage;

class DataEntryQueueItem extends Model
{
    use SoftDeletes;

    protected $table = 'data_entry_queue';

    protected $fillable = [
        'reference_code', 'title', 'description',
        'file_name', 'file_path', 'mime_type', 'file_size',
        'status', 'merchant_id', 'sales_registration_id', 'collector_id',
        'assigned_to', 'assigned_by', 'created_by',
        'external_reference', 'notes', 'started_at', 'submitted_at',
        'invalid_reason', 'invalidated_at', 'invalidated_by', 'sales_notified_at',
    ];

    protected function casts(): array
    {
        return [
            'status' => DataEntryQueueStatus::class,
            'started_at' => 'datetime',
            'submitted_at' => 'datetime',
            'invalidated_at' => 'datetime',
            'sales_notified_at' => 'datetime',
        ];
    }

    public function merchant(): BelongsTo
    {
        return $this->belongsTo(Merchant::class);
    }

    public function salesRegistration(): BelongsTo
    {
        return $this->belongsTo(SalesRegistration::class);
    }

    public function assignee(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }

    public function assigner(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_by');
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function collector(): BelongsTo
    {
        return $this->belongsTo(User::class, 'collector_id');
    }

    public function invalidatedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'invalidated_by');
    }

    public function scopeCollectorSubmissions($query)
    {
        return $query->whereNotNull('collector_id');
    }

    public function scopeRegistrationSubmissions($query)
    {
        return $query->whereNotNull('sales_registration_id');
    }

    public function scopeForCollector($query, int $collectorId)
    {
        return $query->where('collector_id', $collectorId);
    }

    public function scopeForOfficer($query, int $officerId)
    {
        return $query->where('assigned_to', $officerId);
    }

    public function downloadUrl(): string
    {
        return Storage::disk('public')->url($this->file_path);
    }

    /** Short code from the linked CBE registration form (agent or merchant). */
    public function registrationShortCode(): ?string
    {
        $registration = $this->salesRegistration;

        if (! $registration) {
            return null;
        }

        return $registration->type === RegistrationType::Agent
            ? $registration->parent_short_code
            : $registration->agent_code;
    }

    public function defaultSubmittedShortCode(): ?string
    {
        return $this->external_reference ?: $this->registrationShortCode();
    }
}
