@extends('layouts.store')

@section('content')
{{-- 3. Hero banner --}}
@php($heroProducts = \App\Models\Product::published()->where('is_featured', true)->whereIn('category_id', \App\Models\Category::whereIn('slug', ['hoodie', 'oversize-tisort', 'esofman', 'ozel-koleksiyon'])->pluck('id'))->limit(max(1, $banners->count()))->get())
<section class="relative bg-ink text-white overflow-hidden" x-data="{ i: 0, n: {{ max(1, $banners->count()) }}, t: null, go(k){ this.i = (k + this.n) % this.n }, start(){ this.t = setInterval(() => this.go(this.i + 1), 7000) }, stop(){ clearInterval(this.t) } }" x-init="start()" @mouseenter="stop()" @mouseleave="start()">
    @forelse($banners as $k => $b)
        <div class="relative {{ $k ? 'absolute inset-0' : '' }}" x-show="i === {{ $k }}" @if($k) x-cloak @endif x-transition:enter="transition-opacity duration-500" x-transition:enter-start="opacity-0" x-transition:leave="transition-opacity duration-300 absolute inset-0" x-transition:leave-end="opacity-0">
            @if($b->image)<img src="{{ asset($b->image) }}" alt="" class="absolute inset-0 h-full w-full object-cover" @if($k) loading="lazy" @else fetchpriority="high" @endif>@endif
            <div class="absolute inset-0 bg-gradient-to-r from-black/80 via-black/45 to-transparent"></div>
            <div class="relative container-x grid lg:grid-cols-12 items-center min-h-[620px] lg:min-h-[720px] py-16">
                <div class="lg:col-span-7 max-w-2xl">
                    @if($b->eyebrow)<p class="eyebrow text-white/80 flex items-center gap-3"><span class="h-px w-10 bg-kirmizi"></span>{{ $b->eyebrow }}</p>@endif
                    <h1 class="h-display text-[44px] leading-[.95] sm:text-6xl lg:text-[84px] mt-5">{{ $k === 0 && setting('hero_slogan') ? setting('hero_slogan') : $b->title }}</h1>
                    @if($b->subtitle)<p class="mt-6 text-base sm:text-lg text-white/80 max-w-lg">{{ $b->subtitle }}</p>@endif
                    <div class="mt-9 flex flex-wrap gap-3">
                        @if($b->button_text)<a href="{{ $b->button_url ?: route('shop') }}" class="btn-red">{{ $b->button_text }} @include('partials.icon', ['name' => 'arrow', 'class' => 'h-4 w-4'])</a>@endif
                        <a href="{{ route('shop', ['sirala' => 'populer']) }}" class="btn-outline-light">Çok Satanlar</a>
                    </div>
                </div>
                @if($hp = $heroProducts[$k] ?? $heroProducts->first())
                <a href="{{ route('product', $hp) }}" class="hidden lg:block lg:col-span-5 relative group">
                    <div class="relative mx-auto w-[88%] aspect-[4/5] shadow-2xl ring-1 ring-white/10 overflow-hidden">
                        <img src="{{ $hp->imageUrl() }}" alt="{{ $hp->name }}" class="h-full w-full object-cover group-hover:scale-[1.02] transition duration-500">
                    </div>
                    <div class="absolute -bottom-5 left-0 bg-white text-ink px-5 py-4 shadow-xl">
                        <p class="text-[10px] uppercase tracking-widest2 text-tas-500">Öne çıkan</p>
                        <p class="font-semibold text-sm mt-1">{{ $hp->name }}</p>
                        <p class="text-sm font-bold text-kirmizi">{{ tl($hp->price) }}</p>
                    </div>
                </a>
                @endif
            </div>
        </div>
    @empty
        <div class="container-x py-32"><h1 class="h-display text-6xl">{{ setting('hero_slogan') }}</h1></div>
    @endforelse
    @if($banners->count() > 1)
        <div class="absolute bottom-6 inset-x-0 z-10">
            <div class="container-x flex items-center gap-3">
                @foreach($banners as $k => $b)
                    <button type="button" @click="go({{ $k }})" class="h-1 transition-all" :class="i === {{ $k }} ? 'w-12 bg-white' : 'w-6 bg-white/40 hover:bg-white/70'" aria-label="Banner {{ $k + 1 }}"></button>
                @endforeach
                <span class="ml-auto hidden sm:flex gap-2">
                    <button type="button" @click="go(i - 1)" class="h-10 w-10 grid place-items-center border border-white/30 hover:bg-white hover:text-ink" aria-label="Önceki"><span class="rotate-180">@include('partials.icon', ['name' => 'chev', 'class' => 'h-4 w-4'])</span></button>
                    <button type="button" @click="go(i + 1)" class="h-10 w-10 grid place-items-center border border-white/30 hover:bg-white hover:text-ink" aria-label="Sonraki">@include('partials.icon', ['name' => 'chev', 'class' => 'h-4 w-4'])</button>
                </span>
            </div>
        </div>
    @endif
