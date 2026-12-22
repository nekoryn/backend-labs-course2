<!DOCTYPE html>
<html lang="ru" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Доступ запрещён — Fresh News</title>
    @vite('resources/css/app.css')
</head>
<body class="flex min-h-screen flex-col bg-base-100 text-base-content">
    <x-header></x-header>

    <main class="flex flex-1 items-center justify-center px-4 py-8 sm:py-12">
        <div class="bg-base-300 p-6 sm:p-8 w-full max-w-lg rounded-2xl shadow-lg border border-base-300/50 text-center">
            <p class="text-5xl font-bold text-error mb-4">403</p>
            <h1 class="text-2xl font-bold tracking-tight mb-2">Доступ запрещён</h1>
            <p class="text-base-content/70 mb-6">
                {{ $exception->getMessage() ?: 'У вас недостаточно прав для выполнения этого действия.' }}
            </p>
            <a href="{{ route('articles.index') }}" class="inline-block rounded-xl bg-primary px-4 py-2.5 text-sm font-medium text-primary-content transition-colors hover:bg-primary/90">
                Вернуться к новостям
            </a>
        </div>
    </main>

    <x-footer></x-footer>
</body>
</html>
