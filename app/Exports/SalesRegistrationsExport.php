<?php

namespace App\Exports;

use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class SalesRegistrationsExport implements FromCollection, WithHeadings, WithMapping
{
    public function __construct(protected Collection $records) {}

    public function collection(): Collection
    {
        return $this->records;
    }

    public function headings(): array
    {
        return [
            'ID', 'Organization Name', 'Phone Number', 'CBE Short Code', 'CBE Account', 'Short Code',
            'Owner Name', 'Sales Person', 'Sales Phone', 'Sex', 'Region', 'District', 'Status',
            'Operator Count', 'Operators', 'Registration Date', 'Created At',
        ];
    }

    public function map($r): array
    {
        $operatorNames = $r->operators
            ? $r->operators->map(fn($operator) => trim("{$operator->first_name} {$operator->last_name}"))->filter()->join(', ')
            : '';

        return [
            $r->id,
            $r->organization_name,
            $r->phone_number,
            $r->cbe_short_code ?? '',
            $r->cbe_account_number ?? '',
            $r->parent_short_code,
            $r->owner_name,
            $r->sales_name,
            $r->sales_phone_number,
            $r->sex?->label() ?? $r->sex,
            $r->region,
            $r->district,
            $r->status?->label() ?? $r->status,
            $r->operators ? $r->operators->count() : 0,
            $operatorNames,
            $r->registration_date?->format('Y-m-d'),
            $r->created_at?->format('Y-m-d H:i'),
        ];
    }
}