</section>

{{-- Güven bandı --}}
<section class="border-b border-tas-200 bg-white">
    <div class="container-x grid grid-cols-2 lg:grid-cols-4 divide-x divide-tas-200">
        @foreach([['truck', tl(setting('free_shipping_limit')).' üzeri ücretsiz kargo', 'Örnek kampanya'], ['shield', 'Kart bilgisi istenmez', 'Demo sipariş sistemi'], ['refresh', '14 gün iade', 'Temsilî politika'], ['heart', 'Özgün tasarımlar', 'Van\'dan ilham']] as [$ic, $t, $s])
            <div class="flex items-center gap-3 py-5 px-3 lg:px-6 {{ $loop->index > 1 ? 'border-t lg:border-t-0 border-tas-200' : '' }}">
                <span class="text-bordo shrink-0">@include('partials.icon', ['name' => $ic, 'class' => 'h-6 w-6'])</span>
                <div><p class="text-xs sm:text-sm font-semibold leading-tight">{{ $t }}</p><p class="text-[11px] text-tas-500 mt-0.5">{{ $s }}</p></div>
            </div>
        @endforeach
    </div>
</section>

{{-- 4. Öne çıkan koleksiyonlar --}}
<section class="container-x pt-20 lg:pt-28">
    @include('partials.section-head', ['eyebrow' => 'Koleksiyonlar', 'title' => 'Şehrin hikâyeleri', 'link' => route('shop'), 'linkText' => 'Tüm ürünler'])
    <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4 lg:grid-rows-2 lg:h-[680px]">
        @foreach($collections->take(5) as $i => $col)
            <a href="{{ route('collection', $col) }}" class="group relative overflow-hidden bg-ink text-white {{ $i === 0 ? 'sm:col-span-2 lg:row-span-2 min-h-[420px]' : 'min-h-[300px]' }}">
                <img src="{{ asset($col->image) }}" alt="" loading="lazy" class="absolute inset-0 h-full w-full object-cover transition duration-700 group-hover:scale-105">
                <div class="absolute inset-0 bg-gradient-to-t from-black/85 via-black/20 to-transparent"></div>
                <div class="absolute inset-x-0 bottom-0 p-6 lg:p-8">
                    <p class="eyebrow text-white/70">{{ $col->products_count }} ürün</p>
                    <h3 class="h-display {{ $i === 0 ? 'text-4xl lg:text-5xl' : 'text-2xl' }} mt-2">{{ $col->name }}</h3>
                    <p class="mt-2 text-sm text-white/75 max-w-sm">{{ $col->tagline }}</p>
                    <span class="mt-4 inline-flex items-center gap-2 text-xs font-semibold uppercase tracking-wider border-b border-white/60 pb-1 group-hover:border-kirmizi">Keşfet @include('partials.icon', ['name' => 'arrow', 'class' => 'h-3.5 w-3.5'])</span>
                </div>
            </a>
        @endforeach
    </div>
</section>

{{-- Kategori şeridi --}}
<section class="pt-20">
    <div class="container-x">
        <div class="flex gap-3 overflow-x-auto no-scrollbar snap-x pb-2">
            @foreach($categories as $cat)
                <a href="{{ route('shop', ['kategori' => $cat->slug]) }}" class="snap-start shrink-0 w-32 sm:w-36 group">
                    <div class="aspect-square overflow-hidden bg-tas-100"><img src="{{ asset($cat->image) }}" alt="" loading="lazy" class="h-full w-full object-cover group-hover:scale-105 transition duration-500"></div>
                    <p class="mt-2 text-xs font-semibold uppercase tracking-wider">{{ $cat->name }}</p>
                    <p class="text-[11px] text-tas-500">{{ $cat->products_count }} ürün</p>
                </a>
            @endforeach
        </div>
    </div>
</section>

{{-- 5. Çok satanlar --}}
<section class="container-x pt-20 lg:pt-24">
    @include('partials.section-head', ['eyebrow' => 'En sevilenler', 'title' => 'Çok satanlar', 'link' => route('shop', ['sirala' => 'populer'])])
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-x-4 gap-y-10 lg:gap-x-6">
        @foreach($bestsellers as $product)
            @include('partials.product-card')
        @endforeach
    </div>
