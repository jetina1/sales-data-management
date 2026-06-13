<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class FieldRecordAttachment extends Model
{
    protected $fillable = ['field_record_id', 'file_name', 'file_path', 'mime_type', 'file_size'];

    public function fieldRecord(): BelongsTo
    {
        return $this->belongsTo(FieldRecord::class);
    }
}
