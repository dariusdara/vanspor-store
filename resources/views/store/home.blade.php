@extends('layouts.store')

@section('content')
{{-- 3. Hero: tipografi ağırlıklı, ürün kolajlı slider --}}
@php($heroPool = \App\Models\Product::published()->where('is_featured', true)->whereIn('category_id', \App\Models\Category::whereIn('slug', ['hoodie', 'oversize-tisort', 'esofman', 'ozel-koleksiyon', 'sweatshirt', 'sapka'])->pluck('id'))->limit(9)->get())
@php($slideCount = max(1, $banners->count()))
<section class="relative bg-ink text-white overflow-hidden grain border-b-2 border-ink" x-data="{ i: 0, n: {{ $slideCount }}, t: null, go(k){ this.i = (k + this.n) % this.n }, start(){ if (this.n > 1) this.t = setInterval(() => this.go(this.i + 1), 7000) }, stop(){ clearInterval(this.t) } }" x-init="start()" @mouseenter="stop()" @mouseleave="start()">
    <div class="absolute inset-0 halftone text-white/[.06]" aria-hidden="true"></div>
    @forelse($banners as $k => $b)
        @php($trio = $heroPool->count() ? collect([0, 1, 2])->map(fn ($j) => $heroPool[($k * 3 + $j) % $heroPool->count()]) : collect())
        <div class="relative {{ $k ? 'absolute inset-0' : '' }}" x-show="i === {{ $k }}" @if($k) x-cloak @endif x-transition:enter="transition-opacity duration-500" x-transition:enter-start="opacity-0" x-transition:leave="transition-opacity duration-300 absolute inset-0" x-transition:leave-end="opacity-0">
            @if($b->image)<img src="{{ asset($b->image) }}" alt="" class="absolute inset-0 h-full w-full object-cover opacity-25 mix-blend-luminosity grayscale" @if($k) loading="lazy" @else fetchpriority="high" @endif>@endif
            <div class="relative z-[2] container-x grid lg:grid-cols-12 gap-10 items-center min-h-[640px] lg:min-h-[740px] py-14 lg:py-16">
                <div class="lg:col-span-7">
                    <div class="flex flex-wrap items-center gap-3">
                        <span class="sticker bg-asit text-ink border-asit shadow-none -rotate-2">Drop {{ str_pad($k + 1, 2, '0', STR_PAD_LEFT) }}</span>
                        @if($b->eyebrow)<p class="eyebrow text-white/70">{{ $b->eyebrow }}</p>@endif
                    </div>
                    @php($headline = $k === 0 && setting('hero_slogan') ? setting('hero_slogan') : $b->title)
                    @php($words = preg_split('/\s+/u', trim($headline)))
                    <h1 class="h-display mt-6 text-[64px] sm:text-[96px] lg:text-[132px] xl:text-[150px] leading-[.92]">
                        <span class="sr-only">{{ $headline }}</span>
                        <span aria-hidden="true">
                        @foreach($words as $wi => $w)
                            @if($wi === count($words) - 1 && count($words) > 1)
                                <span class="block text-kirmizi">{{ $w }}</span>
                            @elseif($wi === 1 && count($words) > 2)
                                <span class="text-outline-white">{{ $w }}</span>
                            @else
                                <span>{{ $w }}</span>
                            @endif
                        @endforeach
                        </span>
                    </h1>
                    @if($b->subtitle)<p class="mt-7 text-base sm:text-lg text-white/80 max-w-lg">{{ $b->subtitle }}</p>@endif
                    <div class="mt-9 flex flex-wrap gap-3">
                        @if($b->button_text)<a href="{{ $b->button_url ?: route('shop') }}" class="btn-acid border-asit hover:shadow-hard-red">{{ $b->button_text }} @include('partials.icon', ['name' => 'arrow', 'class' => 'h-4 w-4'])</a>@endif
                        <a href="{{ route('shop', ['sirala' => 'populer']) }}" class="btn-outline-light">Çok Satanlar</a>
                    </div>
                    @if($trio->count())
                    <div class="lg:hidden mt-10 mb-10 grid grid-cols-2 gap-4 max-w-md">
                        @foreach($trio->take(2) as $j => $hp)
                            <a href="{{ route('product', $hp) }}" class="block bg-white border-2 border-white shadow-[5px_5px_0_0_#DA1A21] {{ $j ? 'rotate-3 translate-y-4' : '-rotate-3' }}">
                                <div class="aspect-[4/5] overflow-hidden"><img src="{{ $hp->imageUrl() }}" alt="{{ $hp->name }}" class="h-full w-full object-cover"></div>
                                <div class="bg-white text-ink px-2 py-1.5 border-t-2 border-ink font-mono text-[10px] font-bold">{{ tl($hp->price) }}</div>
                            </a>
                        @endforeach
                    </div>
                    @endif
                </div>
                @if($trio->count())
                <div class="hidden lg:block lg:col-span-5 relative h-[580px]">
                    @foreach($trio as $j => $hp)
                        @php($pos = [['left-[6%] top-[4%] w-[62%] -rotate-[5deg] z-[3]'], ['right-0 top-[22%] w-[52%] rotate-[6deg] z-[2]'], ['left-[22%] bottom-0 w-[46%] rotate-[-2deg] z-[4]']][$j][0])
                        <a href="{{ route('product', $hp) }}" class="group absolute {{ $pos }} block bg-white border-2 border-white shadow-[8px_8px_0_0_#DA1A21] hover:rotate-0 hover:z-10 transition duration-300">
                            <div class="aspect-[4/5] overflow-hidden"><img src="{{ $hp->imageUrl() }}" alt="{{ $hp->name }}" class="h-full w-full object-cover"></div>
                            <div class="bg-white text-ink px-3 py-2 flex items-center justify-between gap-2 border-t-2 border-ink">
                                <span class="text-[11px] font-bold uppercase truncate">{{ $hp->name }}</span>
                                <span class="font-mono text-[11px] font-bold shrink-0">{{ tl($hp->price) }}</span>
                            </div>
                        </a>
                    @endforeach
                    <span class="absolute right-[4%] top-0 z-[5] grid place-items-center h-28 w-28 rounded-full bg-kirmizi text-white font-display text-2xl uppercase leading-[.9] text-center rotate-12 border-2 border-white">1982'den<br>beri</span>
                    <span class="absolute left-0 bottom-[16%] z-[5] sticker bg-kirmizi text-white border-white shadow-none -rotate-6">Resmî mağaza</span>
                </div>
                @endif
            </div>
        </div>
    @empty
        <div class="relative z-[2] container-x py-32"><h1 class="h-display text-7xl lg:text-[140px]">{{ setting('hero_slogan') }}</h1></div>
    @endforelse
    @if($banners->count() > 1)
        <div class="absolute bottom-6 inset-x-0 z-10">
            <div class="container-x flex items-center gap-3">
                @foreach($banners as $k => $b)
                    <button type="button" @click="go({{ $k }})" class="font-mono text-[11px] font-bold px-2 py-1 border-2 transition" :class="i === {{ $k }} ? 'bg-asit text-ink border-asit' : 'border-white/40 text-white/60 hover:border-white hover:text-white'" aria-label="Banner {{ $k + 1 }}">{{ str_pad($k + 1, 2, '0', STR_PAD_LEFT) }}</button>
                @endforeach
                <span class="ml-auto hidden sm:flex gap-2">
                    <button type="button" @click="go(i - 1)" class="h-10 w-10 grid place-items-center border-2 border-white/40 hover:bg-white hover:text-ink" aria-label="Önceki"><span class="rotate-180">@include('partials.icon', ['name' => 'chev', 'class' => 'h-4 w-4'])</span></button>
                    <button type="button" @click="go(i + 1)" class="h-10 w-10 grid place-items-center border-2 border-white/40 hover:bg-white hover:text-ink" aria-label="Sonraki">@include('partials.icon', ['name' => 'chev', 'class' => 'h-4 w-4'])</button>
                </span>
            </div>
        </div>
    @endif
