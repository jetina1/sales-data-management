<?php

namespace App\Enums;

enum SalesRegistrationStatus: string
{
    case Draft = 'draft';
    case Submitted = 'submitted';
    case InDataEntry = 'in_data_entry';
    case Completed = 'completed';
    case ActivationPending = 'activation_pending';
    case Activated = 'activated';
    case ReturnedForCorrection = 'returned_for_correction';

    public function label(): string
    {
        return match ($this) {
            self::Draft => 'Draft',
            self::Submitted => 'Submitted',
            self::InDataEntry => 'In Data Entry',
            self::Completed => 'Data Entry Complete',
            self::ActivationPending => 'Activation Pending',
            self::Activated => 'Activated',
            self::ReturnedForCorrection => 'Needs Correction',
        };
    }

    public function badgeClass(): string
    {
        return match ($this) {
            self::Draft => 'bg-secondary',
            self::Submitted => 'bg-info',
            self::InDataEntry => 'bg-warning text-dark',
            self::Completed => 'bg-primary',
            self::ActivationPending => 'bg-warning text-dark',
            self::Activated => 'bg-success',
            self::ReturnedForCorrection => 'bg-danger',
        };
    }

    public function isDraft(): bool
    {
        return $this === self::Draft;
    }

    public function isReturnedForCorrection(): bool
    {
        return $this === self::ReturnedForCorrection;
    }
}
