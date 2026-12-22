<!DOCTYPE html>
<html lang="ru" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Контакты — Fresh News</title>
    @vite('resources/css/app.css')
</head>
<body class="flex min-h-screen flex-col bg-base-100 text-base-content">
    <x-header></x-header>

    <main class="mx-auto flex w-full max-w-md flex-1 items-center px-4 py-8 sm:py-12">
        <div class="w-full rounded-2xl border border-base-content/10 bg-base-200 p-6 sm:p-8">
            <h1 class="text-2xl font-bold tracking-tight sm:text-3xl">Контакты</h1>
            <p class="mt-1.5 mb-6 text-sm text-base-content/65 sm:text-base">Свяжитесь с нами любым удобным способом</p>

            <div class="space-y-3">
                <div class="flex items-center justify-between gap-3 rounded-xl border border-base-content/10 bg-base-100/70 p-3.5">
                    <span class="flex items-center gap-2.5 text-sm font-medium sm:text-base">
                        <span class="h-2 w-2 shrink-0 rounded-full bg-primary"></span>
                        GitHub
                    </span>
                    <a href="https://github.com" target="_blank" rel="noopener" class="shrink-0 rounded-lg bg-base-300/60 px-3.5 py-2 text-xs font-medium text-base-content/85 transition-colors hover:bg-primary hover:text-primary-content sm:text-sm">
                        Открыть →
                    </a>
                </div>

                <div class="flex items-center justify-between gap-3 rounded-xl border border-base-content/10 bg-base-100/70 p-3.5">
                    <span class="flex items-center gap-2.5 text-sm font-medium sm:text-base">
                        <span class="h-2 w-2 shrink-0 rounded-full bg-primary"></span>
                        Telegram
                    </span>
                    <a href="https://t.me" target="_blank" rel="noopener" class="shrink-0 rounded-lg bg-base-300/60 px-3.5 py-2 text-xs font-medium text-base-content/85 transition-colors hover:bg-primary hover:text-primary-content sm:text-sm">
                        Написать →
                    </a>
                </div>
            </div>
        </div>
    </main>

    <x-footer></x-footer>
</body>
</html>