</section>

{{-- Kayan slogan bandı --}}
<section class="bg-kirmizi text-white border-b-2 border-ink overflow-hidden" aria-hidden="true">
    <div class="marquee-track py-3 font-display text-2xl sm:text-3xl uppercase" style="animation-direction: reverse">
        @for($r = 0; $r < 2; $r++)
            <div class="flex shrink-0 items-center">
                @foreach(['Vanspor', 'Kırmızı siyah', '1982\'den beri', 'Tribünden sokağa', 'Unisex beden', 'XS – XXL'] as $w)<span class="px-6 whitespace-nowrap">{{ $w }}</span><span class="text-ink">✦</span>@endforeach
            </div>
        @endfor
    </div>
</section>

{{-- Güven bandı --}}
<section class="bg-white border-b-2 border-ink">
    <div class="container-x grid grid-cols-2 lg:grid-cols-4">
        @foreach([['truck', tl(setting('free_shipping_limit')).' üzeri kargo bedava', 'Örnek kampanya'], ['shield', 'Kart bilgisi istenmez', 'Demo sipariş sistemi'], ['refresh', '14 gün iade', 'Temsilî politika'], ['heart', 'Kulüp tasarımları', 'Kırmızı-siyah ruh']] as [$ic, $t, $s])
            <div class="flex items-center gap-3 py-5 px-3 lg:px-6 {{ $loop->index % 2 ? 'border-l-2 border-ink' : '' }} {{ $loop->index === 2 ? 'lg:border-l-2 lg:border-ink' : '' }} {{ $loop->index > 1 ? 'border-t-2 lg:border-t-0 border-ink' : '' }}">
                <span class="shrink-0 h-10 w-10 grid place-items-center bg-ink text-asit">@include('partials.icon', ['name' => $ic, 'class' => 'h-5 w-5'])</span>
                <div><p class="text-xs sm:text-sm font-bold uppercase leading-tight">{{ $t }}</p><p class="font-mono text-[10px] uppercase tracking-[.06em] text-tas-500 mt-0.5">{{ $s }}</p></div>
            </div>
        @endforeach
    </div>
