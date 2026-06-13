<?php

namespace App\Enums;

enum MerchantDocumentType: string
{
    case TradeLicense = 'trade_license';
    case TinCertificate = 'tin_certificate';
    case IdentificationCard = 'identification_card';
    case MemorandumOfAssociation = 'memorandum_of_association';
    case ArticlesOfAssociation = 'articles_of_association';
    case BoardResolution = 'board_resolution';
    case PassportPhoto1 = 'passport_photo_1';
    case PassportPhoto2 = 'passport_photo_2';
    case BankAccountProof = 'bank_account_proof';
    case OfficialRequestLetter = 'official_request_letter';

    public function label(): string
    {
        return match ($this) {
            self::TradeLicense => 'Renewed Trade License',
            self::TinCertificate => 'TIN Certificate',
            self::IdentificationCard => 'Authorized Operator ID Card',
            self::MemorandumOfAssociation => 'Memorandum of Association',
            self::ArticlesOfAssociation => 'Articles of Association',
            self::BoardResolution => 'Board Resolution',
            self::PassportPhoto1 => 'Passport Photo 1',
            self::PassportPhoto2 => 'Passport Photo 2',
            self::BankAccountProof => 'CBE Bank Account Proof',
            self::OfficialRequestLetter => 'Official Request Letter',
        };
    }

    /** Required for every merchant registration (field collector). */
    public static function mandatoryTypes(): array
    {
        return [
            self::TradeLicense,
            self::TinCertificate,
            self::IdentificationCard,
        ];
    }

    /** Required when business type is partnership, share company, or NGO. */
    public static function companyTypes(): array
    {
        return [
            self::MemorandumOfAssociation,
            self::ArticlesOfAssociation,
            self::BoardResolution,
        ];
    }

    public static function optionalTypes(): array
    {
        return [
            self::PassportPhoto1,
            self::PassportPhoto2,
            self::BankAccountProof,
            self::OfficialRequestLetter,
        ];
    }

    public static function requiredForBusinessType(BusinessType $businessType): array
    {
        $types = self::mandatoryTypes();

        if ($businessType->requiresCompanyDocuments()) {
            $types = array_merge($types, self::companyTypes());
        }

        return $types;
    }
}
