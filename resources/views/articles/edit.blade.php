@extends('layout')

@section('content')
    <form action="/article/{{ $article->id }}" method="post">
        @csrf
        @method('PUT')
        <div class="mb-3">
            <label for="inputDate" class="form-label">Date public</label>
            <input name="datePublic" type="date" class="form-control" id="inputDate" value="{{ $article->datePublic }}">
        </div>
        <div class="mb-3">
            <label for="inputTitle" class="form-label">Title</label>
            <input name="title" type="text" class="form-control" id="inputTitle" value="{{ $article->title }}">
        </div>
        <div class="mb-3">
            <label for="inputShortDesc" class="form-label">Short description</label>
            <input name="shortDesc" type="text" class="form-control" id="inputShortDesc" value="{{ $article->shortDesc }}">
        </div>
        <div class="mb-3">
            <label for="inputDesc" class="form-label">Description</label>
            <textarea name="desc" class="form-control" id="inputDesc">{{ $article->desc }}</textarea>
        </div>
        <button type="submit" class="btn btn-primary">Submit</button>
    </form>
@endsection
