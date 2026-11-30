@if ($paginator->hasPages())
<nav class="flex items-center justify-center gap-1" aria-label="Sayfalama">
    @if ($paginator->onFirstPage())
        <span class="h-10 px-4 inline-flex items-center text-sm text-tas-300 border border-tas-200">Önceki</span>
    @else
        <a href="{{ $paginator->previousPageUrl() }}" rel="prev" class="h-10 px-4 inline-flex items-center text-sm border border-tas-300 hover:border-ink">Önceki</a>
    @endif
    @foreach ($elements as $element)
        @if (is_string($element))<span class="h-10 w-10 inline-flex items-center justify-center text-sm text-tas-500">…</span>@endif
        @if (is_array($element))
            @foreach ($element as $page => $url)
                @if ($page == $paginator->currentPage())
                    <span aria-current="page" class="h-10 w-10 inline-flex items-center justify-center text-sm font-bold bg-ink text-white">{{ $page }}</span>
                @else
                    <a href="{{ $url }}" class="h-10 w-10 inline-flex items-center justify-center text-sm border border-tas-300 hover:border-ink">{{ $page }}</a>
                @endif
            @endforeach
        @endif
    @endforeach
    @if ($paginator->hasMorePages())
        <a href="{{ $paginator->nextPageUrl() }}" rel="next" class="h-10 px-4 inline-flex items-center text-sm border border-tas-300 hover:border-ink">Sonraki</a>
    @else
        <span class="h-10 px-4 inline-flex items-center text-sm text-tas-300 border border-tas-200">Sonraki</span>
    @endif
</nav>
@endif
