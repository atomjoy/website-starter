<?php

namespace App\Policies;

use App\Enums\Roles\UserRole;
use App\Models\Deal;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class DealPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return true;
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, Deal $deal): bool
    {
        if ($user->hasRole([UserRole::ADMIN])) {
            return true;
        }

        if ($user->hasRole(UserRole::TRADER)) {
            return $user->id == $deal->user_id || $user->id == $deal->backup_user_id;
        }

        return false;
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        // Not allowed from panel
        return false;

        // if ($user->hasRole([UserRole::ADMIN, UserRole::TRADER])) {
        //     return true;
        // }

        // return false;
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, Deal $deal): bool
    {
        if ($user->hasRole([UserRole::ADMIN])) {
            return true;
        }

        if ($user->hasRole(UserRole::TRADER)) {
            return $user->id == $deal->user_id || $user->id == $deal->backup_user_id;
        }

        return false;
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, Deal $deal): bool
    {
        if ($user->hasRole([UserRole::ADMIN])) {
            return true;
        }

        return false;
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, Deal $deal): bool
    {
        return $this->delete($user, $deal);
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, Deal $deal): bool
    {
        return $this->delete($user, $deal);
    }
}