</section>

{{-- 4. Seriler --}}
<section class="container-x pt-20 lg:pt-28">
    @include('partials.section-head', ['eyebrow' => 'Vanspor serileri', 'title' => 'Tribünden çıkan seriler', 'link' => route('shop'), 'linkText' => 'Tüm ürünler'])
    <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4 lg:grid-rows-2 lg:h-[700px]">
        @foreach($collections->take(5) as $i => $col)
            <a href="{{ route('collection', $col) }}" class="group relative overflow-hidden bg-ink text-white border-2 border-ink hover:shadow-hard-red transition {{ $i === 0 ? 'sm:col-span-2 lg:row-span-2 min-h-[440px]' : 'min-h-[300px]' }}">
                <img src="{{ media($col->image) }}" alt="" loading="lazy" class="absolute inset-0 h-full w-full object-cover transition duration-700 group-hover:scale-105">
                <span class="absolute top-4 left-4 font-mono text-[11px] font-bold bg-white text-ink px-2 py-1 border-2 border-ink">{{ str_pad($i + 1, 2, '0', STR_PAD_LEFT) }} / {{ $col->products_count }} ürün</span>
                <div class="absolute inset-x-0 bottom-0 bg-ink border-t-2 border-ink p-5 lg:p-6 translate-y-0">
                    <h3 class="h-display {{ $i === 0 ? 'text-5xl lg:text-7xl' : 'text-3xl' }}">{{ $col->name }}</h3>
                    <div class="mt-2 flex items-end justify-between gap-4">
                        <p class="text-sm text-white/70 max-w-sm">{{ $col->tagline }}</p>
                        <span class="shrink-0 h-9 w-9 grid place-items-center bg-asit text-ink group-hover:bg-kirmizi group-hover:text-white transition">@include('partials.icon', ['name' => 'arrow', 'class' => 'h-4 w-4'])</span>
                    </div>
                </div>
            </a>
        @endforeach
    </div>
