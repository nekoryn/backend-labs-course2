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
        return $comment->is_approved
            ? Response::allow()
            : Response::denyAsNotFound();
    }

    public function update(User $user, Comment $comment): Response
    {
        return $user->id === $comment->user_id
            ? Response::allow()
            : Response::deny('Редактировать комментарий может только его автор или модератор.');
    }

    public function delete(User $user, Comment $comment): Response
    {
        return $user->id === $comment->user_id
            ? Response::allow()
            : Response::deny('Удалить комментарий может только его автор или модератор.');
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
