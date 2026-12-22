<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Comment;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class CommentController extends Controller
{
    public function index(Article $article): View
    {
        Gate::authorize('view', $article);
        Gate::authorize('viewAny', Comment::class);

        $comments = $article->comments()->approved()->with('author')->latest()->paginate(10);

        return view('pages.comments.index', compact('article', 'comments'));
    }

    public function create(Article $article): View
    {
        Gate::authorize('view', $article);
        Gate::authorize('create-comment');

        return view('pages.comments.create', compact('article'));
    }

    public function store(Request $request, Article $article): RedirectResponse
    {
        Gate::authorize('view', $article);
        Gate::authorize('create-comment');

        $validated = $request->validate([
            'content' => 'required|string',
        ]);

        $article->comments()->create([
            ...$validated,
            'user_id' => $request->user()->id,
        ]);

        return redirect()
            ->route('articles.comments.index', $article)
            ->with('success', 'Комментарий отправлен и ожидает модерации.');
    }

    public function show(Article $article, Comment $comment): View
    {
        Gate::authorize('view', $article);
        Gate::authorize('view', $comment);

        $comment->load('author');

        return view('pages.comments.show', compact('article', 'comment'));
    }

    public function edit(Article $article, Comment $comment): View
    {
        Gate::authorize('view', $article);
        Gate::authorize('update', $comment);

        return view('pages.comments.edit', compact('article', 'comment'));
    }

    public function update(Request $request, Article $article, Comment $comment): RedirectResponse
    {
        Gate::authorize('view', $article);
        Gate::authorize('update', $comment);

        $validated = $request->validate([
            'content' => 'required|string',
        ]);

        $comment->update($validated);

        return redirect()
            ->route('articles.comments.index', $article)
            ->with('success', 'Комментарий успешно обновлён!');
    }

    public function destroy(Article $article, Comment $comment): RedirectResponse
    {
        Gate::authorize('view', $article);
        Gate::authorize('delete', $comment);

        $comment->delete();

        return redirect()
            ->route('articles.comments.index', $article)
            ->with('success', 'Комментарий успешно удалён!');
    }
}
