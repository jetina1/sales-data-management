<?php

namespace App\Policies;

use App\Models\Document;
use App\Models\User;

class DocumentPolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, Document $document): bool
    {
        // Scoped managers can only view documents from their area
        if ($user->isAreaScopedManager()) {
            return $document->region_id === $user->region_id
                && $document->district_id === $user->district_id;
        }

        return true;
    }

    public function create(User $user): bool
    {
        return true;
    }

    public function delete(User $user, Document $document): bool
    {
        return $user->isAdmin() || $document->uploaded_by === $user->id;
    }
}
