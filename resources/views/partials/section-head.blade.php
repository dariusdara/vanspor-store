<div class="flex items-end justify-between gap-6 mb-8 lg:mb-10">
    <div>
        @isset($eyebrow)<p class="eyebrow text-kirmizi">{{ $eyebrow }}</p>@endisset
        <h2 class="h-display text-3xl sm:text-4xl lg:text-5xl mt-2">{{ $title }}</h2>
    </div>
    @isset($link)
        <a href="{{ $link }}" class="hidden sm:inline-flex items-center gap-2 text-sm font-semibold uppercase tracking-wider hover:text-kirmizi shrink-0">{{ $linkText ?? 'Tümünü gör' }} @include('partials.icon', ['name' => 'arrow', 'class' => 'h-4 w-4'])</a>
    @endisset
</div>
