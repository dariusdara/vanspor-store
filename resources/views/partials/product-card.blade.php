@php($second = $product->secondImageUrl())
<article class="group relative">
    <a href="{{ route('product', $product) }}" class="block relative overflow-hidden bg-tas-100 card-img">
        <img src="{{ $product->imageUrl() }}" alt="{{ $product->name }}" loading="lazy" decoding="async" width="800" height="1000"
             class="absolute inset-0 h-full w-full object-cover transition-opacity duration-300 {{ $second ? 'group-hover:opacity-0' : '' }}">
        @if($second)
            <img src="{{ $second }}" alt="" aria-hidden="true" loading="lazy" decoding="async" width="800" height="1000" class="absolute inset-0 h-full w-full object-cover opacity-0 transition-opacity duration-300 group-hover:opacity-100">
        @endif
        <div class="absolute top-3 left-3 flex flex-col items-start gap-1.5">
            @if($product->discountPercent())<span class="badge bg-kirmizi text-white">-%{{ $product->discountPercent() }}</span>@endif
            @if($product->is_new)<span class="badge bg-white text-ink">Yeni</span>@endif
            @if($product->is_bestseller)<span class="badge bg-ink text-white">Çok satan</span>@endif
        </div>
        <span class="absolute top-3 right-3 badge bg-white/80 text-tas-700 backdrop-blur">Demo</span>
        <span class="absolute inset-x-3 bottom-3 hidden sm:flex btn-primary h-10 text-xs translate-y-3 opacity-0 group-hover:translate-y-0 group-hover:opacity-100 transition">İncele</span>
    </a>
    <div class="pt-3.5 flex items-start justify-between gap-3">
        <div class="min-w-0">
            <p class="text-[11px] uppercase tracking-wider text-tas-500">{{ $product->category->name ?? '' }}</p>
            <h3 class="mt-0.5 text-sm font-semibold leading-snug"><a href="{{ route('product', $product) }}" class="hover:text-kirmizi">{{ $product->name }}</a></h3>
            <div class="mt-2 flex gap-1.5">
                @foreach(array_slice($product->colors ?? [], 0, 5) as $c)
                    <span class="h-3.5 w-3.5 rounded-full ring-1 ring-black/15" style="background: {{ $c['hex'] }}" title="{{ $c['name'] }}"></span>
                @endforeach
            </div>
        </div>
        <div class="text-right shrink-0">
            <p class="text-sm font-bold {{ $product->old_price ? 'text-kirmizi' : '' }}">{{ tl($product->price) }}</p>
            @if($product->old_price)<p class="text-xs text-tas-500 line-through">{{ tl($product->old_price) }}</p>@endif
        </div>
    </div>
</article>
