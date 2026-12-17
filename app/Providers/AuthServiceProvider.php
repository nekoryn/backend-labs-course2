<?php

namespace App\Providers;

use App\Models\Article;
use App\Models\Comment;
use App\Models\User;
use App\Policies\ArticlePolicy;
use App\Policies\CommentPolicy;
use Illuminate\Auth\Access\Response;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Gate;

class AuthServiceProvider extends ServiceProvider
{
    /**
     * @var array<class-string, class-string>
     */
    protected $policies = [
        Article::class => ArticlePolicy::class,
        Comment::class => CommentPolicy::class,
    ];

    public function boot(): void
    {
        $this->registerPolicies();

        Gate::before(function (User $user, string $ability): ?bool {
            if ($user->isModerator()) {
                return true;
            }

            return null;
        });

        Gate::define('create-comment', function (User $user): Response {
            return $user->isReader()
                ? Response::allow()
                : Response::deny('Добавлять комментарии может только пользователь с ролью читателя.');
        });

        Gate::define('moderate-comments', function (User $user): Response {
            return $user->isModerator()
                ? Response::allow()
                : Response::deny('Модерировать комментарии может только модератор.');
        });
    }
}
