@php($second = $product->secondImageUrl())
<article class="group relative">
    <a href="{{ route('product', $product) }}" class="block relative overflow-hidden bg-white border-2 border-ink card-img transition group-hover:shadow-hard">
        <img src="{{ $product->imageUrl() }}" alt="{{ $product->name }}" loading="lazy" decoding="async" width="800" height="1000"
             class="absolute inset-0 h-full w-full object-cover transition-opacity duration-300 {{ $second ? 'group-hover:opacity-0' : '' }}">
        @if($second)
            <img src="{{ $second }}" alt="" aria-hidden="true" loading="lazy" decoding="async" width="800" height="1000" class="absolute inset-0 h-full w-full object-cover opacity-0 transition-opacity duration-300 group-hover:opacity-100">
        @endif
        <div class="absolute top-3 left-3 flex flex-col items-start gap-1.5">
            @if($product->discountPercent())<span class="badge bg-kirmizi text-white -rotate-3">-%{{ $product->discountPercent() }}</span>@endif
            @if($product->is_new)<span class="badge bg-asit text-ink border border-ink rotate-2">Yeni drop</span>@endif
            @if($product->is_bestseller)<span class="badge bg-ink text-white -rotate-1">Çok satan</span>@endif
        </div>
        <span class="absolute top-3 right-3 badge bg-white text-ink border border-ink">Demo</span>
        <span class="absolute inset-x-3 bottom-3 hidden sm:flex btn-primary h-10 text-[11px] translate-y-3 opacity-0 group-hover:translate-y-0 group-hover:opacity-100 transition">İncele</span>
    </a>
    <div class="pt-3 flex items-start justify-between gap-3">
        <div class="min-w-0">
            <p class="font-mono text-[10px] uppercase tracking-[.1em] text-tas-500">{{ $product->code }} · {{ $product->category->name ?? '' }}</p>
            <h3 class="mt-1 text-sm font-bold uppercase leading-snug tracking-tight"><a href="{{ route('product', $product) }}" class="hover:text-kirmizi">{{ $product->name }}</a></h3>
            <div class="mt-2 flex gap-1.5">
                @foreach(array_slice($product->colors ?? [], 0, 5) as $c)
                    <span class="h-3.5 w-3.5 border border-ink" style="background: {{ $c['hex'] }}" title="{{ $c['name'] }}"></span>
                @endforeach
            </div>
        </div>
        <div class="text-right shrink-0 font-mono">
            <p class="text-sm font-bold {{ $product->old_price ? 'text-kirmizi' : '' }}">{{ tl($product->price) }}</p>
            @if($product->old_price)<p class="text-xs text-tas-500 line-through">{{ tl($product->old_price) }}</p>@endif
        </div>
    </div>
</article>
