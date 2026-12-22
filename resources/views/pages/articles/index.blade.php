<!DOCTYPE html>
<html lang="ru" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Новости — Fresh News</title>
    @vite('resources/css/app.css')
</head>
<body class="flex min-h-screen flex-col bg-base-100 text-base-content">
    <x-header></x-header>

    <main class="mx-auto w-full max-w-5xl flex-1 px-4 py-8 sm:px-6 sm:py-10">
        <div class="mb-6 flex flex-wrap items-center justify-between gap-3">
            <div>
                <h1 class="text-2xl font-bold tracking-tight sm:text-3xl">Список новостей</h1>
                <p class="mt-1 text-sm text-base-content/60">Свежие публикации и материалы редакции</p>
            </div>
            @can('create', App\Models\Article::class)
                <a href="{{ route('articles.create') }}" class="shrink-0 rounded-xl bg-primary px-4 py-2.5 text-sm font-medium text-primary-content transition-colors hover:bg-primary/90">
                    + Добавить новость
                </a>
            @endcan
        </div>

        @if (session('success'))
            <div class="mb-6 rounded-xl border border-success/25 bg-success/10 p-4 text-sm text-success">
                {{ session('success') }}
            </div>
        @endif

        <div class="space-y-4">
            @forelse ($articles as $article)
                <article class="rounded-2xl border border-base-content/10 bg-base-200 p-5 transition-colors hover:border-base-content/20 sm:p-6">
                    <div class="flex flex-wrap items-start justify-between gap-3">
                        <h2 class="min-w-0 flex-1 text-lg leading-snug font-semibold break-words sm:text-xl">
                            <a href="{{ route('articles.show', $article) }}" class="transition-colors hover:text-primary">{{ $article->title }}</a>
                        </h2>
                        <span class="shrink-0 rounded-full px-2.5 py-1 text-xs font-medium whitespace-nowrap {{ $article->is_published ? 'bg-success/15 text-success' : 'bg-warning/15 text-warning' }}">
                            {{ $article->is_published ? 'Опубликовано' : 'Черновик' }}
                        </span>
                    </div>
                    <p class="mt-2.5 mb-4 line-clamp-2 text-sm leading-relaxed break-words text-base-content/70 sm:text-base">{{ $article->content }}</p>

                    <div class="flex flex-wrap items-center justify-between gap-3 border-t border-base-content/10 pt-3.5">
                        <time class="text-xs text-base-content/50">{{ $article->created_at->format('d.m.Y H:i') }}</time>

                        <div class="flex flex-wrap items-center gap-2">
                            <a href="{{ route('articles.show', $article) }}" class="rounded-lg bg-primary/10 px-3 py-1.5 text-xs font-medium text-primary transition-colors hover:bg-primary/20">
                                Читать
                            </a>
                            <a href="{{ route('articles.comments.index', $article) }}" class="rounded-lg bg-base-300/50 px-3 py-1.5 text-xs font-medium text-base-content/85 transition-colors hover:bg-base-300 hover:text-base-content">
                                Комментарии
                            </a>
                            @can('update', $article)
                                <a href="{{ route('articles.edit', $article) }}" class="rounded-lg bg-base-300/50 px-3 py-1.5 text-xs font-medium text-base-content/85 transition-colors hover:bg-base-300 hover:text-base-content">
                                    Редактировать
                                </a>
                            @endcan
                            @can('delete', $article)
                                <form action="{{ route('articles.destroy', $article) }}" method="POST" onsubmit="return confirm('Точно удалить эту статью?');">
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
                <p class="rounded-2xl border border-base-content/10 bg-base-200 py-12 text-center text-base-content/60">Новостей пока нет.</p>
            @endforelse
        </div>

        <div class="mt-8">
            {{ $articles->links() }}
        </div>
    </main>

    <x-footer></x-footer>
</body>
</html>