</section>

{{-- Kategori şeridi --}}
<section class="pt-16">
    <div class="container-x">
        <div class="flex gap-3 overflow-x-auto no-scrollbar snap-x pb-3">
            @foreach($categories as $cat)
                <a href="{{ route('shop', ['kategori' => $cat->slug]) }}" class="snap-start shrink-0 w-32 sm:w-36 group">
                    <div class="aspect-square overflow-hidden bg-white border-2 border-ink group-hover:shadow-hard-sm transition"><img src="{{ media($cat->image) }}" alt="" loading="lazy" class="h-full w-full object-cover group-hover:scale-105 transition duration-500"></div>
                    <p class="mt-2 text-xs font-bold uppercase">{{ $cat->name }}</p>
                    <p class="font-mono text-[10px] text-tas-500">{{ $cat->products_count }} ürün</p>
                </a>
            @endforeach
        </div>
    </div>
</section>

{{-- 5. Çok satanlar --}}
<section class="container-x pt-20 lg:pt-24">
    @include('partials.section-head', ['eyebrow' => 'Taraftarın seçimi', 'title' => 'Çok satanlar', 'link' => route('shop', ['sirala' => 'populer'])])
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
            <div><p class="eyebrow text-kirmizi">// Taze baskı</p><h2 class="h-display text-5xl sm:text-6xl lg:text-7xl mt-2">Yeni drop</h2></div>
            <div class="flex gap-2">
                <button type="button" @click="$refs.rail.scrollBy({ left: -$refs.rail.clientWidth * .8, behavior: 'smooth' })" class="h-11 w-11 grid place-items-center border-2 border-ink bg-white hover:bg-ink hover:text-white" aria-label="Geri"><span class="rotate-180">@include('partials.icon', ['name' => 'chev', 'class' => 'h-4 w-4'])</span></button>
                <button type="button" @click="$refs.rail.scrollBy({ left: $refs.rail.clientWidth * .8, behavior: 'smooth' })" class="h-11 w-11 grid place-items-center border-2 border-ink bg-white hover:bg-ink hover:text-white" aria-label="İleri">@include('partials.icon', ['name' => 'chev', 'class' => 'h-4 w-4'])</button>
            </div>
        </div>
    </div>
    <div x-ref="rail" class="flex gap-4 lg:gap-6 overflow-x-auto no-scrollbar snap-x px-4 sm:px-6 lg:px-[max(2.5rem,calc((100vw-1400px)/2+2.5rem))] scroll-px-4 pb-2">
        @foreach($newArrivals as $product)
            <div class="snap-start shrink-0 w-[68%] sm:w-[42%] lg:w-[23%]">@include('partials.product-card')</div>
        @endforeach
    </div>
</section>

