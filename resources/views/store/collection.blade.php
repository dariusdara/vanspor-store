@extends('layouts.store')
@section('title', $collection->name)

@section('content')
<section class="relative bg-ink text-white overflow-hidden border-b-2 border-ink">
    @if($collection->image)<img src="{{ asset($collection->image) }}" alt="" class="absolute inset-0 h-full w-full object-cover opacity-45">@endif
    <div class="absolute inset-0 bg-gradient-to-r from-black/90 via-black/60 to-black/10"></div>
    <div class="absolute inset-0 grain opacity-30 pointer-events-none" aria-hidden="true"></div>
    <div class="relative container-x py-20 lg:py-28">
        <nav class="font-mono text-[11px] uppercase tracking-wider text-white/60"><a href="{{ route('home') }}" class="hover:text-white">Ana sayfa</a> <span class="mx-1.5">//</span> Koleksiyon</nav>
        <p class="eyebrow text-asit mt-6">// Koleksiyon · {{ $products->total() }} ürün</p>
        <h1 class="h-display text-6xl lg:text-9xl mt-3 leading-[0.88]">{{ $collection->name }}</h1>
        <p class="mt-5 inline-block bg-kirmizi px-3 py-1 font-display uppercase text-xl lg:text-2xl -rotate-1">{{ $collection->tagline }}</p>
        <p class="mt-4 max-w-xl text-white/70">{{ $collection->description }}</p>
    </div>
</section>
<div class="container-x pt-12">
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-x-4 gap-y-10 lg:gap-x-6">
        @forelse($products as $product)
            @include('partials.product-card')
        @empty
            <p class="col-span-full py-20 text-center text-tas-700">Bu koleksiyonda henüz ürün yok.</p>
        @endforelse
    </div>
    <div class="mt-14">{{ $products->links('partials.pagination') }}</div>
</div>
@endsection
