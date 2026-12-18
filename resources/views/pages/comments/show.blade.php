<!DOCTYPE html>
<html lang="ru" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Комментарий — Fresh News</title>
    @vite('resources/css/app.css')
</head>
<body class="h-full flex flex-col min-h-screen bg-base-100 text-base-content">
    <x-header></x-header>

    <main class="flex-1 p-4 sm:p-8 max-w-4xl mx-auto w-full">
        <a href="{{ route('articles.comments.index', $article) }}" class="inline-block mb-4 text-sm text-primary hover:underline">
            ← К комментариям
        </a>

        <article class="bg-base-300 p-6 rounded-2xl shadow-lg border border-base-300/50">
            <h1 class="text-xl font-semibold mb-2">Комментарий к статье</h1>
            <p class="text-base-content/70 text-sm mb-6">{{ $article->title }}</p>
            <p class="text-base-content/80 whitespace-pre-wrap">{{ $comment->content }}</p>

            <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-3 mt-6 pt-4 border-t border-base-content/10">
                <div class="text-xs text-base-content/50">
                    <p class="font-medium text-base-content/70">{{ $comment->author?->name ?? 'Автор неизвестен' }}</p>
                    <span>{{ $comment->created_at->format('d.m.Y H:i') }}</span>
                </div>

                <div class="flex items-center gap-2">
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
    </main>

    <x-footer></x-footer>
</body>
</html>
