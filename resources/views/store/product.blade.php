@extends('layouts.store')
@section('title', $product->name)
@section('description', (string) $product->short_description)

@section('content')
@php($gallery = $product->gallery())
@php($viewNames = ['front' => 'Ön görünüş', 'back' => 'Arka görünüş', 'detail' => 'Detay'])
<div class="container-x pt-6">
    <nav class="font-mono text-[11px] uppercase tracking-[.06em] text-tas-500" aria-label="Sayfa yolu">
        <a href="{{ route('home') }}" class="hover:text-ink">Ana sayfa</a> <span class="mx-1.5">/</span>
        <a href="{{ route('shop', ['kategori' => $product->category->slug]) }}" class="hover:text-ink">{{ $product->category->name }}</a> <span class="mx-1.5">/</span>
        <span class="text-ink">{{ $product->name }}</span>
    </nav>
</div>

<section class="container-x pt-6 grid lg:grid-cols-12 gap-8 lg:gap-14"
    x-data="{
        g: @js($gallery),
        c: {{ max(0, (int) collect($gallery)->search(fn ($g) => $g['color'] === old('color'))) }},
        v: 'front',
        size: @js(old('size', count($product->sizes ?? []) === 1 ? $product->sizes[0] : '')),
        qty: 1,
        get cur() { return this.g[this.c] },
        get img() { return this.cur.views[this.v] || Object.values(this.cur.views)[0] },
        setColor(i) { this.c = i; if (!this.cur.views[this.v]) this.v = Object.keys(this.cur.views)[0] }
    }">
    {{-- Galeri --}}
    <div class="lg:col-span-7">
        <div class="grid grid-cols-[72px_1fr] sm:grid-cols-[88px_1fr] gap-3 lg:gap-4">
            <div class="flex flex-col gap-3">
                <template x-for="(url, key) in cur.views" :key="key">
                    <button type="button" @click="v = key" class="relative aspect-[4/5] overflow-hidden bg-white border-2 transition" :class="v === key ? 'border-ink shadow-hard-sm' : 'border-tas-300 opacity-70 hover:opacity-100 hover:border-ink'" :aria-label="{{ Js::from($viewNames) }}[key]">
                        <img :src="url" alt="" class="h-full w-full object-cover">
                    </button>
                </template>
            </div>
            <div class="relative aspect-[4/5] bg-white overflow-hidden border-2 border-ink">
                <img :src="img" src="{{ $gallery[0]['views']['front'] ?? $product->imageUrl() }}" alt="{{ $product->name }}" class="h-full w-full object-cover" width="800" height="1000" fetchpriority="high">
                <span class="absolute bottom-4 left-4 badge bg-white text-ink border border-ink" x-text="{{ Js::from($viewNames) }}[v] + ' · ' + cur.color"></span>
                <div class="absolute top-4 left-4 flex flex-col gap-1.5">
                    @if($product->discountPercent())<span class="badge bg-kirmizi text-white -rotate-3">-%{{ $product->discountPercent() }}</span>@endif
                    @if($product->is_new)<span class="badge bg-asit text-ink border border-ink rotate-2">Yeni drop</span>@endif
                </div>
            </div>
        </div>
        <p class="mt-3 font-mono text-[10px] text-tas-500 flex items-start gap-1.5 leading-relaxed">@include('partials.icon', ['name' => 'info', 'class' => 'h-3.5 w-3.5']) Görseller temsilî ürün fotoğraflarıdır: baskı tasarımları Vanspor resmî mağaza demosu için özgün olarak çizildi, temel fotoğraflar Pexels lisanslıdır.</p>
    </div>

    {{-- Bilgi --}}
    <div class="lg:col-span-5 lg:sticky lg:top-24 self-start">
        <div class="flex items-center gap-2 flex-wrap">
            <span class="badge bg-asit text-ink border border-ink">{{ $product->status }}</span>
            @if($product->is_bestseller)<span class="badge bg-ink text-white">Çok satan</span>@endif
            <span class="font-mono text-[11px] text-tas-500">Kod: {{ $product->code }}</span>
        </div>
        <h1 class="h-display text-5xl sm:text-6xl lg:text-7xl mt-4">{{ $product->name }}</h1>
        <p class="mt-2 text-tas-700">{{ $product->short_description }}</p>
        <div class="mt-5 flex items-baseline gap-3">
            <span class="font-mono text-3xl font-bold {{ $product->old_price ? 'text-kirmizi' : '' }}">{{ tl($product->price) }}</span>
            @if($product->old_price)
                <span class="font-mono text-lg text-tas-500 line-through">{{ tl($product->old_price) }}</span>
                <span class="badge bg-kirmizi text-white -rotate-2">{{ tl($product->old_price - $product->price) }} indirim</span>
            @endif
        </div>
        <p class="text-xs text-tas-500 mt-1">KDV dahil örnek fiyattır.</p>

        <form method="post" action="{{ route('cart.add') }}" class="mt-8 space-y-7">
            @csrf
            <input type="hidden" name="product_id" value="{{ $product->id }}">
            <input type="hidden" name="color" :value="cur.color" value="{{ $gallery[0]['color'] }}">
            @if(count($product->colors ?? []))
            <div>
                <p class="label">Renk: <span class="normal-case tracking-normal text-ink" x-text="cur.color"></span></p>
                <div class="flex flex-wrap gap-2.5">
                    <template x-for="(item, i) in g" :key="i">
                        <button type="button" @click="setColor(i)" class="h-11 w-11 border-2 transition" :class="c === i ? 'border-ink shadow-hard-sm -translate-x-0.5 -translate-y-0.5' : 'border-tas-300 hover:border-ink'" :style="`background:${item.hex}`" :aria-label="item.color" :aria-pressed="c === i"></button>
                    </template>
                </div>
            </div>
            @endif

            @if(count($product->sizes ?? []))
            <div>
                <div class="flex items-center justify-between"><p class="label">{{ in_array($product->category->slug, ['telefon-kilifi']) ? 'Model' : 'Beden / Seçenek' }}</p></div>
                <div class="grid grid-cols-3 sm:grid-cols-4 gap-2">
                    @foreach($product->sizes as $s)
                        <label class="cursor-pointer">
                            <input type="radio" name="size" value="{{ $s }}" x-model="size" class="peer sr-only" @checked(old('size') === $s) required>
                            <span class="h-11 px-2 flex items-center justify-center font-mono text-sm font-bold border-2 border-tas-300 bg-white peer-checked:bg-ink peer-checked:text-white peer-checked:border-ink hover:border-ink peer-focus-visible:ring-2 peer-focus-visible:ring-kirmizi transition text-center leading-tight">{{ $s }}</span>
                        </label>
                    @endforeach
                </div>
                @error('size')<p class="mt-2 text-sm text-kirmizi">{{ $message }}</p>@enderror
                @if($product->size_info)<p class="mt-2 text-xs text-tas-500">{{ $product->size_info }}</p>@endif
            </div>
            @endif

            <div class="flex gap-3">
                <div class="flex items-center border-2 border-ink bg-white h-14">
                    <button type="button" @click="qty = Math.max(1, qty - 1)" class="h-full w-11 grid place-items-center hover:bg-tas-100" aria-label="Azalt">@include('partials.icon', ['name' => 'minus', 'class' => 'h-4 w-4'])</button>
                    <input type="number" name="qty" x-model.number="qty" value="1" min="1" max="10" class="w-12 h-full text-center bg-transparent outline-none font-semibold" aria-label="Adet">
                    <button type="button" @click="qty = Math.min(10, qty + 1)" class="h-full w-11 grid place-items-center hover:bg-tas-100" aria-label="Arttır">@include('partials.icon', ['name' => 'plus', 'class' => 'h-4 w-4'])</button>
                </div>
                @if($product->stock > 0)
                    <button class="btn-primary h-14 flex-1">@include('partials.icon', ['name' => 'bag', 'class' => 'h-5 w-5']) Sepete ekle</button>
                @else
                    <button disabled class="btn-primary h-14 flex-1">Stokta yok</button>
                @endif
            </div>
            <p class="text-xs text-tas-500 -mt-3">@if($product->stock > 0 && $product->stock < 15)<span class="text-kirmizi font-semibold">Son {{ $product->stock }} adet!</span> · @endif Demo sipariş: ödeme ve kart bilgisi alınmaz.</p>
        </form>

        <div class="mt-8 grid grid-cols-3 gap-0.5 bg-ink border-2 border-ink text-center">
            @foreach([['truck', 'Hızlı kargo', 'temsilî'], ['refresh', '14 gün iade', 'temsilî'], ['shield', 'Güvenli demo', 'kart yok']] as [$ic, $t, $s])
                <div class="bg-white py-4 px-2"><span class="inline-grid place-items-center h-8 w-8 bg-ink text-asit">@include('partials.icon', ['name' => $ic, 'class' => 'h-5 w-5'])</span><p class="text-xs font-bold uppercase mt-2">{{ $t }}</p><p class="font-mono text-[10px] text-tas-500">{{ $s }}</p></div>
            @endforeach
        </div>

        <div class="mt-8 divide-y-2 divide-ink border-y-2 border-ink" x-data="{ o: 'aciklama' }">
            @foreach(['aciklama' => 'Ürün açıklaması', 'ozellik' => 'Ürün özellikleri', 'koleksiyon' => 'Koleksiyon bilgisi'] as $k => $t)
                <div>
                    <button type="button" @click="o = o === '{{ $k }}' ? '' : '{{ $k }}'" class="w-full flex items-center justify-between py-4 font-mono text-xs font-bold uppercase tracking-[.1em]" :aria-expanded="o === '{{ $k }}'">{{ $t }} <span class="transition" :class="o === '{{ $k }}' && 'rotate-180'">@include('partials.icon', ['name' => 'chevdown', 'class' => 'h-4 w-4'])</span></button>
                    <div x-show="o === '{{ $k }}'" class="pb-5 text-sm text-tas-700 leading-relaxed" @if($k !== 'aciklama') x-cloak @endif>
                        @if($k === 'aciklama')
                            {!! nl2br(e($product->description)) !!}
                        @elseif($k === 'ozellik')
                            <ul class="space-y-2">
                                @foreach($product->features ?? [] as $f)<li class="flex gap-2"><span class="text-kirmizi mt-0.5">@include('partials.icon', ['name' => 'check', 'class' => 'h-4 w-4', 'sw' => 2.2])</span>{{ $f }}</li>@endforeach
                                <li class="flex gap-2"><span class="text-kirmizi mt-0.5">@include('partials.icon', ['name' => 'check', 'class' => 'h-4 w-4', 'sw' => 2.2])</span>Ürün kodu: {{ $product->code }}</li>
                            </ul>
                        @else
                            @forelse($product->collections as $col)
                                <a href="{{ route('collection', $col) }}" class="flex items-center gap-4 py-2 group">
                                    <img src="{{ media($col->image) }}" alt="" class="h-16 w-14 object-cover bg-white border-2 border-ink" loading="lazy">
                                    <span><span class="block font-semibold text-ink group-hover:text-kirmizi">{{ $col->name }}</span><span class="text-xs">{{ $col->tagline }}</span></span>
                                </a>
                            @empty
                                Bu ürün bir koleksiyona bağlı değil.
                            @endforelse
                        @endif
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

@if($similar->count())
<section class="container-x pt-24">
    @include('partials.section-head', ['eyebrow' => 'Bununla iyi gider', 'title' => 'Benzer ürünler', 'link' => route('shop', ['kategori' => $product->category->slug])])
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-x-4 gap-y-10 lg:gap-x-6">
        @foreach($similar as $product)
            @include('partials.product-card')
        @endforeach
    </div>
</section>
@endif
@endsection
