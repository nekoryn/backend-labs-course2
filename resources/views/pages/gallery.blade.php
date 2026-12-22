<!DOCTYPE html>
<html lang="ru" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $newsItem['name'] ?? 'Галерея' }} — Fresh News</title>
    @vite(['resources/css/app.css'])
</head>
<body class="flex min-h-screen flex-col bg-base-100 text-base-content">
    <x-header></x-header>

    <main class="mx-auto flex w-full max-w-3xl flex-1 flex-col px-4 py-8 sm:px-6 sm:py-10">
        <a href="/" class="mb-5 inline-flex text-sm font-medium text-primary hover:underline">← На главную</a>

        <article class="w-full overflow-hidden rounded-2xl border border-base-content/10 bg-base-200">
            @isset($newsItem)
                <img src="{{ asset($newsItem['full_image']) }}"
                     alt="{{ $newsItem['name'] }}"
                     class="max-h-[28rem] w-full object-cover">

                <div class="p-5 sm:p-8">
                    <time class="text-xs text-base-content/50">{{ $newsItem['date'] }}</time>
                    <h1 class="mt-2 mb-4 text-xl leading-snug font-bold tracking-tight break-words sm:text-3xl">{{ $newsItem['name'] }}</h1>
                    <p class="leading-relaxed break-words text-base-content/80">{{ $newsItem['desc'] }}</p>

                    <div class="mt-6 border-t border-base-content/10 pt-5">
                        <a href="{{ route('articles.index') }}" class="text-sm font-medium text-primary hover:underline">Перейти к статьям редакции →</a>
                    </div>
                </div>
            @else
                <div class="p-6 sm:p-8">
                    <p class="mb-4 text-error">Статья не найдена.</p>
                </div>
            @endisset
        </article>
    </main>

    <x-footer></x-footer>
</body>
</html>
