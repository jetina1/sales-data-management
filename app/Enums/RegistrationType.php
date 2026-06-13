<?php

namespace App\Enums;

enum RegistrationType: string
{
    case Agent = 'agent';
    case Merchant = 'merchant';

    public function label(): string
    {
        return match ($this) {
            self::Agent => 'Agent',
            self::Merchant => 'Merchant',
        };
    }
}
