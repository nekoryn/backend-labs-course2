<!DOCTYPE html>
<html lang="ru" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Редактировать комментарий — Fresh News</title>
    @vite('resources/css/app.css')
</head>
<body class="flex min-h-screen flex-col bg-base-100 text-base-content">
    <x-header></x-header>

    <main class="flex flex-1 items-center justify-center px-4 py-8 sm:py-12">
        <div class="w-full max-w-lg rounded-2xl border border-base-content/10 bg-base-200 p-5 sm:p-8">
            <h1 class="text-2xl font-bold tracking-tight mb-1">Редактирование комментария</h1>
            <p class="text-base-content/70 text-sm mb-6">{{ $article->title }}</p>

            @if ($errors->any())
                <div class="mb-6 p-4 rounded-xl bg-error/10 border border-error/20 text-error text-sm">
                    <ul class="list-disc list-inside space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('articles.comments.update', [$article, $comment]) }}" method="POST" class="space-y-4">
                @csrf
                @method('PUT')

                <div>
                    <label for="content" class="block text-sm font-medium mb-1.5">Текст комментария</label>
                    <textarea id="content" name="content" rows="5" required
                              class="w-full rounded-xl border border-base-content/15 bg-base-100 px-4 py-2.5 text-sm text-base-content transition-colors focus:border-primary focus:ring-2 focus:ring-primary/25 focus:outline-none">{{ old('content', $comment->content) }}</textarea>
                </div>

                <div class="pt-2 flex gap-3">
                    <button type="submit" class="flex-1 rounded-xl bg-primary px-4 py-2.5 text-sm font-medium text-primary-content transition-colors hover:bg-primary/90">
                        Обновить
                    </button>
                    <a href="{{ route('articles.comments.index', $article) }}" class="rounded-xl border border-base-content/10 bg-base-300/50 px-4 py-2.5 text-center text-sm font-medium text-base-content/85 transition-colors hover:bg-base-300 hover:text-base-content">
                        Отмена
                    </a>
                </div>
            </form>
        </div>
    </main>

    <x-footer></x-footer>
</body>
</html>
