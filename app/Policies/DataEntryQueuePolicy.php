<?php

namespace App\Policies;

use App\Enums\UserRole;
use App\Models\DataEntryQueueItem;
use App\Models\User;

class DataEntryQueuePolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasRole(
            UserRole::Admin,
            UserRole::Supervisor,
            UserRole::DataEntryOfficer,
            UserRole::FieldCollector,
        );
    }

    public function view(User $user, DataEntryQueueItem $item): bool
    {
        if ($user->hasRole(UserRole::Admin, UserRole::Supervisor)) {
            return true;
        }

        if ($user->isFieldCollector()) {
            return $item->created_by === $user->id;
        }

        return $user->isDataEntryOfficer()
            && $item->assigned_to === $user->id;
    }

    public function create(User $user): bool
    {
        // Sales upload documents only through agent/merchant registration, not standalone queue items.
        return $user->hasRole(
            UserRole::Admin,
            UserRole::Supervisor,
        );
    }

    public function distribute(User $user): bool
    {
        return $user->hasRole(UserRole::Admin, UserRole::Supervisor);
    }

    public function viewTracking(User $user): bool
    {
        return $user->hasRole(UserRole::Admin, UserRole::Supervisor);
    }

    public function updateStatus(User $user, DataEntryQueueItem $item): bool
    {
        if (in_array($item->status, [
            \App\Enums\DataEntryQueueStatus::Submitted,
            \App\Enums\DataEntryQueueStatus::Invalid,
        ], true)) {
            return false;
        }

        return $user->isDataEntryOfficer()
            && $item->assigned_to === $user->id;
    }

    public function notifySales(User $user, DataEntryQueueItem $item): bool
    {
        return $user->hasRole(UserRole::Admin, UserRole::Supervisor)
            && $item->status === \App\Enums\DataEntryQueueStatus::Invalid
            && $item->sales_registration_id !== null;
    }

    public function delete(User $user, DataEntryQueueItem $item): bool
    {
        return $user->isAdmin();
    }
}
