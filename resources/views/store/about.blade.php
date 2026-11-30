@extends('layouts.store')
@section('title', 'Demo hakkında')

@section('content')
<div class="container-x pt-14 max-w-3xl">
    <p class="eyebrow text-kirmizi">// Demo hakkında</p>
    <h1 class="h-display text-5xl lg:text-7xl mt-3 leading-[0.9]">Vanspor resmî mağaza önerisi.</h1>
    <div class="mt-8 space-y-5 text-tas-700 leading-relaxed">
        <p>Bu site, Vanspor Futbol Kulübü'nün (1982) resmî online mağazasının nasıl görüneceğini ve çalışacağını göstermek için hazırlanmış bir <strong>demo</strong>dur. Renkler kulübün kırmızı-siyah kimliğine göre seçilmiştir.</p>
        <ul class="list-disc pl-5 space-y-2">
            <li>Gerçek satış yapılmaz, ödeme alınmaz, kart veya banka bilgisi istenmez.</li>
            <li>Ürün görselleri temsilî mockup'lardır: baskı tasarımları bu mağaza için çizilmiş özgün çalışmalardır, temel ürün fotoğrafları <a href="https://www.pexels.com/license/" class="underline hover:text-kirmizi" target="_blank" rel="noopener">Pexels lisansı</a> ile ücretsiz kullanılabilen stok fotoğraflardır. Kulüp arması kullanılmamıştır; kulüp onayıyla resmî arma ve marka dosyaları eklenebilir.</li>
            <li>Kulüp onayı alınana kadar ürünler satışa açılmaz; fiyatlar örnek amaçlıdır.</li>
            <li>Yönetim panelindeki istatistiklerin bir kısmı örnek veridir ve panelde açıkça işaretlenmiştir.</li>
        </ul>
        <p>Kulübün arması, kurumsal renk kodları ve marka rehberi sağlandığında logo, renkler ve baskılar resmî kimliğe birebir uyarlanabilir.</p>
    </div>
    <a href="{{ route('shop') }}" class="btn-primary mt-10">Ürünleri keşfet</a>
</div>
@endsection
