<?php

namespace App\Http\Controllers;

use App\Models\Comment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Gate;

class CommentController extends Controller
{
    public function index()
    {
        $comments = Comment::with(['article', 'user'])->latest()->paginate(10);
        return view('comments.index', ['comments' => $comments]);
    }

    public function moderation()
    {
        Gate::authorize('moderate-comments');

        $comments = Comment::where('accept', false)
            ->with(['article', 'user'])
            ->latest()
            ->paginate(10);

        return view('comments.moderation', ['comments' => $comments]);
    }

    public function accept(Comment $comment)
    {
        Gate::authorize('moderate-comments');

        $comment->accept = true;
        $comment->save();

        Cache::forget('article_show_' . $comment->article_id);

        return redirect()
            ->route('comment.moderation')
            ->with('status', 'Комментарий принят и опубликован.');
    }

    public function reject(Comment $comment)
    {
        Gate::authorize('moderate-comments');

        $comment->delete();

        return redirect()
            ->route('comment.moderation')
            ->with('status', 'Комментарий отклонён и удалён.');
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
        $comment->user_id = Auth::id();
        $comment->accept = false;
        $comment->save();

        return redirect()
            ->route('article.show', ['article' => $request->article_id])
            ->with('status', 'Ваш комментарий добавлен и ожидает модерации.');
    }

    public function show(Comment $comment)
    {
        return redirect()->route('article.show', ['article' => $comment->article_id]);
    }

    public function edit(Comment $comment)
    {
        Gate::authorize('update-comment', $comment);
        return view('comments.edit', ['comment' => $comment]);
    }

    public function update(Request $request, Comment $comment)
    {
        Gate::authorize('update-comment', $comment);

        $request->validate([
            'title' => 'required',
            'text' => 'required',
        ]);

        $comment->title = $request->title;
        $comment->text = $request->text;
        $comment->save();

        Cache::forget('article_show_' . $comment->article_id);

        return redirect()->route('article.show', ['article' => $comment->article_id]);
    }

    public function destroy(Comment $comment)
    {
        Gate::authorize('delete-comment', $comment);

        $articleId = $comment->article_id;
        $comment->delete();

        Cache::forget('article_show_' . $articleId);

        return redirect()->route('article.show', ['article' => $articleId]);
    }
}
