@extends('layouts.store')
@section('title', 'Demo hakkında')

@section('content')
<div class="container-x pt-14 max-w-3xl">
    <p class="eyebrow text-kirmizi">// Demo hakkında</p>
    <h1 class="h-display text-5xl lg:text-7xl mt-3 leading-[0.9]">Bu mağaza bir tanıtım sürümüdür.</h1>
    <div class="mt-8 space-y-5 text-tas-700 leading-relaxed">
        <p>{{ setting('store_name') }}, Vanspor taraftarlarına yönelik bir e-ticaret mağazasının nasıl görüneceğini ve çalışacağını göstermek için hazırlanmış <strong>demo</strong> bir projedir.</p>
        <ul class="list-disc pl-5 space-y-2">
            <li>Gerçek satış yapılmaz, ödeme alınmaz, kart veya banka bilgisi istenmez.</li>
            <li>Ürün görselleri temsilî mockup'lardır: baskı tasarımları bu mağaza için çizilmiş özgün çalışmalardır, temel ürün fotoğrafları <a href="https://www.pexels.com/license/" class="underline hover:text-kirmizi" target="_blank" rel="noopener">Pexels lisansı</a> ile ücretsiz kullanılabilen stok fotoğraflardır. Hiçbir kulüp logosu veya resmî marka görseli kullanılmamıştır.</li>
            <li>Ürünler resmî lisanslı değildir; fiyatlar örnek amaçlıdır.</li>
            <li>Yönetim panelindeki istatistiklerin bir kısmı örnek veridir ve panelde açıkça işaretlenmiştir.</li>
        </ul>
        <p>Yetkili kulüp görselleri ve marka rehberi sağlandığında tasarımlar resmî kimliğe göre güncellenebilir.</p>
    </div>
    <a href="{{ route('shop') }}" class="btn-primary mt-10">Ürünleri keşfet</a>
</div>
@endsection
