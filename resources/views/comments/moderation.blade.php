@extends('layout')

@section('content')
    <h3 class="mb-4">Модерация комментариев</h3>

    @if (session('status'))
        <div class="alert alert-success">
            {{ session('status') }}
        </div>
    @endif

    @if ($comments->isEmpty())
        <div class="alert alert-secondary">
            Новых комментариев, ожидающих модерации, нет.
        </div>
    @else
        <table class="table align-middle">
            <thead>
                <tr>
                    <th scope="col">ID</th>
                    <th scope="col">Дата</th>
                    <th scope="col">Автор</th>
                    <th scope="col">Статья</th>
                    <th scope="col">Заголовок</th>
                    <th scope="col">Текст</th>
                    <th scope="col">Действия</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($comments as $comment)
                    <tr>
                        <th scope="row">{{ $comment->id }}</th>
                        <td>{{ $comment->created_at }}</td>
                        <td>{{ $comment->user->name ?? 'Неизвестен' }}</td>
                        <td>
                            <a href="/article/{{ $comment->article_id }}">
                                {{ $comment->article->title ?? $comment->article_id }}
                            </a>
                        </td>
                        <td>{{ $comment->title }}</td>
                        <td>{{ $comment->text }}</td>
                        <td>
                            <div class="d-flex gap-2">
                                <form action="{{ route('comment.accept', $comment->id) }}" method="post">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="btn btn-success btn-sm">Принять</button>
                                </form>
                                <form action="{{ route('comment.reject', $comment->id) }}" method="post">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm">Отклонить</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        {{ $comments->links() }}
    @endif
@endsection
