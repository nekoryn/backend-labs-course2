<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Comment;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class CommentController extends Controller
{
    public function index(Article $article): View
    {
        $comments = $article->comments()->latest()->paginate(10);

        return view('pages.comments.index', compact('article', 'comments'));
    }

    public function create(Article $article): View
    {
        return view('pages.comments.create', compact('article'));
    }

    public function store(Request $request, Article $article): RedirectResponse
    {
        $validated = $request->validate([
            'content' => 'required|string',
        ]);

        $article->comments()->create($validated);

        return redirect()
            ->route('articles.comments.index', $article)
            ->with('success', 'Комментарий успешно создан!');
    }

    public function show(Article $article, Comment $comment): View
    {
        return view('pages.comments.show', compact('article', 'comment'));
    }

    public function edit(Article $article, Comment $comment): View
    {
        return view('pages.comments.edit', compact('article', 'comment'));
    }

    public function update(Request $request, Article $article, Comment $comment): RedirectResponse
    {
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
        $comment->delete();

        return redirect()
            ->route('articles.comments.index', $article)
            ->with('success', 'Комментарий успешно удалён!');
    }
}
