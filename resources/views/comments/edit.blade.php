@extends('layout')

@section('content')
    <h4 class="mb-3">Редактировать комментарий</h4>
    <form action="/comment/{{ $comment->id }}" method="post" style="max-width: 38rem;">
        @csrf
        @method('PUT')
        <div class="mb-3">
            <label for="commentTitle" class="form-label">Title</label>
            <input name="title" type="text" class="form-control" id="commentTitle" value="{{ $comment->title }}" required>
        </div>
        <div class="mb-3">
            <label for="commentText" class="form-label">Text</label>
            <textarea name="text" class="form-control" id="commentText" rows="3" required>{{ $comment->text }}</textarea>
        </div>
        <button type="submit" class="btn btn-primary">Save</button>
        <a href="/article/{{ $comment->article_id }}" class="btn btn-secondary">Cancel</a>
    </form>
@endsection
