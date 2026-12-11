<!DOCTYPE html>
<html lang="ru" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Доступ запрещён — Fresh News</title>
    @vite('resources/css/app.css')
</head>
<body class="h-full flex flex-col min-h-screen bg-base-100 text-base-content">
    <x-header></x-header>

    <main class="flex-1 flex items-center justify-center p-4">
        <div class="bg-base-300 p-6 sm:p-8 w-full max-w-lg rounded-2xl shadow-lg border border-base-300/50 text-center">
            <p class="text-5xl font-bold text-error mb-4">403</p>
            <h1 class="text-2xl font-bold tracking-tight mb-2">Доступ запрещён</h1>
            <p class="text-base-content/70 mb-6">
                {{ $exception->getMessage() ?: 'У вас недостаточно прав для выполнения этого действия.' }}
            </p>
            <a href="{{ route('articles.index') }}" class="inline-block py-2.5 px-4 rounded-xl bg-primary text-primary-content hover:opacity-90 font-medium text-sm transition-all shadow-md">
                Вернуться к новостям
            </a>
        </div>
    </main>

    <x-footer></x-footer>
</body>
</html>
