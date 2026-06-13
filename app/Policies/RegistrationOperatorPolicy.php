<?php

namespace App\Policies;

use App\Models\RegistrationOperator;
use App\Models\User;

class RegistrationOperatorPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->isAdmin() || $user->isDataEntryOfficer();
    }

    public function delete(User $user, RegistrationOperator $operator): bool
    {
        return $user->isAdmin();
    }
}
