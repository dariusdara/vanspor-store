@extends('layouts.store')
@section('title', 'Demo Sipariş')

@section('content')
<div class="container-x pt-10 lg:pt-14">
    <ol class="flex items-center gap-3 font-mono text-[11px] font-bold uppercase tracking-wider text-tas-500">
        <li><a href="{{ route('cart.index') }}" class="hover:text-ink">1 · Sepet</a></li><li>—</li>
        <li class="bg-kirmizi text-white border-2 border-ink px-2 py-0.5">2 · Teslimat bilgileri</li><li>—</li><li>3 · Onay</li>
    </ol>
    <h1 class="h-display text-5xl lg:text-8xl mt-4 leading-[0.9]">Demo sipariş</h1>
    <form method="post" action="{{ route('checkout.store') }}" class="mt-10 grid lg:grid-cols-12 gap-10" novalidate>
        @csrf
        <div class="lg:col-span-8 space-y-10">
            <fieldset>
                <legend class="font-display uppercase text-3xl">İletişim</legend>
                <div class="mt-5 grid sm:grid-cols-2 gap-5">
                    @foreach([['customer_name', 'Ad soyad', 'text', 'name', true], ['customer_phone', 'Telefon', 'tel', 'tel', true], ['customer_email', 'E-posta', 'email', 'email', true]] as [$n, $l, $t, $ac, $req])
                        <div class="{{ $n === 'customer_email' ? 'sm:col-span-2' : '' }}">
                            <label for="{{ $n }}" class="label">{{ $l }} @if($req)<span class="text-kirmizi">*</span>@endif</label>
                            <input id="{{ $n }}" name="{{ $n }}" type="{{ $t }}" autocomplete="{{ $ac }}" value="{{ old($n) }}" class="input @error($n) border-kirmizi @enderror" @if($req) required @endif maxlength="160">
                            @error($n)<p class="mt-1.5 text-xs text-kirmizi">{{ $message }}</p>@enderror
                        </div>
                    @endforeach
                </div>
            </fieldset>
            <fieldset>
                <legend class="font-display uppercase text-3xl">Teslimat adresi</legend>
                <div class="mt-5 grid sm:grid-cols-2 gap-5">
                    <div>
                        <label for="city" class="label">İl <span class="text-kirmizi">*</span></label>
                        <select id="city" name="city" class="input @error('city') border-kirmizi @enderror" required>
                            <option value="">Seçiniz</option>
                            @foreach(['Van', 'Adana', 'Ankara', 'Antalya', 'Bitlis', 'Bursa', 'Diyarbakır', 'Erzurum', 'Hakkari', 'İstanbul', 'İzmir', 'Kocaeli', 'Konya', 'Muş', 'Ağrı', 'Diğer'] as $city)
                                <option @selected(old('city') === $city)>{{ $city }}</option>
                            @endforeach
                        </select>
                        @error('city')<p class="mt-1.5 text-xs text-kirmizi">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="district" class="label">İlçe</label>
                        <input id="district" name="district" value="{{ old('district') }}" class="input" maxlength="80">
                    </div>
                    <div class="sm:col-span-2">
                        <label for="address" class="label">Açık adres <span class="text-kirmizi">*</span></label>
                        <textarea id="address" name="address" rows="3" class="input @error('address') border-kirmizi @enderror" required maxlength="500">{{ old('address') }}</textarea>
                        @error('address')<p class="mt-1.5 text-xs text-kirmizi">{{ $message }}</p>@enderror
                    </div>
                    <div class="sm:col-span-2">
                        <label for="note" class="label">Sipariş notu</label>
                        <textarea id="note" name="note" rows="2" class="input" maxlength="500" placeholder="Örn. hediye paketi olsun">{{ old('note') }}</textarea>
                    </div>
                </div>
            </fieldset>
            <fieldset>
                <legend class="font-display uppercase text-3xl">Ödeme</legend>
                <div class="mt-5 border-2 border-ink bg-white shadow-hard-sm p-5 flex gap-4">
                    <span class="h-5 w-5 rounded-full border-[6px] border-ink shrink-0 mt-0.5"></span>
                    <div>
                        <p class="font-semibold">Demo sipariş (ödeme alınmaz)</p>
                        <p class="text-sm text-tas-700 mt-1">Bu mağaza tanıtım amaçlıdır. Kredi kartı, banka veya ödeme bilgisi <strong>istenmez ve saklanmaz</strong>. Siparişiniz yalnızca demo kaydı olarak yönetim paneline düşer.</p>
                    </div>
                </div>
                <label class="mt-5 flex items-start gap-3 text-sm cursor-pointer">
                    <input type="checkbox" name="demo_ok" value="1" class="mt-0.5 h-5 w-5 accent-ink" @checked(old('demo_ok')) required>
                    <span>Bunun gerçek olmayan bir <strong>demo sipariş</strong> olduğunu, ürün gönderimi ve ödeme yapılmayacağını anlıyorum.</span>
                </label>
                @error('demo_ok')<p class="mt-1.5 text-xs text-kirmizi">{{ $message }}</p>@enderror
            </fieldset>
            <button class="btn-red h-14 w-full sm:w-auto sm:px-12">Demo siparişi oluştur</button>
        </div>
        @include('store.partials.summary')
    </form>
</div>
@endsection
