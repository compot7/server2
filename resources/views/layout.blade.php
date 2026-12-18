<!doctype html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>News</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="{{ asset('js/app.js') }}" defer></script>
</head>
<body class="d-flex flex-column min-vh-100">
    <header>
        <nav class="navbar navbar-expand-lg navbar-light bg-light mb-4">
            <div class="container">
                <a class="navbar-brand" href="/">News</a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="navbarNav">
                    <ul class="navbar-nav me-auto">
                        <li class="nav-item">
                            <a class="nav-link" href="/about">О нас</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="/contacts">Контакты</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="/article">Articles</a>
                        </li>
                        @can('create', App\Models\Article::class)
                            <li class="nav-item">
                                <a class="nav-link" href="/article/create">Create article</a>
                            </li>
                        @endcan
                        @can('moderate-comments')
                            <li class="nav-item">
                                <a class="nav-link" href="/comment/moderation">Модерация комментариев</a>
                            </li>
                        @endcan
                    </ul>
                    <ul class="navbar-nav ms-auto">
                        @guest
                            <li class="nav-item">
                                <a class="nav-link" href="/auth/signup">SignUp</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="/auth/login">SignIn</a>
                            </li>
                        @endguest

                        @auth
                            <li class="nav-item dropdown">
                                <a class="nav-link dropdown-toggle" href="#" id="notificationsDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                    Уведомления <span class="badge bg-primary">{{ Auth::user()->unreadNotifications->count() }}</span>
                                </a>
                                <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="notificationsDropdown">
                                    @forelse (Auth::user()->unreadNotifications as $notification)
                                        <li>
                                            <a class="dropdown-item" href="{{ route('article.show', ['article' => $notification->data['article_id'], 'notify' => $notification->id]) }}">
                                                {{ $notification->data['title'] }}
                                            </a>
                                        </li>
                                    @empty
                                        <li>
                                            <span class="dropdown-item text-muted">Новых уведомлений нет</span>
                                        </li>
                                    @endforelse
                                </ul>
                            </li>
                            <li class="nav-item">
                                <span class="nav-link text-muted">{{ Auth::user()->name }} ({{ Auth::user()->role->name ?? 'reader' }})</span>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="/auth/logout">LogOut</a>
                            </li>
                        @endauth
                    </ul>
                </div>
            </div>
        </nav>
    </header>

    <main class="flex-grow-1">
        <div class="container">
            <div id="app"></div>
            @yield('content')
        </div>
    </main>

    <footer class="bg-light text-center py-3 mt-4 border-top">
        <div class="container">
            <p class="mb-0 text-muted">Клюбин Никита, группа 251-3210</p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
