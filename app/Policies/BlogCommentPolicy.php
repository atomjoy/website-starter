<?php

namespace App\Policies;

use App\Enums\Permissions\BlogPermission;
use App\Enums\Permissions\SystemPermission;
use App\Models\User;
use App\Models\Blog\BlogComment;

class BlogCommentPolicy
{
    public function create(User $user): bool
    {
        // Sprawdzamy konkretne uprawnienie domenowe modułu Blog
        return $user->hasPermissionTo(BlogPermission::ARTICLE_CREATE);
    }

    // public function update(User $user, BlogComment $comment): bool
    // {
    //     // Tutaj możesz łączyć uprawnienie z logiką biznesową (np. autor komentarza)
    //     return $user->hasPermissionTo('blog.comment.edit') || $user->id === $comment->user_id;
    // }

    // public function forceDelete(User $user, BlogComment $comment): bool
    // {
    //     // Standardowy edytor bloga nie może usuwać na stałe,
    //     // ale użytkownik z uprawnieniem systemowym (np. admin) już tak.
    //     return $user->hasPermissionTo(SystemPermission::RECORD_FORCE_DELETE);
    // }
}
