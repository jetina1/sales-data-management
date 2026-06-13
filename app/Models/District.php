<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class District extends Model
{
    use HasFactory;

    protected $fillable = ['zone_id', 'name', 'code', 'is_active'];

    protected function casts(): array
    {
        return ['is_active' => 'boolean'];
    }

    public function zone(): BelongsTo
    {
        return $this->belongsTo(Zone::class);
    }

    public function kebeles(): HasMany
    {
        return $this->hasMany(Kebele::class);
    }

    public function fieldRecords(): HasMany
    {
        return $this->hasMany(FieldRecord::class);
    }

    public function documents(): HasMany
    {
        return $this->hasMany(Document::class);
    }
}
