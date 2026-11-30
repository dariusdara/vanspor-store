<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title>@yield('title', 'Yönetim') · {{ setting('store_name') }} Yönetim</title>
    <link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}?v={{ @filemtime(public_path('css/app.css')) }}">
    <script defer src="{{ asset('js/alpine.min.js') }}"></script>
</head>
<body class="bg-tas-100 text-ink min-h-screen" x-data="{ side: false }">
@php($nav = [
    ['admin.dashboard', 'Dashboard', 'home', 'admin.dashboard'],
    ['admin.products.index', 'Ürünler', 'tag', 'admin.products.*'],
    ['admin.categories.index', 'Kategoriler', 'grid', 'admin.categories.*'],
    ['admin.collections.index', 'Koleksiyonlar', 'layers', 'admin.collections.*'],
    ['admin.orders.index', 'Siparişler', 'cart', 'admin.orders.*'],
    ['admin.banners.index', 'Bannerlar', 'image', 'admin.banners.*'],
    ['admin.settings', 'Ayarlar', 'cog', 'admin.settings*'],
])
<div class="flex min-h-screen">
    <div x-cloak x-show="side" class="fixed inset-0 z-30 bg-black/40 lg:hidden" @click="side = false"></div>
    <aside class="fixed lg:sticky top-0 z-40 h-screen w-64 shrink-0 bg-ink text-white flex flex-col transition-transform lg:translate-x-0" :class="side ? 'translate-x-0' : '-translate-x-full'">
        <div class="h-16 px-5 flex items-center border-b border-white/10">@include('partials.logo', ['light' => true])</div>
        <nav class="flex-1 overflow-y-auto p-3 space-y-0.5">
            @foreach($nav as [$r, $label, $ic, $pattern])
                <a href="{{ route($r) }}" class="flex items-center gap-3 px-3 h-10 rounded-md text-sm font-medium {{ request()->routeIs($pattern) ? 'bg-bordo text-white' : 'text-white/70 hover:bg-white/5 hover:text-white' }}">@include('partials.icon', ['name' => $ic, 'class' => 'h-[18px] w-[18px]']) {{ $label }}</a>
            @endforeach
        </nav>
        <div class="p-3 border-t border-white/10 space-y-0.5">
            <a href="{{ route('home') }}" target="_blank" class="flex items-center gap-3 px-3 h-10 rounded-md text-sm text-white/70 hover:bg-white/5 hover:text-white">@include('partials.icon', ['name' => 'eye', 'class' => 'h-[18px] w-[18px]']) Mağazayı görüntüle</a>
            <a href="{{ route('admin.password') }}" class="flex items-center gap-3 px-3 h-10 rounded-md text-sm text-white/70 hover:bg-white/5 hover:text-white">@include('partials.icon', ['name' => 'shield', 'class' => 'h-[18px] w-[18px]']) Şifre değiştir</a>
            <form method="post" action="{{ route('admin.logout') }}">@csrf<button class="w-full flex items-center gap-3 px-3 h-10 rounded-md text-sm text-white/70 hover:bg-white/5 hover:text-white">@include('partials.icon', ['name' => 'logout', 'class' => 'h-[18px] w-[18px]']) Çıkış yap</button></form>
        </div>
    </aside>
    <div class="flex-1 min-w-0 flex flex-col">
        <header class="h-16 bg-white border-b border-tas-200 flex items-center gap-3 px-4 lg:px-8 sticky top-0 z-20">
            <button class="lg:hidden p-2 -ml-2" @click="side = true" aria-label="Menü">@include('partials.icon', ['name' => 'menu', 'class' => 'h-6 w-6'])</button>
            <h1 class="font-semibold text-lg truncate">@yield('title', 'Yönetim')</h1>
            <span class="sample-tag ml-2 hidden sm:inline-flex">Demo ortamı</span>
            <div class="ml-auto flex items-center gap-3 text-sm">
                @yield('actions')
                <span class="hidden md:flex items-center gap-2 text-tas-700"><span class="h-8 w-8 rounded-full bg-bordo text-white grid place-items-center text-xs font-bold">{{ mb_substr(auth()->user()->name, 0, 1) }}</span>{{ auth()->user()->name }}</span>
            </div>
        </header>
        <main class="flex-1 p-4 lg:p-8">
            @foreach(['success' => 'bg-emerald-50 border-emerald-200 text-emerald-800', 'error' => 'bg-red-50 border-red-200 text-red-800', 'warning' => 'bg-amber-50 border-amber-200 text-amber-900'] as $k => $cls)
                @if(session($k))<div class="mb-5 rounded-md border px-4 py-3 text-sm {{ $cls }}" x-data="{ s: true }" x-show="s">{{ session($k) }} <button class="float-right" @click="s = false" aria-label="Kapat">×</button></div>@endif
            @endforeach
            @if($errors->any())
                <div class="mb-5 rounded-md border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800"><p class="font-semibold">Lütfen hataları düzeltin:</p><ul class="mt-1 list-disc list-inside">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>
            @endif
            @yield('content')
        </main>
    </div>
</div>
</body>
</html>
