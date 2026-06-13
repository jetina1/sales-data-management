<?php

namespace App\Enums;

enum BusinessType: string
{
    case SoleProprietorship = 'sole_proprietorship';
    case Partnership = 'partnership';
    case ShareCompany = 'share_company';
    case Ngo = 'ngo';
    case Cooperative = 'cooperative';
    case Other = 'other';

    public function label(): string
    {
        return match ($this) {
            self::SoleProprietorship => 'Sole Proprietorship',
            self::Partnership => 'Partnership',
            self::ShareCompany => 'Share Company',
            self::Ngo => 'NGO',
            self::Cooperative => 'Cooperative',
            self::Other => 'Other',
        };
    }

    public function requiresCompanyDocuments(): bool
    {
        return in_array($this, [self::ShareCompany, self::Partnership, self::Ngo], true);
    }
}
