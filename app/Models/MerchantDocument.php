<?php

namespace App\Models;

use App\Enums\MerchantDocumentType;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

class MerchantDocument extends Model
{
    protected $fillable = [
        'merchant_id', 'document_type', 'file_name',
        'file_path', 'mime_type', 'file_size',
    ];

    protected function casts(): array
    {
        return ['document_type' => MerchantDocumentType::class];
    }

    public function merchant(): BelongsTo
    {
        return $this->belongsTo(Merchant::class);
    }

    public function url(): string
    {
        return Storage::disk('public')->url($this->file_path);
    }
}
