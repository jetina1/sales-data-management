<?php

namespace App\Policies;

use App\Enums\DataEntryQueueStatus;
use App\Enums\SalesRegistrationStatus;
use App\Enums\UserRole;
use App\Models\SalesRegistration;
use App\Models\User;

class SalesRegistrationPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasRole(
            UserRole::Admin,
            UserRole::Supervisor,
            UserRole::FieldCollector,
            UserRole::DataEntryOfficer,
        );
    }

    public function view(User $user, SalesRegistration $registration): bool
    {
        if ($user->hasRole(UserRole::Admin, UserRole::Supervisor, UserRole::DataEntryOfficer)) {
            return true;
        }

        return $user->isFieldCollector() && $registration->sales_rep_id === $user->id;
    }

    public function create(User $user): bool
    {
        return $user->hasRole(
            UserRole::Admin,
            UserRole::Supervisor,
            UserRole::FieldCollector,
            UserRole::DataEntryOfficer,
        );
    }

    public function update(User $user, SalesRegistration $registration): bool
    {
        if (! $registration->isEditableBySales()) {
            return false;
        }

        if ($user->hasRole(UserRole::Admin, UserRole::Supervisor)) {
            return true;
        }

        if ($user->isFieldCollector() || $user->isDataEntryOfficer()) {
            return $registration->sales_rep_id === $user->id;
        }

        return false;
    }

    public function delete(User $user, SalesRegistration $registration): bool
    {
        return $this->update($user, $registration);
    }

    public function manageOperators(User $user): bool
    {
        return $user->isAdmin() || $user->isDataEntryOfficer();
    }

    public function createOperator(User $user, SalesRegistration $registration): bool
    {
        if (! $this->hasSubmittedQueueItem($registration)) {
            return false;
        }

        if ($user->isAdmin()) {
            return true;
        }

        if ($user->isDataEntryOfficer()) {
            return $registration->queueItem?->assigned_to === $user->id;
        }

        return false;
    }

    public function viewOperators(User $user, SalesRegistration $registration): bool
    {
        return $this->createOperator($user, $registration);
    }

    protected function hasSubmittedQueueItem(SalesRegistration $registration): bool
    {
        $queueItem = $registration->queueItem;

        return $queueItem !== null
            && $queueItem->status === DataEntryQueueStatus::Submitted;
    }
}
