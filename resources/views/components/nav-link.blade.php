@props(['href', 'active' => false])

<li>
    <a href="{{ $href }}"
       @if ($active) aria-current="page" @endif
       class="inline-flex items-center rounded-lg px-2.5 py-1.5 text-sm font-medium transition-colors duration-150 {{ $active ? 'bg-primary/12 text-primary' : 'text-base-content/75 hover:bg-base-content/5 hover:text-base-content' }}">
        {{ $slot }}
    </a>
</li>
