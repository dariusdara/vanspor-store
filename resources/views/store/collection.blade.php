@extends('layouts.store')
@section('title', $collection->name)

@section('content')
<section class="relative bg-ink text-white overflow-hidden">
    @if($collection->image)<img src="{{ asset($collection->image) }}" alt="" class="absolute inset-0 h-full w-full object-cover opacity-45">@endif
    <div class="absolute inset-0 bg-gradient-to-r from-black/90 via-black/60 to-black/10"></div>
    <div class="relative container-x py-20 lg:py-28">
        <nav class="text-xs text-white/60"><a href="{{ route('home') }}" class="hover:text-white">Ana sayfa</a> <span class="mx-1.5">/</span> Koleksiyon</nav>
        <p class="eyebrow text-kirmizi mt-6">Koleksiyon · {{ $products->total() }} ürün</p>
        <h1 class="h-display text-5xl lg:text-7xl mt-3">{{ $collection->name }}</h1>
        <p class="mt-4 text-xl font-semibold text-white/90">{{ $collection->tagline }}</p>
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
