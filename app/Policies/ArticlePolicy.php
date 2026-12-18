<?php

namespace App\Policies;

use App\Models\Article;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;
use Illuminate\Auth\Access\Response;

class ArticlePolicy
{
    use HandlesAuthorization;

    public function viewAny(User $user)
    {
        return Response::allow();
    }

    public function view(User $user, Article $article)
    {
        return Response::allow();
    }

    public function create(User $user)
    {
        return $user->role && $user->role->name === 'moderator'
            ? Response::allow()
            : Response::deny('Создавать статьи может только модератор.');
    }

    public function update(User $user, Article $article)
    {
        return $user->role && $user->role->name === 'moderator'
            ? Response::allow()
            : Response::deny('Редактировать статьи может только модератор.');
    }

    public function delete(User $user, Article $article)
    {
        return $user->role && $user->role->name === 'moderator'
            ? Response::allow()
            : Response::deny('Удалять статьи может только модератор.');
    }
}
