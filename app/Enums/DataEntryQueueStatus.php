<?php

namespace App\Enums;

enum DataEntryQueueStatus: string
{
    case Todo = 'todo';
    case Doing = 'doing';
    case Submitted = 'submitted';
    case Invalid = 'invalid';

    public function label(): string
    {
        return match ($this) {
            self::Todo => 'To Do',
            self::Doing => 'In Progress',
            self::Submitted => 'Submitted',
            self::Invalid => 'Invalid',
        };
    }

    public function badgeClass(): string
    {
        return match ($this) {
            self::Todo => 'bg-secondary',
            self::Doing => 'bg-warning text-dark',
            self::Submitted => 'bg-success',
            self::Invalid => 'bg-danger',
        };
    }
}
