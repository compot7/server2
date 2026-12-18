<?php

namespace App\Providers;

use App\Models\Article;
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

        Gate::define('manage-comments', function (User $user) {
            return $user->role && $user->role->name === 'moderator'
                ? Response::allow()
                : Response::deny('Редактировать и удалять комментарии может только модератор.');
        });
    }
}