{{-- 7. Özel tasarım koleksiyonu --}}
@if($special)
<section class="mt-24 lg:mt-32 bg-ink text-white grain border-y-2 border-ink overflow-hidden">
    <div class="relative z-[2] container-x grid lg:grid-cols-12 gap-10 py-20 lg:py-28">
        <div class="lg:col-span-5 flex flex-col">
            <span class="sticker bg-kirmizi text-white border-white shadow-none self-start -rotate-2">Sınırlı seri</span>
            <h2 class="h-display text-6xl lg:text-8xl mt-6">{{ $special->name }}</h2>
            <p class="mt-6 text-white/70 text-lg max-w-md">{{ $special->description }}</p>
            <dl class="mt-10 grid grid-cols-3 border-2 border-white/25 max-w-md">
                <div class="p-4"><dt class="eyebrow text-white/50">Tasarım</dt><dd class="font-display text-4xl mt-1 text-asit">%100</dd><dd class="font-mono text-[10px] text-white/60">özgün</dd></div>
                <div class="p-4 border-l-2 border-white/25"><dt class="eyebrow text-white/50">Kuruluş</dt><dd class="font-display text-4xl mt-1 text-kirmizi">1982</dd><dd class="font-mono text-[10px] text-white/60">imza yıl</dd></div>
                <div class="p-4 border-l-2 border-white/25"><dt class="eyebrow text-white/50">Üretim</dt><dd class="font-display text-4xl mt-1 text-asit">Az</dd><dd class="font-mono text-[10px] text-white/60">planlanan</dd></div>
            </dl>
            <a href="{{ route('collection', $special) }}" class="btn-acid border-asit hover:shadow-hard-red mt-10 self-start">Seriyi gör @include('partials.icon', ['name' => 'arrow', 'class' => 'h-4 w-4'])</a>
        </div>
        <div class="lg:col-span-7 grid grid-cols-2 gap-4">
            @foreach($special->products as $p)
                <a href="{{ route('product', $p) }}" class="group relative block overflow-hidden aspect-[4/5] bg-ink-800 border-2 border-white/80 hover:shadow-[6px_6px_0_0_#DA1A21] transition {{ $loop->odd ? 'lg:-rotate-1' : 'lg:rotate-1 lg:translate-y-8' }}">
                    <img src="{{ $p->imageUrl() }}" alt="{{ $p->name }}" loading="lazy" class="h-full w-full object-cover group-hover:scale-[1.03] transition duration-500">
                    <div class="absolute inset-x-0 bottom-0 p-3 bg-ink border-t-2 border-white/80 flex justify-between gap-2">
                        <p class="text-xs font-bold uppercase truncate">{{ $p->name }}</p><p class="font-mono text-xs text-asit shrink-0">{{ tl($p->price) }}</p>
                    </div>
                </a>
            @endforeach
        </div>
    </div>
</section>
@endif

{{-- 8. Manifesto: herkesin sokağı --}}
<section class="container-x pt-24 lg:pt-32">
    <div class="grid lg:grid-cols-12 gap-10 items-end">
        <div class="lg:col-span-7">
            <p class="eyebrow text-kirmizi">// Manifesto</p>
            <h2 class="h-display text-6xl sm:text-7xl lg:text-[104px] mt-3">Bu renkler<br><span class="text-outline">herkesin.</span><br><span class="bg-kirmizi text-white px-2 -ml-2 inline-block -rotate-1 border-2 border-ink">Bu takım bizim.</span></h2>
        </div>
        <p class="lg:col-span-4 lg:col-start-9 text-tas-700 text-lg leading-relaxed">Tribündeki taraftar da, okula giden öğrenci de, gurbetteki Vansporlu da bu renklerin parçası. Vanspor resmî mağazası; göl, kale, tribün ve Van kedisi gibi şehrin simgelerini kulübün kırmızı-siyahıyla buluşturup herkesin giyebileceği rahat kesimlere taşır.</p>
    </div>
    <div class="mt-14 grid sm:grid-cols-2 lg:grid-cols-4 gap-4">
        @foreach([['01', 'Göl', 'Dalga ve gün batımı. Türkiye\'nin en büyük gölünden grafikler.', 'gol-serisi', 'bg-white'], ['02', 'Kale', 'Surların silüeti; binlerce yıllık hafıza sokakta.', 'tarihi-van', 'bg-ink text-white'], ['03', 'Tribün', 'Meşale, atkı, tezahürat. Maç günü enerjisi her gün.', 'tribun-kulturu', 'bg-kirmizi text-white'], ['04', 'Kedi', 'Bir göz mavi, bir göz kehribar. Şehrin en tatlı elçisi.', 'van-kedisi', 'bg-ink text-white']] as [$n, $t, $d, $slug, $tone])
            <a href="{{ route('collection', $slug) }}" class="group {{ $tone }} border-2 border-ink p-7 hover:-translate-x-1 hover:-translate-y-1 hover:shadow-hard transition {{ $loop->even ? 'lg:translate-y-6' : '' }}">
                <span class="font-mono text-xs font-bold">{{ $n }} /</span>
                <h3 class="h-display text-5xl mt-10">{{ $t }}</h3>
                <p class="mt-3 text-sm leading-relaxed opacity-80">{{ $d }}</p>
                <span class="mt-6 inline-flex items-center gap-2 font-mono text-[11px] font-bold uppercase tracking-[.08em] border-b-2 border-current pb-0.5">Seriye git @include('partials.icon', ['name' => 'arrow', 'class' => 'h-3.5 w-3.5'])</span>
            </a>
        @endforeach
    </div>
