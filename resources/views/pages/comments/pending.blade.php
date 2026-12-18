<!DOCTYPE html>
<html lang="ru" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Модерация комментариев — Fresh News</title>
    @vite('resources/css/app.css')
</head>
<body class="h-full flex flex-col min-h-screen bg-base-100 text-base-content">
    <x-header></x-header>

    <main class="flex-1 p-4 sm:p-8 max-w-4xl mx-auto w-full">
        <div class="mb-6">
            <h1 class="text-2xl sm:text-3xl font-bold tracking-tight">Модерация комментариев</h1>
            <p class="text-base-content/70 mt-1">Новые комментарии, ожидающие проверки</p>
        </div>

        @if (session('success'))
            <div class="mb-6 p-4 rounded-xl bg-success/10 border border-success/25 text-success text-sm">
                {{ session('success') }}
            </div>
        @endif

        <div class="space-y-4">
            @forelse ($comments as $comment)
                <article class="bg-base-300 p-5 rounded-2xl shadow-lg border border-base-300/50">
                    <div class="mb-4">
                        <a href="{{ route('articles.show', $comment->article) }}" class="text-sm font-medium text-primary hover:underline">
                            {{ $comment->article->title }}
                        </a>
                        <p class="text-xs text-base-content/50 mt-1">
                            {{ $comment->author?->name ?? 'Автор неизвестен' }} · {{ $comment->created_at->format('d.m.Y H:i') }}
                        </p>
                    </div>

                    <p class="text-base-content/80 text-sm sm:text-base whitespace-pre-wrap">{{ $comment->content }}</p>

                    <div class="flex flex-wrap items-center gap-2 mt-4 pt-3 border-t border-base-content/10">
                        <form action="{{ route('comments.moderation.approve', $comment) }}" method="POST">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="px-4 py-2 rounded-xl bg-success/15 text-success hover:bg-success hover:text-success-content text-xs font-medium transition-all">
                                Принять
                            </button>
                        </form>
                        <form action="{{ route('comments.moderation.reject', $comment) }}" method="POST" onsubmit="return confirm('Точно отклонить этот комментарий?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="px-4 py-2 rounded-xl bg-error/10 hover:bg-error hover:text-error-content text-error text-xs font-medium transition-all">
                                Отклонить
                            </button>
                        </form>
                    </div>
                </article>
            @empty
                <p class="text-base-content/70 text-center py-8">Комментариев, ожидающих модерации, нет.</p>
            @endforelse
        </div>

        <div class="mt-6">
            {{ $comments->links() }}
        </div>
    </main>

    <x-footer></x-footer>
</body>
</html>
