<div class="flex items-end justify-between gap-6 mb-8 lg:mb-10">
    <div>
        @isset($eyebrow)<p class="eyebrow text-kirmizi">// {{ $eyebrow }}</p>@endisset
        <h2 class="h-display text-5xl sm:text-6xl lg:text-7xl mt-2">{{ $title }}</h2>
    </div>
    @isset($link)
        <a href="{{ $link }}" class="hidden sm:inline-flex items-center gap-2 font-mono text-xs font-bold uppercase tracking-[.1em] border-b-2 border-ink pb-1 hover:text-kirmizi hover:border-kirmizi shrink-0">{{ $linkText ?? 'Tümünü gör' }} @include('partials.icon', ['name' => 'arrow', 'class' => 'h-4 w-4'])</a>
    @endisset
</div>
