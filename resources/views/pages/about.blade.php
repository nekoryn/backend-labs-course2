<!DOCTYPE html>
<html lang="ru" class="h-full">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>О нас — Fresh News</title>
    @vite('resources/css/app.css')
</head>

<body class="flex min-h-screen flex-col bg-base-100 text-base-content">
    <x-header></x-header>

    <main class="mx-auto flex w-full max-w-4xl flex-1 items-center px-4 py-8 sm:px-6 sm:py-12">
        <div class="w-full rounded-2xl border border-base-content/10 bg-base-200 p-6 sm:p-10">
            <p class="mb-2 text-xs font-semibold tracking-widest text-primary uppercase">О проекте</p>
            <h1 class="mb-5 text-2xl font-bold tracking-tight sm:text-3xl">О нас</h1>
            <p class="text-base leading-relaxed text-base-content/80 sm:text-lg">
                Fresh News — ваш надежный источник актуальных и проверенных новостей из мира технологий,
                науки, культуры и бизнеса.
            </p>
            <p class="mt-4 text-base leading-relaxed text-base-content/80 sm:text-lg">
                Мы собираем для вас только самую свежую информацию, события и аналитику каждый день, чтобы вы всегда
                были в курсе происходящего. Быстро, просто и без лишней воды.
            </p>
            <div class="mt-8 border-t border-base-content/10 pt-6">
                <a href="{{ route('articles.index') }}" class="inline-flex rounded-xl bg-primary px-4 py-2.5 text-sm font-medium text-primary-content transition-colors hover:bg-primary/90">
                    Читать статьи
                </a>
            </div>
        </div>
    </main>

    <x-footer></x-footer>
</body>

</html>
