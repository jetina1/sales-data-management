<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ImportBatch extends Model
{
    protected $fillable = [
        'user_id', 'file_name', 'file_type', 'total_rows',
        'success_count', 'failed_count', 'duplicate_count',
        'failed_rows', 'status',
    ];

    protected function casts(): array
    {
        return ['failed_rows' => 'array'];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
