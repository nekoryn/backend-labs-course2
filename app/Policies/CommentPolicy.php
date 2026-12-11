<?php

namespace App\Policies;

use App\Models\Comment;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class CommentPolicy
{
    public function viewAny(?User $user): Response
    {
        return Response::allow();
    }

    public function view(?User $user, Comment $comment): Response
    {
        return Response::allow();
    }

    public function update(User $user, Comment $comment): Response
    {
        return Response::deny('Редактировать комментарии может только модератор.');
    }

    public function delete(User $user, Comment $comment): Response
    {
        return Response::deny('Удалять комментарии может только модератор.');
    }

    public function restore(User $user, Comment $comment): Response
    {
        return Response::deny('Восстанавливать комментарии может только модератор.');
    }

    public function forceDelete(User $user, Comment $comment): Response
    {
        return Response::deny('Окончательно удалять комментарии может только модератор.');
    }
}
