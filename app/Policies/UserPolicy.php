<?php

namespace App\Policies;

use App\Enums\UserRole;
use App\Models\User;

class UserPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasRole(UserRole::Admin, UserRole::Supervisor, UserRole::SalesManager, UserRole::Distributor);
    }

    public function view(User $user, User $model): bool
    {
        if ($user->id === $model->id) {
            return true;
        }

        if ($user->hasRole(UserRole::Admin, UserRole::Supervisor)) {
            return true;
        }

        if ($user->isAreaScopedManager()) {
            return $user->managesUser($model);
        }

        return false;
    }

    public function create(User $user): bool
    {
        return $user->isAdmin() || $user->isAreaScopedManager();
    }

    public function update(User $user, User $model): bool
    {
        if ($model->isFieldCollector() || $model->isSalesManager()) {
            return $user->isAdmin() || $user->isAreaScopedManager();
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
