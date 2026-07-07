<?php

namespace App\Models;

use App\Enums\NationalIdType;
use App\Enums\Sex;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MerchantOperator extends Model
{
    protected $fillable = [
        'merchant_id', 'full_name', 'position', 'national_id_type',
        'sex', 'id_number', 'date_of_birth', 'mobile_number',
    ];

    protected function casts(): array
    {
        return [
            'national_id_type' => NationalIdType::class,
            'sex' => Sex::class,
            'date_of_birth' => 'date',
        ];
    }

    public function merchant(): BelongsTo
    {
        return $this->belongsTo(Merchant::class);
    }
}
