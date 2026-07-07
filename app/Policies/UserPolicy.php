<?php

namespace App\Policies;

use App\Enums\UserRole;
use App\Models\User;

class UserPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasRole(UserRole::Admin, UserRole::Supervisor, UserRole::SalesManager);
    }

    public function view(User $user, User $model): bool
    {
        if ($user->id === $model->id) {
            return true;
        }

        if ($user->hasRole(UserRole::Admin, UserRole::Supervisor)) {
            return true;
        }

        if ($user->isSalesManager()) {
            // SalesManager can only view employees in their area
            return $model->isFieldCollector() && $user->managesSalesRep($model);
        }

        return false;
    }

    public function create(User $user): bool
    {
        return $user->isAdmin() || $user->isSalesManager();
    }

    public function update(User $user, User $model): bool
    {
        if ($model->isFieldCollector()) {
            return $user->isAdmin() || $user->isSalesManager();
        }

        if ($user->isAdmin()) {
            return true;
        }

        return $user->id === $model->id;
    }

    public function delete(User $user, User $model): bool
    {
        return $user->isAdmin() && $user->id !== $model->id;
    }
}
