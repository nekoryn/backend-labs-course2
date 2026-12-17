<!DOCTYPE html>
<html lang="ru" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Комментарии — Fresh News</title>
    @vite('resources/css/app.css')
</head>
<body class="h-full flex flex-col min-h-screen bg-base-100 text-base-content">
    <x-header></x-header>

    <main class="flex-1 p-4 sm:p-8 max-w-4xl mx-auto w-full">
        <a href="{{ route('articles.index') }}" class="inline-block mb-4 text-sm text-primary hover:underline">
            ← К списку статей
        </a>

        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-6">
            <div>
                <h1 class="text-2xl sm:text-3xl font-bold tracking-tight">Комментарии</h1>
                <p class="text-base-content/70 mt-1">{{ $article->title }}</p>
            </div>
            @can('create-comment')
                <a href="{{ route('articles.comments.create', $article) }}" class="px-4 py-2 rounded-xl bg-primary text-primary-content hover:opacity-90 font-medium text-sm transition-all shadow-md">
                    + Добавить комментарий
                </a>
            @endcan
        </div>

        @if (session('success'))
            <div class="mb-6 p-4 rounded-xl bg-success/10 border border-success/25 text-success text-sm">
                {{ session('success') }}
            </div>
        @endif

        <div class="space-y-4">
            @forelse ($comments as $comment)
                <article class="bg-base-300 p-5 rounded-2xl shadow-lg border border-base-300/50">
                    <p class="text-base-content/80 text-sm sm:text-base whitespace-pre-wrap">{{ $comment->content }}</p>

                    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-3 mt-4 pt-3 border-t border-base-content/10">
                        <div class="text-xs text-base-content/50">
                            <p class="font-medium text-base-content/70">{{ $comment->author?->name ?? 'Автор неизвестен' }}</p>
                            <span>{{ $comment->created_at->format('d.m.Y H:i') }}</span>
                        </div>

                        <div class="flex flex-wrap items-center gap-2">
                            <a href="{{ route('articles.comments.show', [$article, $comment]) }}" class="px-3 py-1 rounded-lg bg-base-100/70 hover:bg-base-100 text-xs font-medium transition-all">
                                Открыть
                            </a>
                            @can('update', $comment)
                                <a href="{{ route('articles.comments.edit', [$article, $comment]) }}" class="px-3 py-1 rounded-lg bg-base-100/70 hover:bg-base-100 text-xs font-medium transition-all">
                                    Редактировать
                                </a>
                            @endcan
                            @can('delete', $comment)
                                <form action="{{ route('articles.comments.destroy', [$article, $comment]) }}" method="POST" onsubmit="return confirm('Точно удалить этот комментарий?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="px-3 py-1 rounded-lg bg-error/10 hover:bg-error hover:text-error-content text-error text-xs font-medium transition-all">
                                        Удалить
                                    </button>
                                </form>
                            @endcan
                        </div>
                    </div>
                </article>
            @empty
                <p class="text-base-content/70 text-center py-8">Комментариев пока нет.</p>
            @endforelse
        </div>

        <div class="mt-6">
            {{ $comments->links() }}
        </div>
    </main>

    <x-footer></x-footer>
</body>
</html>
