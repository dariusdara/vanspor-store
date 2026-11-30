<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@hasSection('title')@yield('title') · @endif{{ setting('store_name') }}</title>
    <meta name="description" content="@yield('description', setting('store_tagline').' Vanspor FK resmî mağaza demosu: kırmızı-siyah taraftar ürünleri.')">
    <meta name="robots" content="noindex, nofollow">
    <meta name="theme-color" content="#0E0E0E">
    <link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">
    <link rel="preload" href="{{ asset('fonts/anton-latin-400-normal.woff2') }}" as="font" type="font/woff2" crossorigin>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}?v={{ @filemtime(public_path('css/app.css')) }}">
    <script defer src="{{ asset('js/alpine.min.js') }}"></script>
</head>
<body class="min-h-screen flex flex-col" x-data="{ menu: false, search: false }" :class="menu ? 'overflow-hidden' : ''">
    <a href="#icerik" class="sr-only focus:not-sr-only focus:absolute focus:top-2 focus:left-2 focus:z-[100] bg-white px-3 py-2">İçeriğe geç</a>

    {{-- 1. Üst bilgilendirme bandı (kayan yazı) --}}
    <div class="bg-ink text-asit overflow-hidden border-b-2 border-ink" aria-label="Duyuru">
        <p class="sr-only">{{ setting('announcement') }}</p>
        <div class="marquee-track h-9 items-center font-mono text-[11px] font-bold uppercase tracking-[.12em]" aria-hidden="true">
            @for($r = 0; $r < 2; $r++)
                <div class="flex shrink-0 items-center">
                    @foreach(array_merge(array_map('trim', explode('·', setting('announcement'))), ['Kırmızı-siyah', '1982\'den beri']) as $an)
                        <span class="px-5 whitespace-nowrap">{{ $an }}</span><span class="text-white">✦</span>
                    @endforeach
                </div>
            @endfor
        </div>
    </div>

    {{-- 2. Logo ve navigasyon --}}
    <header class="sticky top-0 z-40 bg-kemik/95 backdrop-blur border-b-2 border-ink">
        <div class="container-x flex h-16 lg:h-[72px] items-center gap-4">
            <button type="button" class="lg:hidden -ml-2 p-2" @click="menu = true" aria-label="Menüyü aç">@include('partials.icon', ['name' => 'menu', 'class' => 'h-6 w-6'])</button>
            <a href="{{ route('home') }}" class="shrink-0" aria-label="Ana sayfa">@include('partials.logo')</a>

            <nav class="hidden lg:flex items-center gap-7 ml-10 font-mono text-[12px] font-bold uppercase tracking-[.08em]" aria-label="Ana menü">
                <a href="{{ route('shop', ['sirala' => 'yeni']) }}" class="inline-flex items-center gap-2 hover:text-kirmizi">Yeni Drop <span class="bg-asit border border-ink px-1.5 py-0.5 text-[9px] leading-none -rotate-3">Yeni</span></a>
                <a href="{{ route('shop', ['kategori' => 'tisort']) }}" class="hover:text-kirmizi">Tişört</a>
                <a href="{{ route('shop', ['kategori' => 'hoodie']) }}" class="hover:text-kirmizi">Hoodie</a>
                <a href="{{ route('shop', ['kategori' => 'atki']) }}" class="hover:text-kirmizi">Atkı</a>
                <div class="relative" x-data="{ o: false }" @mouseenter="o = true" @mouseleave="o = false">
                    <button type="button" class="flex items-center gap-1 hover:text-kirmizi uppercase" @click="o = !o" :aria-expanded="o">Koleksiyonlar @include('partials.icon', ['name' => 'chevdown', 'class' => 'h-4 w-4'])</button>
                    <div x-cloak x-show="o" x-transition.opacity class="absolute left-1/2 -translate-x-1/2 top-full pt-4 w-64">
                        <div class="bg-white border-2 border-ink shadow-hard p-2">
                            @foreach(\App\Models\Collection::active()->get() as $navCol)
                                <a href="{{ route('collection', $navCol) }}" class="block px-3 py-2.5 normal-case tracking-normal font-sans text-sm hover:bg-ink hover:text-white">
                                    <span class="font-semibold">{{ $navCol->name }}</span>
                                    <span class="block text-xs font-normal text-tas-500">{{ $navCol->tagline }}</span>
                                </a>
                            @endforeach
                        </div>
                    </div>
                </div>
                <a href="{{ route('shop') }}" class="hover:text-kirmizi">Tüm Ürünler</a>
            </nav>

            <div class="ml-auto flex items-center gap-1">
                <button type="button" class="p-2.5 hover:text-kirmizi" @click="search = !search; $nextTick(() => $refs.q && $refs.q.focus())" aria-label="Ara">@include('partials.icon', ['name' => 'search'])</button>
                <a href="{{ route('cart.index') }}" class="relative p-2.5 hover:text-kirmizi" aria-label="Sepet">
                    @include('partials.icon', ['name' => 'bag'])
                    @php($cartCount = \App\Support\Cart::count())
                    <span class="absolute top-1 right-0.5 min-w-[18px] h-[18px] px-1 bg-kirmizi font-mono text-white text-[10px] font-bold flex items-center justify-center {{ $cartCount ? '' : 'hidden' }}" data-cart-count>{{ $cartCount }}</span>
                </a>
            </div>
        </div>
        <div x-cloak x-show="search" x-transition class="border-t-2 border-ink bg-white">
            <form action="{{ route('shop') }}" method="get" class="container-x flex items-center gap-3 py-3">
                @include('partials.icon', ['name' => 'search', 'class' => 'h-5 w-5 text-tas-500'])
                <input x-ref="q" type="search" name="q" value="{{ request('q') }}" placeholder="Ürün, koleksiyon veya kod ara… (ör. hoodie, kedi, VS-TS-001)" class="flex-1 h-11 bg-transparent text-base outline-none" maxlength="80">
                <button class="btn-primary h-10">Ara</button>
            </form>
        </div>
    </header>

    {{-- Mobil menü --}}
    <div x-cloak x-show="menu" class="fixed inset-0 z-50 lg:hidden" role="dialog" aria-modal="true" aria-label="Menü">
        <div x-show="menu" x-transition.opacity class="absolute inset-0 bg-black/50" @click="menu = false"></div>
        <aside x-show="menu" x-transition:enter="transition duration-200" x-transition:enter-start="-translate-x-full" x-transition:leave="transition duration-150" x-transition:leave-end="-translate-x-full"
               class="absolute inset-y-0 left-0 w-[86%] max-w-sm bg-kemik border-r-2 border-ink flex flex-col" @keydown.escape.window="menu = false">
            <div class="flex items-center justify-between h-16 px-4 border-b border-tas-200">
                @include('partials.logo')
                <button type="button" class="p-2" @click="menu = false" aria-label="Menüyü kapat">@include('partials.icon', ['name' => 'x', 'class' => 'h-6 w-6'])</button>
            </div>
            <nav class="flex-1 overflow-y-auto px-4 py-4" aria-label="Mobil menü">
                <a href="{{ route('shop', ['sirala' => 'yeni']) }}" class="flex items-center justify-between py-3.5 border-b border-tas-200 font-display uppercase text-2xl">Yeni Drop @include('partials.icon', ['name' => 'chev', 'class' => 'h-4 w-4'])</a>
                <a href="{{ route('shop') }}" class="flex items-center justify-between py-3.5 border-b border-tas-200 font-display uppercase text-2xl">Tüm Ürünler @include('partials.icon', ['name' => 'chev', 'class' => 'h-4 w-4'])</a>
                <div x-data="{ o: true }" class="border-b border-tas-200">
                    <button type="button" @click="o = !o" class="w-full flex items-center justify-between py-3.5 font-display uppercase text-2xl">Kategoriler <span :class="o && 'rotate-180'" class="transition">@include('partials.icon', ['name' => 'chevdown', 'class' => 'h-4 w-4'])</span></button>
                    <div x-show="o" class="grid grid-cols-2 gap-x-4 pb-4">
                        @foreach(\App\Models\Category::active()->get() as $navCat)
                            <a href="{{ route('shop', ['kategori' => $navCat->slug]) }}" class="py-2 text-sm text-tas-700 hover:text-kirmizi">{{ $navCat->name }}</a>
                        @endforeach
                    </div>
                </div>
                <div x-data="{ o: false }" class="border-b border-tas-200">
                    <button type="button" @click="o = !o" class="w-full flex items-center justify-between py-3.5 font-display uppercase text-2xl">Koleksiyonlar <span :class="o && 'rotate-180'" class="transition">@include('partials.icon', ['name' => 'chevdown', 'class' => 'h-4 w-4'])</span></button>
                    <div x-show="o" class="pb-3">
                        @foreach(\App\Models\Collection::active()->get() as $navCol)
                            <a href="{{ route('collection', $navCol) }}" class="block py-2 text-sm text-tas-700 hover:text-kirmizi">{{ $navCol->name }}</a>
                        @endforeach
                    </div>
                </div>
                <a href="{{ route('cart.index') }}" class="flex items-center justify-between py-3.5 border-b border-tas-200 font-display uppercase text-2xl">Sepetim ({{ \App\Support\Cart::count() }}) @include('partials.icon', ['name' => 'chev', 'class' => 'h-4 w-4'])</a>
                <a href="{{ route('about') }}" class="block py-3.5 text-sm text-tas-700">Demo hakkında</a>
            </nav>
            <div class="p-4 bg-ink text-white font-mono text-[11px] leading-relaxed">Bu, Vanspor FK için hazırlanmış resmî mağaza önerisinin <strong>demosudur</strong>. Gerçek ödeme alınmaz.</div>
        </aside>
    </div>

    @include('partials.flash')

    <main id="icerik" class="flex-1">
        @yield('content')
    </main>

    {{-- 11. Footer --}}
    <footer class="bg-ink text-white mt-24 border-t-2 border-ink overflow-hidden">
        <div class="bg-kirmizi text-white border-b-2 border-ink overflow-hidden" aria-hidden="true">
            <div class="marquee-track py-3 font-display text-3xl uppercase">
                @for($r = 0; $r < 2; $r++)
                    <div class="flex shrink-0 items-center">
                        @foreach(['Vanspor', 'Kırmızı siyah', '1982', 'Tribünden sokağa', 'Resmî mağaza'] as $w)<span class="px-6 whitespace-nowrap">{{ $w }}</span><span class="text-ink">✦</span>@endforeach
                    </div>
                @endfor
            </div>
        </div>
        <div class="container-x py-16 grid gap-12 lg:grid-cols-12">
            <div class="lg:col-span-4">
                <p class="eyebrow text-kirmizi">// Vanspor FK · 1982</p>
                <p class="mt-4 font-display uppercase text-4xl leading-[.95] max-w-xs">{{ setting('store_tagline') }}</p>
                <div class="mt-6 flex gap-2">
                    @foreach(['instagram' => 'insta', 'x' => 'xlogo', 'youtube' => 'yt', 'tiktok' => 'tiktok'] as $k => $ic)
                        @if(setting($k))
                            <a href="{{ setting($k) }}" target="_blank" rel="noopener nofollow" class="h-10 w-10 grid place-items-center border-2 border-white/30 hover:bg-kirmizi hover:border-kirmizi transition" aria-label="{{ ucfirst($k) }}">@include('partials.icon', ['name' => $ic, 'class' => 'h-4 w-4'])</a>
                        @endif
                    @endforeach
                </div>
            </div>
            <div class="lg:col-span-2">
                <h3 class="eyebrow text-white/50">Alışveriş</h3>
                <ul class="mt-4 space-y-2.5 text-sm text-white/80">
                    <li><a class="hover:text-kirmizi" href="{{ route('shop', ['sirala' => 'yeni']) }}">Yeni Drop</a></li>
                    <li><a class="hover:text-kirmizi" href="{{ route('shop', ['sirala' => 'populer']) }}">Çok Satanlar</a></li>
                    <li><a class="hover:text-kirmizi" href="{{ route('shop', ['kategori' => 'ozel-koleksiyon']) }}">Özel Koleksiyon</a></li>
                    <li><a class="hover:text-kirmizi" href="{{ route('shop', ['kategori' => 'memleket-kutusu']) }}">Taraftar Kutusu</a></li>
                </ul>
            </div>
            <div class="lg:col-span-2">
                <h3 class="eyebrow text-white/50">Seriler</h3>
                <ul class="mt-4 space-y-2.5 text-sm text-white/80">
                    @foreach(\App\Models\Collection::active()->limit(5)->get() as $fc)
                        <li><a class="hover:text-kirmizi" href="{{ route('collection', $fc) }}">{{ $fc->name }}</a></li>
                    @endforeach
                </ul>
            </div>
            <div class="lg:col-span-4">
                <h3 class="eyebrow text-white/50">İletişim</h3>
                <ul class="mt-4 space-y-2.5 text-sm text-white/80">
                    <li>{{ setting('contact_address') }}</li>
                    <li>{{ setting('contact_phone') }}</li>
                    <li>{{ setting('contact_email') }}</li>
                </ul>
                <div class="mt-6 flex flex-wrap gap-2 font-mono text-[10px] uppercase tracking-[.06em] text-white/60">
                    <span class="border border-white/25 px-2.5 py-1">Kapıda / kartla ödeme yok (demo)</span>
                    <span class="border border-white/25 px-2.5 py-1">Kart bilgisi istenmez</span>
                </div>
            </div>
        </div>
        <div class="container-x" aria-hidden="true">
            <p class="font-display uppercase leading-[.8] text-[22vw] lg:text-[300px] text-outline-white opacity-30 select-none whitespace-nowrap pb-4">{{ \Illuminate\Support\Str::of(setting('store_name'))->before(' ') ?: 'VANSPOR' }}</p>
        </div>
        <div class="border-t border-white/15">
            <div class="container-x py-6 flex flex-col md:flex-row gap-3 md:items-center md:justify-between font-mono text-[11px] text-white/50">
                <p>© {{ date('Y') }} {{ setting('store_name') }} · Vanspor FK resmî mağaza önerisi, demo sürüm. Gerçek satış yapılmaz; ürünler ve görseller temsilîdir.</p>
                <div class="flex gap-5"><a href="{{ route('about') }}" class="hover:text-white">Demo hakkında</a><a href="{{ route('admin.login') }}" class="hover:text-white">Yönetim</a></div>
            </div>
        </div>
    </footer>
</body>
</html>
