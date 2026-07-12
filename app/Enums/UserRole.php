<?php

namespace App\Enums;

enum UserRole: string
{
    case Admin = 'admin';
    case Supervisor = 'supervisor';
    case Distributor = 'distributor';
    case SalesManager = 'sales_manager';
    case FieldCollector = 'field_collector';
    case DataEntryOfficer = 'data_entry_officer';

    public function label(): string
    {
        return match ($this) {
            self::Admin => 'Administrator',
            self::Supervisor => 'Supervisor',
            self::Distributor => 'Distributor',
            self::SalesManager => 'Area Sales Manager',
            self::FieldCollector => 'Sales',
            self::DataEntryOfficer => 'Data Entry Officer',
        };
    }

    public static function options(): array
    {
        return collect(self::cases())
            ->mapWithKeys(fn (self $role) => [$role->value => $role->label()])
            ->all();
    }
}
