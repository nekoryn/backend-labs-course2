<!DOCTYPE html>
<html lang="ru" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Комментарий — Fresh News</title>
    @vite('resources/css/app.css')
</head>
<body class="flex min-h-screen flex-col bg-base-100 text-base-content">
    <x-header></x-header>

    <main class="mx-auto w-full max-w-4xl flex-1 px-4 py-8 sm:px-6 sm:py-10">
        <a href="{{ route('articles.comments.index', $article) }}" class="mb-5 inline-flex text-sm font-medium text-primary hover:underline">
            ← К комментариям
        </a>

        <article class="rounded-2xl border border-base-content/10 bg-base-200 p-5 sm:p-8">
            <h1 class="mb-2 text-lg font-semibold sm:text-xl">Комментарий к статье</h1>
            <p class="mb-6 text-sm break-words text-base-content/65">{{ $article->title }}</p>
            <p class="leading-relaxed break-words whitespace-pre-wrap text-base-content/85">{{ $comment->content }}</p>

            <div class="mt-6 flex flex-col justify-between gap-3 border-t border-base-content/10 pt-4 sm:flex-row sm:items-center">
                <div class="text-xs text-base-content/50">
                    <p class="font-medium text-base-content/80">{{ $comment->author?->name ?? 'Автор неизвестен' }}</p>
                    <time>{{ $comment->created_at->format('d.m.Y H:i') }}</time>
                </div>

                <div class="flex flex-wrap items-center gap-2">
                    @can('update', $comment)
                        <a href="{{ route('articles.comments.edit', [$article, $comment]) }}" class="rounded-lg bg-base-300/50 px-3 py-1.5 text-xs font-medium text-base-content/85 transition-colors hover:bg-base-300 hover:text-base-content">
                            Редактировать
                        </a>
                    @endcan
                    @can('delete', $comment)
                        <form action="{{ route('articles.comments.destroy', [$article, $comment]) }}" method="POST" onsubmit="return confirm('Точно удалить этот комментарий?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="rounded-lg bg-error/10 px-3 py-1.5 text-xs font-medium text-error transition-colors hover:bg-error hover:text-error-content">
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
