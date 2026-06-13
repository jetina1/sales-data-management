<?php

namespace App\Policies;

use App\Enums\MerchantStatus;
use App\Enums\UserRole;
use App\Models\Merchant;
use App\Models\User;

class MerchantPolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, Merchant $merchant): bool
    {
        if ($user->isFieldCollector()) {
            return $merchant->sales_rep_id === $user->id;
        }

        return true;
    }

    public function create(User $user): bool
    {
        return $user->hasRole(UserRole::Admin, UserRole::FieldCollector, UserRole::Supervisor);
    }

    public function update(User $user, Merchant $merchant): bool
    {
        if (! $merchant->isEditable()) {
            return false;
        }

        if ($user->isFieldCollector()) {
            return $merchant->sales_rep_id === $user->id;
        }

        return $user->hasRole(UserRole::Admin, UserRole::Supervisor);
    }

    public function delete(User $user, Merchant $merchant): bool
    {
        return $user->isAdmin() && $merchant->status === MerchantStatus::Draft;
    }

    public function verify(User $user, Merchant $merchant): bool
    {
        return $user->hasRole(UserRole::Admin, UserRole::Supervisor, UserRole::DataEntryOfficer);
    }

    public function submit(User $user, Merchant $merchant): bool
    {
        if ($user->isFieldCollector()) {
            return $merchant->sales_rep_id === $user->id && $merchant->isEditable();
        }

        return $user->hasRole(UserRole::Admin, UserRole::Supervisor);
    }
}
