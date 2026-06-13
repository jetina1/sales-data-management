<?php

namespace App\Services;

use App\Exceptions\ReviewLockedException;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;

class ReviewLockService
{
    public const LOCK_MINUTES = 30;

    public function claim(Model $model, User $user): void
    {
        $model = $model->fresh();

        if ($this->isLockedByOther($model, $user)) {
            $reviewer = User::find($model->reviewer_id);
            throw new ReviewLockedException(
                $reviewer?->name,
                $reviewer
                    ? "This item is being reviewed by {$reviewer->name}."
                    : 'This item is being reviewed by another user.'
            );
        }

        $model->update([
            'reviewer_id' => $user->id,
            'review_claimed_at' => now(),
        ]);
    }

    public function release(Model $model, User $user): void
    {
        $model = $model->fresh();

        if (! $model->reviewer_id) {
            return;
        }

        if ($user->isAdmin() || $model->reviewer_id === $user->id) {
            $model->update([
                'reviewer_id' => null,
                'review_claimed_at' => null,
            ]);
        }
    }

    public function clear(Model $model): void
    {
        $model->update([
            'reviewer_id' => null,
            'review_claimed_at' => null,
        ]);
    }

    public function assertCanAct(User $user, Model $model): void
    {
        if ($user->isAdmin()) {
            return;
        }

        if ($this->isLockedByOther($model, $user)) {
            $reviewer = User::find($model->reviewer_id);
            throw new ReviewLockedException(
                $reviewer?->name,
                $reviewer
                    ? "This item is being reviewed by {$reviewer->name}."
                    : 'This item is being reviewed by another user.'
            );
        }

        if (! $model->reviewer_id || $model->reviewer_id !== $user->id || $this->isExpired($model)) {
            $this->claim($model, $user);
        }
    }

    public function isLockedByOther(Model $model, User $user): bool
    {
        if (! $model->reviewer_id || $model->reviewer_id === $user->id) {
            return false;
        }

        return ! $this->isExpired($model);
    }

    public function isExpired(Model $model): bool
    {
        if (! $model->review_claimed_at) {
            return true;
        }

        return $model->review_claimed_at->lt(now()->subMinutes(self::LOCK_MINUTES));
    }
}
