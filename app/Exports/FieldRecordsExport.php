<?php

namespace App\Exports;

use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class FieldRecordsExport implements FromCollection, WithHeadings, WithMapping
{
    public function __construct(protected Collection $records) {}

    public function collection(): Collection
    {
        return $this->records;
    }

    public function headings(): array
    {
        return [
            'ID', 'Full Name', 'Phone', 'Gender', 'Address', 'Category',
            'Status', 'Region', 'Zone', 'District', 'Collector',
            'Notes', 'Latitude', 'Longitude', 'Verified At', 'Created At',
        ];
    }

    public function map($record): array
    {
        return [
            $record->id,
            $record->full_name,
            $record->phone_number,
            $record->gender?->label() ?? $record->gender,
            $record->address,
            $record->category,
            $record->status?->label() ?? $record->status,
            $record->region?->name,
            $record->zone?->name,
            $record->district?->name,
            $record->collector?->name,
            $record->notes,
            $record->latitude,
            $record->longitude,
            $record->verified_at?->format('Y-m-d H:i'),
            $record->created_at?->format('Y-m-d H:i'),
        ];
    }
}
