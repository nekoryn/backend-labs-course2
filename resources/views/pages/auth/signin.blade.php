<!DOCTYPE html>
<html lang="ru" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Регистрация — Fresh News</title>
    @vite('resources/css/app.css')
</head>
<body class="flex min-h-screen flex-col bg-base-100 text-base-content">
    <x-header></x-header>

    <main class="flex flex-1 items-center justify-center px-4 py-8 sm:py-12">
        <div class="w-full max-w-md rounded-2xl border border-base-content/10 bg-base-200 p-5 sm:p-8">
            <h1 class="text-2xl sm:text-3xl font-bold tracking-tight">Регистрация</h1>
            <p class="text-base-content/70 text-sm sm:text-base mt-1 mb-6">Создайте новый аккаунт в системе</p>
            
            {{-- Вывод ошибок валидации --}}
            @if ($errors->any())
                <div class="mb-6 p-4 rounded-xl bg-error/10 border border-error/20 text-error text-sm">
                    <p class="font-semibold mb-1">Пожалуйста, исправьте ошибки:</p>
                    <ul class="list-disc list-inside space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif


            <form action="{{ route('signin.submit') }}" method="POST" class="space-y-4">
                @csrf
                
                <div>
                    <label for="name" class="block text-sm font-medium mb-1.5">Имя</label>
                    <input type="text" 
                            id="name" 
                            name="name" 
                            value="{{ old('name') }}" 
                            required
                            class="w-full rounded-xl border border-base-content/15 bg-base-100 px-4 py-2.5 text-sm text-base-content transition-colors focus:border-primary focus:ring-2 focus:ring-primary/25 focus:outline-none">
                </div>
                
                <div>
                    <label for="email" class="block text-sm font-medium mb-1.5">Email</label>
                    <input type="email" 
                            id="email" 
                            name="email" 
                            value="{{ old('email') }}" 
                            required
                            class="w-full rounded-xl border border-base-content/15 bg-base-100 px-4 py-2.5 text-sm text-base-content transition-colors focus:border-primary focus:ring-2 focus:ring-primary/25 focus:outline-none">
                </div>
                
                <div>
                    <label for="password" class="block text-sm font-medium mb-1.5">Пароль</label>
                    <input type="password"
                            id="password"
                            name="password"
                            autocomplete="new-password"
                            required
                            class="w-full rounded-xl border border-base-content/15 bg-base-100 px-4 py-2.5 text-sm text-base-content transition-colors focus:border-primary focus:ring-2 focus:ring-primary/25 focus:outline-none">
                </div>

                <div>
                    <label for="password_confirmation" class="block text-sm font-medium mb-1.5">Подтверждение пароля</label>
                    <input type="password"
                            id="password_confirmation"
                            name="password_confirmation"
                            autocomplete="new-password"
                            required
                            class="w-full rounded-xl border border-base-content/15 bg-base-100 px-4 py-2.5 text-sm text-base-content transition-colors focus:border-primary focus:ring-2 focus:ring-primary/25 focus:outline-none">
                </div>

                <div class="pt-2">
                    <button type="submit" class="w-full rounded-xl bg-primary px-4 py-2.5 text-sm font-medium text-primary-content transition-colors hover:bg-primary/90">
                        Зарегистрироваться
                    </button>
                </div>
            </form>

            <p class="text-sm text-base-content/70 text-center mt-6">
                Уже есть аккаунт?
                <a href="{{ route('login') }}" class="font-medium text-primary hover:underline">Войти</a>
            </p>
        </div>
    </main>

    <x-footer></x-footer>
</body>
</html>