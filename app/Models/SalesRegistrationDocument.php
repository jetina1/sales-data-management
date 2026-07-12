<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

class SalesRegistrationDocument extends Model
{
    /**
     * @property int $id
     * @property int $sales_registration_id
     * @property string $document_key
     * @property string $file_path
     * @property string $file_name
     * @property string|null $mime_type
     * @property int|null $file_size
     */
    /** @var array<string, string> */
    public const LABELS = [
        'id_front' => 'ID — Front',
        'id_back' => 'ID — Back',
        'trade_licence_page1' => 'Trade Licence — Page 1',
        'trade_licence_page2' => 'Trade Licence — Page 2',
        'contract_page1' => 'Contract — Page 1',
        'contract_page2' => 'Contract — Page 2',
        'trade_licence' => 'Trade Licence',
        'owner_id_image' => 'Owner ID',
        'contract_page5' => 'Contract — Page 5',
    ];

    protected $fillable = [
        'sales_registration_id', 'document_key',
        'file_name', 'file_path', 'mime_type', 'file_size',
    ];

    public function registration(): BelongsTo
    {
        return $this->belongsTo(SalesRegistration::class, 'sales_registration_id');
    }

    public function label(): string
    {
        return self::LABELS[$this->document_key]
            ?? str($this->document_key)->replace('_', ' ')->title()->toString();
    }

    public function previewUrl(): string
    {
        return Storage::disk('public')->url($this->file_path);
    }

    public function downloadUrl(): string
    {
        return $this->previewUrl();
    }

    public function isImage(): bool
    {
        return str_starts_with($this->mime_type ?? '', 'image/');
    }

    public function isPdf(): bool
    {
        return ($this->mime_type ?? '') === 'application/pdf';
    }

    public function isPreviewable(): bool
    {
        return $this->isImage() || $this->isPdf();
    }
}
