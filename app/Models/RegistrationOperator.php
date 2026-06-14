<?php

namespace App\Models;

use App\Enums\Sex;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RegistrationOperator extends Model
{
    protected $fillable = [
        'sales_registration_id',
        'operator_code',
        'username',
        'first_name',
        'last_name',
        'phone_number',
        'age',
        'sex',
        'created_by',
        'activated_at',
        'activated_by',
    ];

    protected function casts(): array
    {
        return [
            'sex' => Sex::class,
            'age' => 'integer',
            'activated_at' => 'datetime',
        ];
    }

    public function activator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'activated_by');
    }

    public function salesRegistration(): BelongsTo
    {
        return $this->belongsTo(SalesRegistration::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function fullName(): string
    {
        return trim("{$this->first_name} {$this->last_name}");
    }

    public function isActivated(): bool
    {
        return $this->activated_at !== null;
    }
}