</section>

{{-- 6. Yeni gelenler --}}
<section class="pt-20 lg:pt-28" x-data>
    <div class="container-x">
        <div class="flex items-end justify-between gap-6 mb-8">
            <div><p class="eyebrow text-kirmizi">Taze baskı</p><h2 class="h-display text-3xl sm:text-4xl lg:text-5xl mt-2">Yeni gelenler</h2></div>
            <div class="flex gap-2">
                <button type="button" @click="$refs.rail.scrollBy({ left: -$refs.rail.clientWidth * .8, behavior: 'smooth' })" class="h-11 w-11 grid place-items-center border border-ink hover:bg-ink hover:text-white" aria-label="Geri"><span class="rotate-180">@include('partials.icon', ['name' => 'chev', 'class' => 'h-4 w-4'])</span></button>
                <button type="button" @click="$refs.rail.scrollBy({ left: $refs.rail.clientWidth * .8, behavior: 'smooth' })" class="h-11 w-11 grid place-items-center border border-ink hover:bg-ink hover:text-white" aria-label="İleri">@include('partials.icon', ['name' => 'chev', 'class' => 'h-4 w-4'])</button>
            </div>
        </div>
    </div>
    <div x-ref="rail" class="flex gap-4 lg:gap-6 overflow-x-auto no-scrollbar snap-x px-4 sm:px-6 lg:px-[max(2.5rem,calc((100vw-1400px)/2+2.5rem))] scroll-px-4">
        @foreach($newArrivals as $product)
            <div class="snap-start shrink-0 w-[68%] sm:w-[42%] lg:w-[23%]">@include('partials.product-card')</div>
        @endforeach
    </div>
</section>

{{-- 7. Özel tasarım koleksiyonu --}}
@if($special)
<section class="mt-24 lg:mt-32 bg-ink text-white">
    <div class="container-x grid lg:grid-cols-12 gap-10 py-20 lg:py-28">
        <div class="lg:col-span-5 flex flex-col">
            <p class="eyebrow text-kirmizi">Özel tasarım koleksiyonu</p>
            <h2 class="h-display text-5xl lg:text-7xl mt-4">{{ $special->name }}</h2>
            <p class="mt-6 text-white/70 text-lg max-w-md">{{ $special->description }}</p>
            <dl class="mt-10 grid grid-cols-3 gap-6 border-t border-white/15 pt-8 max-w-md">
                <div><dt class="text-[11px] uppercase tracking-wider text-white/50">Tasarım</dt><dd class="font-display text-3xl mt-1">%100</dd><dd class="text-xs text-white/60">özgün</dd></div>
                <div><dt class="text-[11px] uppercase tracking-wider text-white/50">Plaka</dt><dd class="font-display text-3xl mt-1">65</dd><dd class="text-xs text-white/60">imza motif</dd></div>
                <div><dt class="text-[11px] uppercase tracking-wider text-white/50">Üretim</dt><dd class="font-display text-3xl mt-1">Sınırlı</dd><dd class="text-xs text-white/60">planlanan</dd></div>
            </dl>
            <a href="{{ route('collection', $special) }}" class="btn-red mt-10 self-start">Koleksiyonu gör @include('partials.icon', ['name' => 'arrow', 'class' => 'h-4 w-4'])</a>
        </div>
        <div class="lg:col-span-7 grid grid-cols-2 gap-4">
            @foreach($special->products as $p)
                <a href="{{ route('product', $p) }}" class="group relative block overflow-hidden aspect-[4/5] bg-ink-800">
                    <img src="{{ $p->imageUrl() }}" alt="{{ $p->name }}" loading="lazy" class="h-full w-full object-cover group-hover:scale-[1.03] transition duration-500">
                    <div class="absolute inset-x-0 bottom-0 p-4 bg-gradient-to-t from-black/80 to-transparent">
                        <p class="text-sm font-semibold">{{ $p->name }}</p><p class="text-xs text-white/70">{{ tl($p->price) }}</p>
                    </div>
                </a>
            @endforeach
        </div>
    </div>
</section>
@endif

