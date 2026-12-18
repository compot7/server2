<?php

namespace App\Http\Controllers;

use App\Models\Comment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class CommentController extends Controller
{
    public function index()
    {
        $comments = Comment::latest()->paginate(10);
        return view('comments.index', ['comments' => $comments]);
    }

    public function create()
    {
        return redirect()->route('article.index');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required',
            'text' => 'required',
            'article_id' => 'required|exists:articles,id',
        ]);

        $comment = new Comment;
        $comment->title = $request->title;
        $comment->text = $request->text;
        $comment->article_id = $request->article_id;
        $comment->save();

        return redirect()->route('article.show', ['article' => $request->article_id]);
    }

    public function show(Comment $comment)
    {
        return redirect()->route('article.show', ['article' => $comment->article_id]);
    }

    public function edit(Comment $comment)
    {
        Gate::authorize('manage-comments');
        return view('comments.edit', ['comment' => $comment]);
    }

    public function update(Request $request, Comment $comment)
    {
        Gate::authorize('manage-comments');

        $request->validate([
            'title' => 'required',
            'text' => 'required',
        ]);

        $comment->title = $request->title;
        $comment->text = $request->text;
        $comment->save();

        return redirect()->route('article.show', ['article' => $comment->article_id]);
    }

    public function destroy(Comment $comment)
    {
        Gate::authorize('manage-comments');

        $articleId = $comment->article_id;
        $comment->delete();

        return redirect()->route('article.show', ['article' => $articleId]);
    }
}
