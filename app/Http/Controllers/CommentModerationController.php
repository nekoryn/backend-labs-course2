<?php

namespace App\Http\Controllers;

use App\Models\Comment;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Gate;

class CommentModerationController extends Controller
{
    public function index(): View
    {
        Gate::authorize('moderate-comments');

        $comments = Comment::pending()
            ->with(['article', 'author'])
            ->oldest()
            ->paginate(15);

        return view('pages.comments.pending', compact('comments'));
    }

    public function approve(Comment $comment): RedirectResponse
    {
        Gate::authorize('moderate-comments');

        $comment->update(['is_approved' => true]);

        return redirect()
            ->route('comments.moderation.index')
            ->with('success', 'Комментарий одобрен и опубликован.');
    }

    public function reject(Comment $comment): RedirectResponse
    {
        Gate::authorize('moderate-comments');

        $comment->delete();

        return redirect()
            ->route('comments.moderation.index')
            ->with('success', 'Комментарий отклонён и удалён.');
    }
}
