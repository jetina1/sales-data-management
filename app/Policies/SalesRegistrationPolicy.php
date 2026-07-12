<?php

namespace App\Policies;

use App\Enums\DataEntryQueueStatus;
use App\Enums\RegistrationType;
use App\Enums\SalesRegistrationStatus;
use App\Enums\UserRole;
use App\Models\RegistrationOperator;
use App\Models\SalesRegistration;
use App\Models\User;

class SalesRegistrationPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasRole(
            UserRole::Admin,
            UserRole::Supervisor,
            UserRole::SalesManager,
            UserRole::Distributor,
            UserRole::FieldCollector,
        );
    }

    public function view(User $user, SalesRegistration $registration): bool
    {
        if ($user->hasRole(UserRole::Admin, UserRole::Supervisor, UserRole::DataEntryOfficer)) {
            return true;
        }

        if ($user->isAreaScopedManager()) {
            $registration->loadMissing('salesRep');

            return $registration->salesRep !== null
                && $user->managesSalesRep($registration->salesRep);
        }

        return $user->isFieldCollector() && $registration->sales_rep_id === $user->id;
    }

    public function markInvalid(User $user, SalesRegistration $registration): bool
    {
        if (! $user->isAreaScopedManager()) {
            return false;
        }

        $registration->loadMissing('salesRep');

        if ($registration->salesRep === null || ! $user->managesSalesRep($registration->salesRep)) {
            return false;
        }

        return $registration->canBeMarkedInvalidByManager();
    }

    public function create(User $user): bool
    {
        return $user->hasRole(
            UserRole::Admin,
            UserRole::Supervisor,
            UserRole::Distributor,
            UserRole::FieldCollector,
        );
    }

    public function update(User $user, SalesRegistration $registration): bool
    {
        if ($user->hasRole(UserRole::Admin, UserRole::Supervisor)) {
            return true;
        }

        if (! $registration->isEditableBySales()) {
            return false;
        }

        if ($user->isFieldCollector()) {
            return $registration->sales_rep_id === $user->id;
        }

        return false;
    }

    public function delete(User $user, SalesRegistration $registration): bool
    {
        if ($user->isAdmin()) {
            return true;
        }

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

    public function activateOperator(User $user, SalesRegistration $registration, RegistrationOperator $operator): bool
    {
        if ($operator->sales_registration_id !== $registration->id) {
            return false;
        }

        if ($registration->type !== RegistrationType::Agent) {
            return false;
        }

        if ($operator->isActivated()) {
            return false;
        }

        if ($user->isAdmin()) {
            return true;
        }

        return $user->isFieldCollector() && $registration->sales_rep_id === $user->id;
    }

    protected function hasSubmittedQueueItem(SalesRegistration $registration): bool
    {
        $queueItem = $registration->queueItem;

        return $queueItem !== null
            && $queueItem->status === DataEntryQueueStatus::Submitted;
    }
}
