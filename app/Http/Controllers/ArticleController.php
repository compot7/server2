<?php

namespace App\Http\Controllers;

use App\Events\NewArticleEvent;
use App\Jobs\VeryLongJob;
use App\Models\Article;
use App\Models\User;
use App\Notifications\NewArticleNotify;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Notification;

class ArticleController extends Controller
{
    public function index(Request $request)
    {
        $this->authorize('viewAny', Article::class);

        $page = (int) $request->input('page', 1);

        $articles = Cache::remember('articles_page_' . $page, 3000, function () {
            return Article::latest()->paginate(5);
        });

        return view('articles.index', ['articles' => $articles]);
    }

    public function create()
    {
        $this->authorize('create', Article::class);
        return view('articles.create');
    }

    public function store(Request $request)
    {
        $this->authorize('create', Article::class);

        $request->validate([
            'datePublic' => 'required',
            'title' => 'required',
            'desc' => 'required',
        ]);

        $article = new Article;
        $article->datePublic = $request->datePublic;
        $article->title = $request->title;
        $article->shortDesc = $request->shortDesc ?? '';
        $article->desc = $request->desc;
        $article->save();

        $totalPages = (int) ceil(Article::count() / 5) + 1;
        for ($page = 1; $page <= $totalPages; $page++) {
            Cache::forget('articles_page_' . $page);
        }

        $readers = User::where('id', '!=', Auth::id())
            ->whereHas('role', function ($query) {
                $query->where('name', 'reader');
            })
            ->get();

        Notification::send($readers, new NewArticleNotify($article));

        VeryLongJob::dispatch($article);
        NewArticleEvent::dispatch($article);

        return redirect()->route('article.index');
    }

    public function show(Request $request, Article $article)
    {
        $this->authorize('view', $article);

        if ($request->filled('notify')) {
            $notification = Auth::user()
                ->unreadNotifications()
                ->where('id', $request->notify)
                ->first();

            if ($notification) {
                $notification->markAsRead();
            }
        }

        $data = Cache::rememberForever('article_show_' . $article->id, function () use ($article) {
            $comments = $article->comments()
                ->where('accept', true)
                ->with('user')
                ->latest()
                ->get();

            return [
                'article' => $article,
                'comments' => $comments,
            ];
        });

        return view('articles.show', [
            'article' => $data['article'],
            'comments' => $data['comments'],
        ]);
    }

    public function edit(Article $article)
    {
        $this->authorize('update', $article);
        return view('articles.edit', ['article' => $article]);
    }

    public function update(Request $request, Article $article)
    {
        $this->authorize('update', $article);

        $request->validate([
            'datePublic' => 'required',
            'title' => 'required',
            'desc' => 'required',
        ]);

        $article->datePublic = $request->datePublic;
        $article->title = $request->title;
        $article->shortDesc = $request->shortDesc ?? '';
        $article->desc = $request->desc;
        $article->save();

        Cache::flush();

        return redirect()->route('article.show', ['article' => $article->id]);
    }

    public function destroy(Article $article)
    {
        $this->authorize('delete', $article);

        $article->comments()->delete();
        $article->delete();

        Cache::flush();

        return redirect()->route('article.index');
    }
}
