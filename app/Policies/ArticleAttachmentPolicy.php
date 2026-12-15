<?php

namespace App\Policies;

use App\Enums\UserRole;
use App\Models\ArticleAttachment;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class ArticleAttachmentPolicy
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
    public function view(User $user, ArticleAttachment $articleAttachment): bool
    {
        return true;
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return true;
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, ArticleAttachment $articleAttachment): bool
    {
        return true;
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, ArticleAttachment $articleAttachment): bool
    {
        if ($user->hasRole([UserRole::ADMIN, UserRole::EDITOR])) {
            return true;
        }

        if ($user->hasRole(UserRole::AUTHOR)) {
            return $user->id == $articleAttachment->article->user_id;
        }

        return false;
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, ArticleAttachment $articleAttachment): bool
    {
        return $this->delete($user, $articleAttachment);
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, ArticleAttachment $articleAttachment): bool
    {
        return $this->delete($user, $articleAttachment);
    }
}
