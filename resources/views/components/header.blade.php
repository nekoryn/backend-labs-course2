<header class="w-full bg-base-100 text-white p-4">
    <div class="container mx-auto flex flex-col sm:flex-row justify-between items-center gap-4 sm:gap-0">
        <a href="/" class="text-lg sm:text-xl font-bold hover:text-primary transition-colors duration-100 active:text-blue-200">Fresh News</a>
        <nav>
            <ul class="flex flex-wrap justify-center gap-4 sm:space-x-4 sm:gap-0 text-sm sm:text-base">
                <li><a href="/" class="hover:text-primary transition-colors duration-100 active:text-secondary">Главная</a></li>
                <li><a href="/about" class="hover:text-primary transition-colors duration-100 active:text-secondary">О нас</a></li>
                <li><a href="/contacts" class="hover:text-primary transition-colors duration-100 active:text-secondary">Контакты</a></li>
                <li><a href="/articles" class="hover:text-primary transition-colors duration-100 active:text-secondary">Статьи</a></li>
                @can('create', App\Models\Article::class)
                    <li><a href="{{ route('articles.create') }}" class="hover:text-primary transition-colors duration-100 active:text-secondary">Создать новость</a></li>
                @endcan
                @can('moderate-comments')
                    <li><a href="{{ route('comments.moderation.index') }}" class="hover:text-primary transition-colors duration-100 active:text-secondary">Модерация</a></li>
                @endcan
                @guest
                    <li><a href="{{ route('login') }}" class="hover:text-primary transition-colors duration-100 active:text-secondary">Вход</a></li>
                    <li><a href="{{ route('signin.form') }}" class="hover:text-primary transition-colors duration-100 active:text-secondary">Регистрация</a></li>
                @else
                    <li class="relative">
                        @php($unreadNotifications = Auth::user()->unreadNotifications)
                        <div class="dropdown dropdown-end">
                            <div tabindex="0" role="button" class="flex items-center gap-2 cursor-pointer hover:text-primary transition-colors duration-100">
                                <span>Уведомления</span>
                                <span class="badge badge-sm badge-primary">{{ $unreadNotifications->count() }}</span>
                            </div>
                            <ul tabindex="-1" class="dropdown-content menu bg-base-200 text-base-content rounded-box z-50 mt-3 w-72 p-2 shadow-lg max-h-96 overflow-y-auto">
                                @forelse ($unreadNotifications as $notification)
                                    <li>
                                        <a href="{{ route('notifications.show', $notification->id) }}" class="text-sm whitespace-normal">
                                            {{ $notification->data['title'] }}
                                        </a>
                                    </li>
                                @empty
                                    <li class="px-3 py-2 text-sm text-base-content/60">Нет непрочитанных уведомлений</li>
                                @endforelse
                            </ul>
                        </div>
                    </li>
                    <li class="text-base-content/70">{{ Auth::user()->name }}</li>
                    <li>
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button type="submit" class="hover:text-primary transition-colors duration-100 active:text-secondary">
                                Выйти
                            </button>
                        </form>
                    </li>
                @endguest
            </ul>
        </nav>
    </div>
</header>

<div id="app"></div>
@vite('resources/js/app.js')