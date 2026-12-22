<!DOCTYPE html>
<html lang="ru" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Главная — Fresh News</title>
    @vite(['resources/css/app.css', 'resources/js/typing_machine.js'])
</head>
<body class="flex min-h-screen flex-col bg-base-100 text-base-content">
    <x-header></x-header>

    <main class="mx-auto w-full max-w-6xl flex-1 px-4 py-8 sm:px-6 sm:py-12">
        @if (session('success'))
            <div class="mb-6 rounded-xl border border-success/25 bg-success/10 p-4 text-sm text-success">
                {{ session('success') }}
            </div>
        @endif

        <section class="relative mb-10 overflow-hidden rounded-2xl border border-base-content/10 bg-gradient-to-br from-primary/10 via-base-200 to-base-200 p-6 sm:p-10">
            <p class="mb-3 text-xs font-semibold tracking-widest text-primary uppercase">Fresh News · Ежедневная лента</p>
            <h1 class="min-h-16 text-2xl font-bold tracking-tight sm:min-h-12 sm:text-4xl" id="typing-title"></h1>
            <p class="mt-3 min-h-6 text-sm leading-relaxed text-base-content/70 sm:text-base" id="typing-text"></p>
            <div class="mt-6 flex flex-wrap gap-3">
                <a href="{{ route('articles.index') }}" class="rounded-xl bg-primary px-4 py-2.5 text-sm font-medium text-primary-content transition-colors hover:bg-primary/90">
                    Перейти к новостям
                </a>
                <a href="{{ url('/about') }}" class="rounded-xl border border-base-content/15 bg-base-100/60 px-4 py-2.5 text-sm font-medium text-base-content/85 transition-colors hover:bg-base-200">
                    О редакции
                </a>
            </div>
        </section>

        <div class="mb-6 flex flex-wrap items-baseline justify-between gap-2">
            <h2 class="text-xl font-bold tracking-tight sm:text-2xl">Список статей</h2>
            <a href="{{ route('articles.index') }}" class="text-sm font-medium text-primary hover:underline">Все материалы →</a>
        </div>

        <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-3">
            @forelse($news as $index => $item)
                <article class="group flex flex-col overflow-hidden rounded-2xl border border-base-content/10 bg-base-200 transition-colors hover:border-primary/40">
                    <a href="{{ route('gallery', $index) }}" class="block overflow-hidden">
                        <img src="{{ asset($item['preview_image']) }}"
                             alt="{{ $item['name'] }}"
                             loading="lazy"
                             class="aspect-[16/10] w-full object-cover transition-transform duration-300 group-hover:scale-[1.03]">
                    </a>
                    <div class="flex flex-1 flex-col p-5">
                        <time class="mb-2 text-xs text-base-content/50">{{ $item['date'] }}</time>
                        <h3 class="mb-2 text-lg leading-snug font-semibold break-words">
                            <a href="{{ route('gallery', $index) }}" class="transition-colors group-hover:text-primary">
                                {{ $item['name'] }}
                            </a>
                        </h3>
                        <p class="line-clamp-3 text-sm leading-relaxed break-words text-base-content/70">
                            {{ $item['shortDesc'] ?? 'Описание отсутствует' }}
                        </p>
                        <a href="{{ route('gallery', $index) }}" class="mt-4 inline-flex items-center text-sm font-medium text-primary hover:underline">
                            Читать далее →
                        </a>
                    </div>
                </article>
            @empty
                <p class="col-span-full rounded-2xl border border-base-content/10 bg-base-200 py-10 text-center text-base-content/60">
                    Статьи не найдены.
                </p>
            @endforelse
        </div>
    </main>

    <x-footer></x-footer>
</body>
</html>
