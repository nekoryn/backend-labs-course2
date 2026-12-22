<?php

namespace App\Http\Controllers\API;

use App\Events\NewArticleEvent;
use App\Http\Controllers\Controller;
use App\Jobs\VeryLongJob;
use App\Models\Article;
use App\Models\User;
use App\Notifications\NewArticleNotification;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Notification;

class ArticleController extends Controller
{
    public function index(): Response
    {
        Gate::authorize('viewAny', Article::class);

        $page = request()->integer('page', 1);
        $articles = Cache::remember("articles_page_{$page}", 3600, fn () => Article::latest()->paginate(5));
        $articles->withPath(request()->url())->withQueryString();

        return response(compact('articles'));
    }

    public function create(): Response
    {
        Gate::authorize('create', Article::class);

        return response([]);
    }

    public function store(Request $request): Response
    {
        Gate::authorize('create', Article::class);

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
        ]);

        $article = Article::create([
            'title' => $validated['title'],
            'content' => $validated['content'],
            'is_published' => $request->has('is_published'),
        ]);

        VeryLongJob::dispatch($article);
        NewArticleEvent::dispatch($article);

        $readers = User::where('id', '!=', $request->user()->id)->get();
        Notification::send($readers, new NewArticleNotification($article));

        for ($page = 1; $page <= 100; $page++) {
            Cache::forget("articles_page_{$page}");
        }

        return response(['success' => 'Статья успешно создана!']);
    }

    public function show(Article $article): Response
    {
        Gate::authorize('view', $article);

        $article = Cache::rememberForever("article_{$article->id}", fn () => Article::with('comments')->findOrFail($article->id));

        return response(compact('article'));
    }

    public function edit(Article $article): Response
    {
        Gate::authorize('update', $article);

        return response(compact('article'));
    }

    public function update(Request $request, Article $article): Response
    {
        Gate::authorize('update', $article);

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
        ]);

        $article->update([
            'title' => $validated['title'],
            'content' => $validated['content'],
            'is_published' => $request->has('is_published'),
        ]);

        Cache::flush();

        return response(['success' => 'Статья успешно обновлена!']);
    }

    public function destroy(Article $article): Response
    {
        Gate::authorize('delete', $article);

        $article->delete();

        Cache::flush();

        return response(['success' => 'Статья успешно удалена!']);
    }
}
