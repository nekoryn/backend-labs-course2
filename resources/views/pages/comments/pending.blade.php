<!DOCTYPE html>
<html lang="ru" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Модерация комментариев — Fresh News</title>
    @vite('resources/css/app.css')
</head>
<body class="flex min-h-screen flex-col bg-base-100 text-base-content">
    <x-header></x-header>

    <main class="mx-auto w-full max-w-4xl flex-1 px-4 py-8 sm:px-6 sm:py-10">
        <div class="mb-6">
            <h1 class="text-2xl font-bold tracking-tight sm:text-3xl">Модерация комментариев</h1>
            <p class="mt-1 text-sm text-base-content/60 sm:text-base">Новые комментарии, ожидающие проверки</p>
        </div>

        @if (session('success'))
            <div class="mb-6 rounded-xl border border-success/25 bg-success/10 p-4 text-sm text-success">
                {{ session('success') }}
            </div>
        @endif

        <div class="space-y-4">
            @forelse ($comments as $comment)
                <article class="rounded-2xl border border-base-content/10 bg-base-200 p-5 sm:p-6">
                    <div class="mb-4">
                        <a href="{{ route('articles.show', $comment->article) }}" class="text-sm font-medium text-primary hover:underline">
                            {{ $comment->article->title }}
                        </a>
                        <p class="mt-1 text-xs text-base-content/50">
                            {{ $comment->author?->name ?? 'Автор неизвестен' }} · {{ $comment->created_at->format('d.m.Y H:i') }}
                        </p>
                    </div>

                    <p class="text-sm leading-relaxed break-words whitespace-pre-wrap text-base-content/85 sm:text-base">{{ $comment->content }}</p>

                    <div class="mt-4 flex flex-wrap items-center gap-2.5 border-t border-base-content/10 pt-4">
                        <form action="{{ route('comments.moderation.approve', $comment) }}" method="POST">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="rounded-xl bg-success px-4 py-2 text-xs font-semibold text-success-content transition-colors hover:bg-success/90">
                                Принять
                            </button>
                        </form>
                        <form action="{{ route('comments.moderation.reject', $comment) }}" method="POST" onsubmit="return confirm('Точно отклонить этот комментарий?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="rounded-xl bg-error/10 px-4 py-2 text-xs font-medium text-error transition-colors hover:bg-error hover:text-error-content">
                                Отклонить
                            </button>
                        </form>
                    </div>
                </article>
            @empty
                <p class="rounded-2xl border border-base-content/10 bg-base-200 py-12 text-center text-base-content/60">Комментариев, ожидающих модерации, нет.</p>
            @endforelse
        </div>

        <div class="mt-8">
            {{ $comments->links() }}
        </div>
    </main>

    <x-footer></x-footer>
</body>
</html>
