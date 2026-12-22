<?php

namespace App\Http\Controllers;

use App\Events\NewArticleEvent;
use App\Jobs\VeryLongJob;
use App\Models\Article;
use App\Models\User;
use App\Notifications\NewArticleNotification;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Notification;

class ArticleController extends Controller
{
    public function index(Request $request): View
    {
        Gate::authorize('viewAny', Article::class);

        $page = $request->integer('page', 1);
        $canViewDrafts = $request->user()?->isModerator() ?? false;
        $cacheKey = $this->articlesPageCacheKey($page, $canViewDrafts);

        $articles = Cache::remember($cacheKey, 3600, fn () => Article::query()
            ->when(! $canViewDrafts, fn ($query) => $query->where('is_published', true))
            ->latest()
            ->paginate(5));
        $articles->withPath($request->url())->withQueryString();

        return view('pages.articles.index', compact('articles'));
    }

    public function create(): View
    {
        Gate::authorize('create', Article::class);

        return view('pages.articles.create');
    }

    public function store(Request $request): RedirectResponse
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

        if ($article->is_published) {
            NewArticleEvent::dispatch($article);

            $readers = User::where('id', '!=', $request->user()->id)->get();
            Notification::send($readers, new NewArticleNotification($article));
        }

        $this->clearArticlesPageCache();

        return redirect()->route('articles.index')->with('success', 'Статья успешно создана!');
    }

    public function show(Article $article): View
    {
        Gate::authorize('view', $article);

        $article = Cache::rememberForever("article_{$article->id}", fn () => Article::with('comments')->findOrFail($article->id));

        return view('pages.articles.show', compact('article'));
    }

    public function edit(Article $article): View
    {
        Gate::authorize('update', $article);

        return view('pages.articles.edit', compact('article'));
    }

    public function update(Request $request, Article $article): RedirectResponse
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

        return redirect()->route('articles.index')->with('success', 'Статья успешно обновлена!');
    }

    public function destroy(Article $article): RedirectResponse
    {
        Gate::authorize('delete', $article);

        $article->delete();

        Cache::flush();

        return redirect()->route('articles.index')->with('success', 'Статья успешно удалена!');
    }

    private function articlesPageCacheKey(int $page, bool $canViewDrafts): string
    {
        $visibility = $canViewDrafts ? 'moderator' : 'public';

        return "articles_page_{$visibility}_{$page}";
    }

    private function clearArticlesPageCache(): void
    {
        for ($page = 1; $page <= 100; $page++) {
            Cache::forget($this->articlesPageCacheKey($page, false));
            Cache::forget($this->articlesPageCacheKey($page, true));
        }
    }
}
