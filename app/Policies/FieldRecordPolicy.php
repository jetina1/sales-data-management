<?php

namespace App\Policies;

use App\Enums\UserRole;
use App\Models\FieldRecord;
use App\Models\User;

class FieldRecordPolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, FieldRecord $record): bool
    {
        if ($user->hasRole(UserRole::Admin, UserRole::Supervisor, UserRole::DataEntryOfficer)) {
            return true;
        }

        return $user->isFieldCollector() && $record->collector_id === $user->id;
    }

    public function create(User $user): bool
    {
        return $user->hasRole(UserRole::Admin, UserRole::FieldCollector, UserRole::Supervisor);
    }

    public function update(User $user, FieldRecord $record): bool
    {
        if ($user->hasRole(UserRole::Admin, UserRole::DataEntryOfficer)) {
            return true;
        }

        if ($user->isFieldCollector()) {
            return $record->collector_id === $user->id && in_array($record->status->value, ['pending', 'rejected']);
        }

        return false;
    }

    public function delete(User $user, FieldRecord $record): bool
    {
        return $user->isAdmin();
    }

    public function verify(User $user, FieldRecord $record): bool
    {
        return $user->hasRole(UserRole::Admin, UserRole::DataEntryOfficer);
    }

    public function approve(User $user, FieldRecord $record): bool
    {
        return $this->verify($user, $record);
    }

    public function reject(User $user, FieldRecord $record): bool
    {
        return $this->verify($user, $record);
    }
}
