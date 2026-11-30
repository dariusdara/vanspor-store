@extends('layouts.store')
@section('title', $category->name ?? ($collection->name ?? (request('q') ? 'Arama: '.request('q') : 'Tüm Ürünler')))

@section('content')
<section class="relative bg-kemik border-b-2 border-ink overflow-hidden">
    <div class="absolute inset-0 halftone opacity-40 pointer-events-none" aria-hidden="true"></div>
    <div class="relative container-x py-10 lg:py-16">
        <nav class="font-mono text-[11px] uppercase tracking-wider text-tas-500" aria-label="Sayfa yolu"><a href="{{ route('home') }}" class="hover:text-ink">Ana sayfa</a> <span class="mx-1.5">//</span> <span class="text-ink">Mağaza</span></nav>
        <p class="eyebrow mt-5">// {{ $products->total() }} parça · hepsi özgün tasarım</p>
        <h1 class="h-display text-5xl lg:text-8xl mt-2 leading-[0.9]">{{ $category->name ?? ($collection->name ?? (request('q') ? '“'.request('q').'”' : 'Tüm ürünler')) }}</h1>
        <p class="mt-4 text-tas-700 max-w-xl text-lg">{{ $category->description ?? ($collection->tagline ?? 'Van\'dan sokağa, herkes için. Kendi tasarımımız olan baskılar, gündelik kesimler.') }}</p>
    </div>
</section>

<div class="container-x pt-8" x-data="{ filters: false }">
    <div class="flex gap-2 overflow-x-auto no-scrollbar pb-2 -mx-1 px-1">
        <a href="{{ route('shop', request()->except('kategori', 'page')) }}" class="shrink-0 h-9 px-4 inline-flex items-center font-mono text-xs font-bold uppercase tracking-wider border-2 {{ ! $category ? 'bg-ink text-asit border-ink shadow-hard-red' : 'border-ink bg-white hover:bg-ink hover:text-white' }}">Tümü</a>
        @foreach($categories as $cat)
            <a href="{{ route('shop', array_merge(request()->except('page'), ['kategori' => $cat->slug])) }}" class="shrink-0 h-9 px-4 inline-flex items-center gap-1.5 font-mono text-xs font-bold uppercase tracking-wider border-2 {{ $category?->id === $cat->id ? 'bg-ink text-asit border-ink shadow-hard-red' : 'border-ink bg-white hover:bg-ink hover:text-white' }}">{{ $cat->name }} <span class="opacity-50">{{ $cat->products_count }}</span></a>
        @endforeach
    </div>

    <form method="get" action="{{ route('shop') }}" class="mt-5 flex flex-wrap items-center gap-3 border-y-2 border-ink py-3">
        @if($category)<input type="hidden" name="kategori" value="{{ $category->slug }}">@endif
        @if(request('q'))<input type="hidden" name="q" value="{{ request('q') }}">@endif
        <p class="font-mono text-xs uppercase tracking-wider text-tas-700 mr-auto"><strong class="text-ink">{{ $products->total() }}</strong> ürün listeleniyor</p>
        <button type="button" @click="filters = !filters" class="sm:hidden h-10 px-4 border-2 border-ink font-mono text-xs font-bold uppercase tracking-wider">Filtrele</button>
        <div class="w-full sm:w-auto sm:flex items-center gap-3" :class="filters ? 'grid grid-cols-2' : 'hidden sm:flex'">
            <select name="koleksiyon" class="input h-10 sm:w-48" onchange="this.form.submit()" aria-label="Koleksiyon">
                <option value="">Tüm koleksiyonlar</option>
                @foreach($collections as $col)<option value="{{ $col->slug }}" @selected(request('koleksiyon') === $col->slug)>{{ $col->name }}</option>@endforeach
            </select>
            <input type="number" name="min" value="{{ request('min') }}" placeholder="Min ₺" min="0" class="input h-10 sm:w-24" aria-label="En düşük fiyat">
            <input type="number" name="max" value="{{ request('max') }}" placeholder="Maks ₺" min="0" class="input h-10 sm:w-24" aria-label="En yüksek fiyat">
            <select name="sirala" class="input h-10 sm:w-44" onchange="this.form.submit()" aria-label="Sırala">
                <option value="">Önerilen</option>
                <option value="yeni" @selected(request('sirala') === 'yeni')>En yeniler</option>
                <option value="populer" @selected(request('sirala') === 'populer')>Çok satanlar</option>
                <option value="fiyat-artan" @selected(request('sirala') === 'fiyat-artan')>Fiyat: artan</option>
                <option value="fiyat-azalan" @selected(request('sirala') === 'fiyat-azalan')>Fiyat: azalan</option>
            </select>
            <button class="btn-primary h-10 col-span-2">Uygula</button>
        </div>
    </form>

    @if($products->count())
        <div class="mt-8 grid grid-cols-2 lg:grid-cols-4 gap-x-4 gap-y-10 lg:gap-x-6">
            @foreach($products as $product)
                @include('partials.product-card')
            @endforeach
        </div>
        <div class="mt-14">{{ $products->links('partials.pagination') }}</div>
    @else
        <div class="my-12 py-20 text-center border-2 border-dashed border-ink bg-white">
            <p class="h-display text-5xl">Burada kimse yok.</p>
            <p class="mt-3 text-tas-700">Farklı bir arama veya filtre deneyin.</p>
            <a href="{{ route('shop') }}" class="btn-primary mt-6">Tüm ürünler</a>
        </div>
    @endif
</div>
@endsection
