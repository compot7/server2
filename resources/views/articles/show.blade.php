@extends('layout')

@section('content')
    <div class="card mb-4" style="width: 38rem;">
        <div class="card-body">
            <h5 class="card-title">{{ $article->title }}</h5>
            <h6 class="card-subtitle mb-2 text-muted">{{ $article->shortDesc }}</h6>
            <p class="card-text">{{ $article->desc }}</p>
            @canany(['update', 'delete'], $article)
                <div class="btn-group" role="group" aria-label="Article actions">
                    @can('update', $article)
                        <a href="/article/{{ $article->id }}/edit" class="btn btn-link">Edit</a>
                    @endcan
                    @can('delete', $article)
                        <form action="/article/{{ $article->id }}" method="post">
                            @method('DELETE')
                            @csrf
                            <button class="btn btn-link text-danger" type="submit">Delete</button>
                        </form>
                    @endcan
                </div>
            @endcanany
        </div>
    </div>

    @if (session('status'))
        <div class="alert alert-info" style="max-width: 38rem;">
            {{ session('status') }}
        </div>
    @endif

    <h4 class="mb-3">Добавить комментарий</h4>
    <form action="/comment" method="post" class="mb-4" style="max-width: 38rem;">
        @csrf
        <input type="hidden" name="article_id" value="{{ $article->id }}">
        <div class="mb-3">
            <label for="commentTitle" class="form-label">Title</label>
            <input name="title" type="text" class="form-control" id="commentTitle" required>
        </div>
        <div class="mb-3">
            <label for="commentText" class="form-label">Text</label>
            <textarea name="text" class="form-control" id="commentText" rows="3" required></textarea>
        </div>
        <button type="submit" class="btn btn-primary">Add comment</button>
    </form>

    <h4 class="mb-3">Комментарии ({{ $comments->count() }})</h4>
    @forelse ($comments as $comment)
        <div class="card mb-3" style="max-width: 38rem;">
            <div class="card-body">
                <h6 class="card-title">{{ $comment->title }}</h6>
                <h6 class="card-subtitle mb-2 text-muted small">Автор: {{ $comment->user->name ?? 'Неизвестен' }}</h6>
                <p class="card-text">{{ $comment->text }}</p>
                @if (Gate::allows('update-comment', $comment) || Gate::allows('delete-comment', $comment))
                    <div class="btn-group" role="group" aria-label="Comment actions">
                        @can('update-comment', $comment)
                            <a href="/comment/{{ $comment->id }}/edit" class="btn btn-link btn-sm ps-0">Edit</a>
                        @endcan
                        @can('delete-comment', $comment)
                            <form action="/comment/{{ $comment->id }}" method="post">
                                @method('DELETE')
                                @csrf
                                <button class="btn btn-link btn-sm text-danger" type="submit">Delete</button>
                            </form>
                        @endcan
                    </div>
                @endif
            </div>
        </div>
    @empty
        <p class="text-muted">Комментариев пока нет.</p>
    @endforelse
@endsection
