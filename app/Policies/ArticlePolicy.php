<?php

namespace App\Policies;

use App\Models\Article;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class ArticlePolicy
{
    public function viewAny(?User $user): Response
    {
        return Response::allow();
    }

    public function view(?User $user, Article $article): Response
    {
        if ($user?->isModerator()) {
            return Response::allow();
        }

        return $article->is_published
            ? Response::allow()
            : Response::denyAsNotFound();
    }

    public function create(User $user): Response
    {
        return Response::deny('Создавать статьи может только модератор.');
    }

    public function update(User $user, Article $article): Response
    {
        return Response::deny('Редактировать статьи может только модератор.');
    }

    public function delete(User $user, Article $article): Response
    {
        return Response::deny('Удалять статьи может только модератор.');
    }

    public function restore(User $user, Article $article): Response
    {
        return Response::deny('Восстанавливать статьи может только модератор.');
    }

    public function forceDelete(User $user, Article $article): Response
    {
        return Response::deny('Окончательно удалять статьи может только модератор.');
    }
}