{{-- 8. Van ve taraftar kültürü --}}
<section class="container-x pt-24 lg:pt-32">
    <div class="grid lg:grid-cols-12 gap-10 items-end">
        <div class="lg:col-span-6">
            <p class="eyebrow text-kirmizi">Van ve taraftar kültürü</p>
            <h2 class="h-display text-4xl sm:text-5xl lg:text-6xl mt-3">Bir göl, bir kale,<br>bir tribün ve<br><span class="text-kirmizi">binlerce ses.</span></h2>
        </div>
        <p class="lg:col-span-5 lg:col-start-8 text-tas-700 text-lg leading-relaxed">Vanspor Store tasarımları; Van Gölü'nün dalgalarından, binlerce yıllık kalenin surlarından, iki renkli gözleriyle Van kedisinden ve tribünde omuz omuza duran taraftarın enerjisinden doğar. Her ürün, şehre ve onu seven insanlara bir selamdır.</p>
    </div>
    <div class="mt-14 grid sm:grid-cols-2 lg:grid-cols-4 gap-px bg-tas-200 border border-tas-200">
        @foreach([['01', 'Göl', 'Türkiye\'nin en büyük gölü; dalga ve gün batımı motifleri.', 'gol-serisi'], ['02', 'Kale', 'Surların silüeti, şehrin binlerce yıllık hafızası.', 'tarihi-van'], ['03', 'Tribün', 'Meşale, atkı ve tezahürat; maç günü enerjisi.', 'tribun-kulturu'], ['04', 'Kedi', 'Mavi ve kehribar gözler: şehrin en sevimli elçisi.', 'van-kedisi']] as [$n, $t, $d, $slug])
            <a href="{{ route('collection', $slug) }}" class="group bg-kemik p-8 hover:bg-white transition">
                <span class="font-display text-5xl text-tas-300 group-hover:text-kirmizi transition">{{ $n }}</span>
                <h3 class="h-display text-2xl mt-6">{{ $t }}</h3>
                <p class="mt-3 text-sm text-tas-700 leading-relaxed">{{ $d }}</p>
                <span class="mt-6 inline-flex items-center gap-2 text-xs font-semibold uppercase tracking-wider">Seriye git @include('partials.icon', ['name' => 'arrow', 'class' => 'h-3.5 w-3.5'])</span>
            </a>
        @endforeach
    </div>
</section>

{{-- 9. Kampanya alanı --}}
@php($box = \App\Models\Product::published()->where('code', 'VS-MK-001')->first() ?? \App\Models\Product::published()->first())
<section class="container-x pt-24 lg:pt-32">
    <div class="relative overflow-hidden bg-kirmizi text-white grid lg:grid-cols-2">
        <div class="p-8 sm:p-12 lg:p-16 flex flex-col justify-center relative z-10">
            <span class="badge bg-white text-kirmizi self-start">Örnek kampanya</span>
            <h2 class="h-display text-4xl sm:text-5xl lg:text-6xl mt-5">Gurbetteki<br>Vanlıya<br>memleket kutusu.</h2>
            <p class="mt-5 text-white/85 max-w-md">Atkı, kupa, sticker ve el yazısı notunla hazırlanan kutu kapına gelsin. Demo kampanya: kutularda ücretsiz kargo ve hediye kartpostal.</p>
            <div class="mt-8 flex flex-wrap gap-3">
                <a href="{{ route('shop', ['kategori' => 'memleket-kutusu']) }}" class="btn bg-ink text-white hover:bg-bordo">Kutuları incele</a>
                @if($box)<a href="{{ route('product', $box) }}" class="btn-outline-light">{{ tl($box->price) }}'den başlayan</a>@endif
            </div>
        </div>
        @if($box)
            <div class="relative min-h-[360px] lg:min-h-[520px]"><img src="{{ $box->imageUrl() }}" alt="{{ $box->name }}" loading="lazy" class="absolute inset-0 h-full w-full object-cover"></div>
        @endif
    </div>
</section>

{{-- 10. E-posta bülteni --}}
<section class="container-x pt-24 lg:pt-32">
    <div class="border-y border-ink py-14 lg:py-20 grid lg:grid-cols-2 gap-10 items-center">
        <div>
            <p class="eyebrow text-kirmizi">Bülten</p>
            <h2 class="h-display text-4xl lg:text-5xl mt-3">Yeni seri çıkınca<br>ilk sen duy.</h2>
        </div>
        <form method="post" action="{{ route('newsletter') }}" class="w-full">
            @csrf
            <label for="nl-email" class="sr-only">E-posta adresi</label>
            <div class="flex flex-col sm:flex-row gap-2">
                <input id="nl-email" type="email" name="email" required maxlength="160" placeholder="E-posta adresin" class="input h-14 flex-1">
                <button class="btn-primary h-14 px-8">Kaydol</button>
            </div>
            <p class="mt-3 text-xs text-tas-500">Demo bülten: adresin yalnızca veritabanına kaydedilir, e-posta gönderilmez. İstediğin an yönetim panelinden silinebilir.</p>
        </form>
    </div>
</section>
@endsection
