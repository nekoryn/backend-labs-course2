<!DOCTYPE html>
<html lang="ru" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $article->title }} — Fresh News</title>
    @vite('resources/css/app.css')
</head>
<body class="flex min-h-screen flex-col bg-base-100 text-base-content">
    <x-header></x-header>

    <main class="mx-auto w-full max-w-4xl flex-1 px-4 py-8 sm:px-6 sm:py-10">
        <a href="{{ route('articles.index') }}" class="mb-5 inline-flex items-center text-sm font-medium text-primary hover:underline">
            ← К списку статей
        </a>

        <article class="rounded-2xl border border-base-content/10 bg-base-200 p-5 sm:p-8">
            <div class="mb-3 flex flex-wrap items-start justify-between gap-3">
                <h1 class="min-w-0 flex-1 text-2xl leading-tight font-bold tracking-tight break-words sm:text-3xl">{{ $article->title }}</h1>
                <span class="shrink-0 rounded-full px-2.5 py-1 text-xs font-medium whitespace-nowrap {{ $article->is_published ? 'bg-success/15 text-success' : 'bg-warning/15 text-warning' }}">
                    {{ $article->is_published ? 'Опубликовано' : 'Черновик' }}
                </span>
            </div>

            <time class="mb-6 block text-xs text-base-content/50">{{ $article->created_at->format('d.m.Y H:i') }}</time>
            <div class="text-sm leading-relaxed break-words whitespace-pre-wrap text-base-content/85 sm:text-base">{{ $article->content }}</div>

            <div class="mt-8 flex flex-wrap items-center gap-2.5 border-t border-base-content/10 pt-5">
                <a href="{{ route('articles.comments.index', $article) }}" class="rounded-xl bg-primary px-4 py-2 text-sm font-medium text-primary-content transition-colors hover:bg-primary/90">
                    Комментарии
                </a>
                @can('create-comment')
                    <a href="{{ route('articles.comments.create', $article) }}" class="rounded-xl border border-base-content/10 bg-base-300/50 px-4 py-2 text-sm font-medium text-base-content/85 transition-colors hover:bg-base-300">
                        Добавить комментарий
                    </a>
                @endcan
                @can('update', $article)
                    <a href="{{ route('articles.edit', $article) }}" class="rounded-xl border border-base-content/10 bg-base-300/50 px-4 py-2 text-sm font-medium text-base-content/85 transition-colors hover:bg-base-300">
                        Редактировать статью
                    </a>
                @endcan
            </div>
        </article>
    </main>

    <x-footer></x-footer>
</body>
</html>
