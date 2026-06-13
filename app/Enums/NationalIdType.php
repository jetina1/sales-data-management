<?php

namespace App\Enums;

enum NationalIdType: string
{
    case KebeleId = 'kebele_id';
    case Passport = 'passport';
    case DriverLicense = 'driver_license';

    public function label(): string
    {
        return match ($this) {
            self::KebeleId => 'Kebele ID',
            self::Passport => 'Passport',
            self::DriverLicense => 'Driver License',
        };
    }
}
