<?php

namespace App\Policies;

use App\Enums\UserRole;
use App\Models\Task;
use App\Models\User;

class TaskPolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, Task $task): bool
    {
        return $user->hasRole(UserRole::Admin, UserRole::Supervisor)
            || $task->assigned_to === $user->id
            || $task->assigned_by === $user->id;
    }

    public function create(User $user): bool
    {
        return $user->hasRole(UserRole::Admin, UserRole::Supervisor);
    }

    public function update(User $user, Task $task): bool
    {
        return $user->isAdmin()
            || ($user->isSupervisor() && $task->assigned_by === $user->id)
            || $task->assigned_to === $user->id;
    }

    public function delete(User $user, Task $task): bool
    {
        return $user->isAdmin();
    }
}
