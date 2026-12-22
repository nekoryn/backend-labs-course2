@if ($paginator->hasPages())
    <nav role="navigation" aria-label="Пагинация" class="w-full">
        <div class="flex items-center justify-between gap-2 sm:hidden">
            @if ($paginator->onFirstPage())
                <span class="inline-flex cursor-not-allowed items-center rounded-xl border border-base-content/10 bg-base-200 px-3.5 py-2 text-sm font-medium text-base-content/40">← Назад</span>
            @else
                <a href="{{ $paginator->previousPageUrl() }}" rel="prev" class="inline-flex items-center rounded-xl border border-base-content/10 bg-base-200 px-3.5 py-2 text-sm font-medium text-base-content transition-colors hover:border-primary/40 hover:text-primary">← Назад</a>
            @endif

            <span class="text-xs text-base-content/60">{{ $paginator->currentPage() }} / {{ $paginator->lastPage() }}</span>

            @if ($paginator->hasMorePages())
                <a href="{{ $paginator->nextPageUrl() }}" rel="next" class="inline-flex items-center rounded-xl border border-base-content/10 bg-base-200 px-3.5 py-2 text-sm font-medium text-base-content transition-colors hover:border-primary/40 hover:text-primary">Вперёд →</a>
            @else
                <span class="inline-flex cursor-not-allowed items-center rounded-xl border border-base-content/10 bg-base-200 px-3.5 py-2 text-sm font-medium text-base-content/40">Вперёд →</span>
            @endif
        </div>

        <div class="hidden items-center justify-between gap-4 sm:flex">
            <p class="text-sm text-base-content/60">
                Показаны
                @if ($paginator->firstItem())
                    <span class="font-medium text-base-content/85">{{ $paginator->firstItem() }}–{{ $paginator->lastItem() }}</span>
                @else
                    {{ $paginator->count() }}
                @endif
                из <span class="font-medium text-base-content/85">{{ $paginator->total() }}</span>
            </p>

            <span class="inline-flex items-center gap-1">
                @if ($paginator->onFirstPage())
                    <span aria-disabled="true" class="inline-flex h-9 w-9 cursor-not-allowed items-center justify-center rounded-lg border border-base-content/10 text-base-content/30">
                        <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M12.707 5.293a1 1 0 010 1.414L9.414 10l3.293 3.293a1 1 0 01-1.414 1.414l-4-4a1 1 0 010-1.414l4-4a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
                    </span>
                @else
                    <a href="{{ $paginator->previousPageUrl() }}" rel="prev" aria-label="Предыдущая страница" class="inline-flex h-9 w-9 items-center justify-center rounded-lg border border-base-content/10 text-base-content/75 transition-colors hover:border-primary/40 hover:text-primary">
                        <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M12.707 5.293a1 1 0 010 1.414L9.414 10l3.293 3.293a1 1 0 01-1.414 1.414l-4-4a1 1 0 010-1.414l4-4a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
                    </a>
                @endif

                @foreach ($elements as $element)
                    @if (is_string($element))
                        <span aria-disabled="true" class="inline-flex h-9 min-w-9 items-center justify-center px-1 text-sm text-base-content/40">{{ $element }}</span>
                    @endif

                    @if (is_array($element))
                        @foreach ($element as $page => $url)
                            @if ($page == $paginator->currentPage())
                                <span aria-current="page" class="inline-flex h-9 min-w-9 items-center justify-center rounded-lg bg-primary px-2.5 text-sm font-semibold text-primary-content">{{ $page }}</span>
                            @else
                                <a href="{{ $url }}" class="inline-flex h-9 min-w-9 items-center justify-center rounded-lg border border-base-content/10 px-2.5 text-sm font-medium text-base-content/80 transition-colors hover:border-primary/40 hover:text-primary" aria-label="Страница {{ $page }}">{{ $page }}</a>
                            @endif
                        @endforeach
                    @endif
                @endforeach

                @if ($paginator->hasMorePages())
                    <a href="{{ $paginator->nextPageUrl() }}" rel="next" aria-label="Следующая страница" class="inline-flex h-9 w-9 items-center justify-center rounded-lg border border-base-content/10 text-base-content/75 transition-colors hover:border-primary/40 hover:text-primary">
                        <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"/></svg>
                    </a>
                @else
                    <span aria-disabled="true" class="inline-flex h-9 w-9 cursor-not-allowed items-center justify-center rounded-lg border border-base-content/10 text-base-content/30">
                        <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"/></svg>
                    </span>
                @endif
            </span>
        </div>
    </nav>
@endif
