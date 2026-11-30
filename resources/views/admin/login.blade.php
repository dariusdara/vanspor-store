<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><meta name="robots" content="noindex, nofollow">
    <title>Yönetim girişi · {{ setting('store_name') }}</title>
    <link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}?v={{ @filemtime(public_path('css/app.css')) }}">
</head>
<body class="min-h-screen grid lg:grid-cols-2 bg-white">
    <div class="relative hidden lg:block bg-ink overflow-hidden">
        <img src="{{ asset('images/banners/lake.svg') }}" alt="" class="absolute inset-0 h-full w-full object-cover opacity-80">
        <div class="absolute inset-0 bg-gradient-to-t from-black/80 to-transparent"></div>
        <div class="absolute bottom-12 left-12 right-12 text-white">
            @include('partials.logo', ['light' => true])
            <p class="h-display text-4xl mt-6">Yönetim paneli</p>
            <p class="mt-2 text-white/70">Ürünler, siparişler, bannerlar ve mağaza ayarları tek yerde.</p>
        </div>
    </div>
    <div class="flex items-center justify-center p-6">
        <form method="post" action="{{ route('admin.login') }}" class="w-full max-w-sm">
            @csrf
            <div class="lg:hidden mb-8">@include('partials.logo')</div>
            <h1 class="text-2xl font-bold">Yönetici girişi</h1>
            <p class="text-sm text-tas-500 mt-1">Devam etmek için hesabınızla giriş yapın.</p>
            @if(session('success'))<p class="mt-4 text-sm text-emerald-700">{{ session('success') }}</p>@endif
            <div class="mt-8 space-y-4">
                <div><label class="a-label" for="email">E-posta</label><input id="email" name="email" type="email" value="{{ old('email') }}" class="a-input h-11" required autofocus autocomplete="username"></div>
                <div><label class="a-label" for="password">Şifre</label><input id="password" name="password" type="password" class="a-input h-11" required autocomplete="current-password"></div>
                @error('email')<p class="text-sm text-red-700">{{ $message }}</p>@enderror
                <label class="flex items-center gap-2 text-sm text-tas-700"><input type="checkbox" name="remember" class="accent-bordo"> Beni hatırla</label>
                <button class="a-btn-primary w-full h-11">Giriş yap</button>
            </div>
            <a href="{{ route('home') }}" class="mt-8 inline-block text-sm text-tas-500 hover:text-ink">← Mağazaya dön</a>
        </form>
    </div>
</body>
</html>
