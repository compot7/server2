<?php

namespace App\Providers;

use App\Models\Article;
use App\Models\Comment;
use App\Models\User;
use App\Policies\ArticlePolicy;
use Illuminate\Auth\Access\Response;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Gate;

class AuthServiceProvider extends ServiceProvider
{
    protected $policies = [
        Article::class => ArticlePolicy::class,
    ];

    public function boot()
    {
        $this->registerPolicies();

        Gate::before(function (User $user) {
            if ($user->role && $user->role->name === 'moderator') {
                return true;
            }

            return null;
        });

        Gate::define('moderate-comments', function (User $user) {
            return $user->role && $user->role->name === 'moderator'
                ? Response::allow()
                : Response::deny('Модерировать комментарии может только модератор.');
        });

        Gate::define('update-comment', function (User $user, Comment $comment) {
            return (int) $user->id === (int) $comment->user_id
                ? Response::allow()
                : Response::deny('Редактировать комментарий может только его автор или модератор.');
        });

        Gate::define('delete-comment', function (User $user, Comment $comment) {
            return (int) $user->id === (int) $comment->user_id
                ? Response::allow()
                : Response::deny('Удалять комментарий может только его автор или модератор.');
        });
    }
}
