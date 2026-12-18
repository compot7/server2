@extends('layout')

@section('content')
    <table class="table">
        <thead>
            <tr>
                <th scope="col">ID</th>
                <th scope="col">Author</th>
                <th scope="col">Article</th>
                <th scope="col">Title</th>
                <th scope="col">Text</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($comments as $comment)
                <tr>
                    <th scope="row">{{ $comment->id }}</th>
                    <td>{{ $comment->user->name ?? 'Неизвестен' }}</td>
                    <td><a href="/article/{{ $comment->article_id }}">{{ $comment->article->title ?? $comment->article_id }}</a></td>
                    <td>{{ $comment->title }}</td>
                    <td>{{ $comment->text }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
    {{ $comments->links() }}
@endsection
