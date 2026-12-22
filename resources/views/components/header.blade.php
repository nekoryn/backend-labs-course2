<header class="sticky top-0 z-40 w-full border-b border-base-content/10 bg-base-100/90 text-base-content backdrop-blur">
    <div class="mx-auto flex max-w-6xl flex-col gap-3 px-4 py-3 lg:flex-row lg:items-center lg:justify-between lg:gap-6">
        <div class="flex items-center justify-between">
            <a href="/" class="flex items-center gap-2 text-lg font-bold tracking-tight text-base-content transition-colors hover:text-primary sm:text-xl">
                <span class="inline-block h-2.5 w-2.5 rounded-sm bg-primary"></span>
                Fresh News
            </a>
        </div>

        <nav aria-label="Основная навигация" class="flex justify-center lg:justify-end">
            <ul class="flex flex-wrap items-center justify-center gap-x-1 gap-y-1.5 sm:gap-x-1.5 lg:justify-end">
                <x-nav-link href="{{ route('home') }}" :active="request()->routeIs('home', 'gallery')">Главная</x-nav-link>
                <x-nav-link href="{{ url('/about') }}" :active="request()->is('about')">О нас</x-nav-link>
                <x-nav-link href="{{ url('/contacts') }}" :active="request()->is('contacts')">Контакты</x-nav-link>
                <x-nav-link href="{{ route('articles.index') }}" :active="request()->routeIs('articles.index', 'articles.show')">Статьи</x-nav-link>
                @can('create', App\Models\Article::class)
                    <x-nav-link href="{{ route('articles.create') }}" :active="request()->routeIs('articles.create')">Создать новость</x-nav-link>
                @endcan
                @can('moderate-comments')
                    <x-nav-link href="{{ route('comments.moderation.index') }}" :active="request()->routeIs('comments.moderation.*')">Модерация</x-nav-link>
                @endcan
                @guest
                    <x-nav-link href="{{ route('login') }}" :active="request()->routeIs('login')">Вход</x-nav-link>
                    <li>
                        <a href="{{ route('signin.form') }}"
                           class="inline-flex items-center rounded-lg px-3 py-1.5 text-sm font-medium transition-colors duration-150 {{ request()->routeIs('signin.form') ? 'bg-primary text-primary-content' : 'bg-primary/15 text-primary hover:bg-primary/25' }}">
                            Регистрация
                        </a>
                    </li>
                @else
                    <li class="relative">
                        @php($unreadNotifications = Auth::user()->unreadNotifications)
                        <div class="dropdown dropdown-end">
                            <div tabindex="0" role="button" class="flex items-center gap-2 rounded-lg px-2.5 py-1.5 text-sm font-medium text-base-content/80 transition-colors hover:bg-base-content/5 hover:text-base-content">
                                <span>Уведомления</span>
                                @if ($unreadNotifications->isNotEmpty())
                                    <span class="badge badge-sm badge-primary">{{ $unreadNotifications->count() }}</span>
                                @endif
                            </div>
                            <ul tabindex="-1" class="dropdown-content menu z-50 mt-2 max-h-80 w-64 max-w-[calc(100vw-2rem)] overflow-y-auto rounded-xl border border-base-content/10 bg-base-200 p-2 text-base-content shadow-xl sm:w-72">
                                @forelse ($unreadNotifications as $notification)
                                    <li>
                                        <a href="{{ route('notifications.show', $notification->id) }}" class="text-sm whitespace-normal hover:text-primary">
                                            {{ $notification->data['title'] }}
                                        </a>
                                    </li>
                                @empty
                                    <li class="px-3 py-2 text-sm text-base-content/60">Нет непрочитанных уведомлений</li>
                                @endforelse
                            </ul>
                        </div>
                    </li>
                    <li class="max-w-28 truncate px-2 text-xs text-base-content/55" title="{{ Auth::user()->name }}">{{ Auth::user()->name }}</li>
                    <li>
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button type="submit" class="rounded-lg px-2.5 py-1.5 text-sm font-medium text-base-content/75 transition-colors hover:bg-base-content/5 hover:text-primary">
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