</section>

{{-- 9. Kampanya alanı --}}
@php($box = \App\Models\Product::published()->where('code', 'VS-MK-001')->first() ?? \App\Models\Product::published()->first())
<section class="container-x pt-24 lg:pt-36">
    <div class="relative bg-kirmizi text-white grid lg:grid-cols-2 border-2 border-ink shadow-hard">
        <div class="p-8 sm:p-12 lg:p-16 flex flex-col justify-center relative z-10">
            <span class="sticker bg-white text-ink self-start -rotate-2">Örnek kampanya</span>
            <h2 class="h-display text-6xl sm:text-7xl lg:text-8xl mt-6">Gurbetteki<br>Vansporluya<br><span class="text-ink">taraftar</span><br>kutusu.</h2>
            <p class="mt-5 text-white/90 max-w-md">Atkı, kupa, sticker ve el yazısı notunla hazırlanan kutu kapına gelsin. Demo kampanya: kutularda ücretsiz kargo ve hediye kartpostal.</p>
            <div class="mt-8 flex flex-wrap gap-3">
                <a href="{{ route('shop', ['kategori' => 'memleket-kutusu']) }}" class="btn-primary">Kutuları incele</a>
                @if($box)<a href="{{ route('product', $box) }}" class="btn-outline-light">{{ tl($box->price) }}'den başlayan</a>@endif
            </div>
        </div>
        @if($box)
            <div class="relative min-h-[360px] lg:min-h-[560px] border-t-2 lg:border-t-0 lg:border-l-2 border-ink overflow-hidden">
                <img src="{{ $box->imageUrl() }}" alt="{{ $box->name }}" loading="lazy" class="absolute inset-0 h-full w-full object-cover">
                <span class="absolute top-6 right-6 grid place-items-center h-24 w-24 rounded-full bg-asit text-ink font-display text-xl uppercase leading-[.9] text-center rotate-12 border-2 border-ink">Kargo<br>bedava</span>
            </div>
        @endif
    </div>
</section>

{{-- 10. E-posta bülteni --}}
<section class="container-x pt-24 lg:pt-32">
    <div class="bg-kirmizi text-white border-2 border-ink shadow-hard p-8 sm:p-12 lg:p-16 grid lg:grid-cols-2 gap-10 items-center">
        <div>
            <p class="eyebrow text-white/80">// Taraftar listesi</p>
            <h2 class="h-display text-6xl lg:text-7xl mt-3">Yeni sezon ürünleri<br>ilk sana gelsin.</h2>
        </div>
        <form method="post" action="{{ route('newsletter') }}" class="w-full">
            @csrf
            <label for="nl-email" class="sr-only">E-posta adresi</label>
            <div class="flex flex-col sm:flex-row gap-2">
                <input id="nl-email" type="email" name="email" required maxlength="160" placeholder="E-posta adresin" class="input h-14 flex-1">
                <button class="btn-primary h-14 px-8">Listeye gir</button>
            </div>
            <p class="mt-3 font-mono text-[11px] text-white/80">Demo bülten: adresin yalnızca veritabanına kaydedilir, e-posta gönderilmez. İstediğin an yönetim panelinden silinebilir.</p>
        </form>
    </div>
</section>
@endsection
