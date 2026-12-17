@extends('layout')

@section('content')
    <form action="/article" method="post">
        @csrf
        <div class="mb-3">
            <label for="inputDate" class="form-label">Date public</label>
            <input name="datePublic" type="date" class="form-control" id="inputDate">
        </div>
        <div class="mb-3">
            <label for="inputTitle" class="form-label">Title</label>
            <input name="title" type="text" class="form-control" id="inputTitle">
        </div>
        <div class="mb-3">
            <label for="inputShortDesc" class="form-label">Short description</label>
            <input name="shortDesc" type="text" class="form-control" id="inputShortDesc">
        </div>
        <div class="mb-3">
            <label for="inputDesc" class="form-label">Description</label>
            <textarea name="desc" class="form-control" id="inputDesc"></textarea>
        </div>
        <button type="submit" class="btn btn-primary">Submit</button>
    </form>
@endsection
