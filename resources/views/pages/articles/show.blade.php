<!DOCTYPE html>
<html lang="ru" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $article->title }} — Fresh News</title>
    @vite('resources/css/app.css')
</head>
<body class="h-full flex flex-col min-h-screen bg-base-100 text-base-content">
    <x-header></x-header>

    <main class="flex-1 p-4 sm:p-8 max-w-4xl mx-auto w-full">
        <a href="{{ route('articles.index') }}" class="inline-block mb-4 text-sm text-primary hover:underline">
            ← К списку статей
        </a>

        <article class="bg-base-300 p-6 sm:p-8 rounded-2xl shadow-lg border border-base-300/50">
            <div class="flex justify-between items-start gap-4 mb-4">
                <h1 class="text-2xl sm:text-3xl font-bold tracking-tight">{{ $article->title }}</h1>
                <span class="text-xs px-2.5 py-1 rounded-lg {{ $article->is_published ? 'bg-success/20 text-success' : 'bg-warning/20 text-warning' }}">
                    {{ $article->is_published ? 'Опубликовано' : 'Черновик' }}
                </span>
            </div>

            <p class="text-xs text-base-content/50 mb-6">{{ $article->created_at->format('d.m.Y H:i') }}</p>
            <div class="text-base-content/80 whitespace-pre-wrap">{{ $article->content }}</div>

            <div class="flex flex-wrap items-center gap-2 mt-6 pt-4 border-t border-base-content/10">
                <a href="{{ route('articles.comments.index', $article) }}" class="px-4 py-2 rounded-xl bg-primary text-primary-content hover:opacity-90 font-medium text-sm transition-all">
                    Комментарии
                </a>
                @can('create-comment')
                    <a href="{{ route('articles.comments.create', $article) }}" class="px-4 py-2 rounded-xl bg-base-100 hover:bg-base-100/80 font-medium text-sm transition-all">
                        Добавить комментарий
                    </a>
                @endcan
                @can('update', $article)
                    <a href="{{ route('articles.edit', $article) }}" class="px-4 py-2 rounded-xl bg-base-100 hover:bg-base-100/80 font-medium text-sm transition-all">
                        Редактировать статью
                    </a>
                @endcan
            </div>
        </article>
    </main>

    <x-footer></x-footer>
</body>
</html>
