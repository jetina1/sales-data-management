<?php

namespace App\Enums;

enum SalesBusinessType: string
{
    case CbeBranch = 'cbe_branch';
    case Ngo = 'ngo';
    case Other = 'other';
    case Partnership = 'partnership';
    case PrivateLimitedCompany = 'private_limited_company';
    case PublicOrganization = 'public_organization';
    case ShareCompany = 'share_company';
    case SoleProprietorship = 'sole_proprietorship';

    public function label(): string
    {
        return match ($this) {
            self::CbeBranch => 'CBE Branch',
            self::Ngo => 'NGO',
            self::Other => 'Other',
            self::Partnership => 'Partnership',
            self::PrivateLimitedCompany => 'Private Limited Company',
            self::PublicOrganization => 'Public Organization',
            self::ShareCompany => 'Share Company',
            self::SoleProprietorship => 'Sole proprietorship',
        };
    }

    public static function options(): array
    {
        return collect(self::cases())
            ->mapWithKeys(fn (self $type) => [$type->value => $type->label()])
            ->all();
    }
}
