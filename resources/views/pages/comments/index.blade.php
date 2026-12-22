<!DOCTYPE html>
<html lang="ru" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Комментарии — Fresh News</title>
    @vite('resources/css/app.css')
</head>
<body class="flex min-h-screen flex-col bg-base-100 text-base-content">
    <x-header></x-header>

    <main class="mx-auto w-full max-w-4xl flex-1 px-4 py-8 sm:px-6 sm:py-10">
        <a href="{{ route('articles.index') }}" class="mb-5 inline-flex text-sm font-medium text-primary hover:underline">
            ← К списку статей
        </a>

        <div class="mb-6 flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
            <div class="min-w-0">
                <h1 class="text-2xl font-bold tracking-tight sm:text-3xl">Комментарии</h1>
                <p class="mt-1.5 text-sm break-words text-base-content/65 sm:text-base">{{ $article->title }}</p>
            </div>
            @can('create-comment')
                <a href="{{ route('articles.comments.create', $article) }}" class="self-start rounded-xl bg-primary px-4 py-2.5 text-sm font-medium text-primary-content transition-colors hover:bg-primary/90 sm:self-auto">
                    + Добавить комментарий
                </a>
            @endcan
        </div>

        @if (session('success'))
            <div class="mb-6 rounded-xl border border-success/25 bg-success/10 p-4 text-sm text-success">
                {{ session('success') }}
            </div>
        @endif

        <div class="space-y-4">
            @forelse ($comments as $comment)
                <article class="rounded-2xl border border-base-content/10 bg-base-200 p-5 sm:p-6">
                    <p class="text-sm leading-relaxed break-words whitespace-pre-wrap text-base-content/85 sm:text-base">{{ $comment->content }}</p>

                    <div class="mt-4 flex flex-col justify-between gap-3 border-t border-base-content/10 pt-3.5 sm:flex-row sm:items-center">
                        <div class="text-xs text-base-content/50">
                            <p class="font-medium text-base-content/80">{{ $comment->author?->name ?? 'Автор неизвестен' }}</p>
                            <time>{{ $comment->created_at->format('d.m.Y H:i') }}</time>
                        </div>

                        <div class="flex flex-wrap items-center gap-2">
                            <a href="{{ route('articles.comments.show', [$article, $comment]) }}" class="rounded-lg bg-base-300/50 px-3 py-1.5 text-xs font-medium text-base-content/85 transition-colors hover:bg-base-300 hover:text-base-content">
                                Открыть
                            </a>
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
            @empty
                <p class="rounded-2xl border border-base-content/10 bg-base-200 py-12 text-center text-base-content/60">Комментариев пока нет.</p>
            @endforelse
        </div>

        <div class="mt-8">
            {{ $comments->links() }}
        </div>
    </main>

    <x-footer></x-footer>
</body>
</html>
