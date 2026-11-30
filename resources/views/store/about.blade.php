@extends('layouts.store')
@section('title', 'Demo hakkında')

@section('content')
<div class="container-x pt-14 max-w-3xl">
    <p class="eyebrow text-kirmizi">Demo hakkında</p>
    <h1 class="h-display text-4xl lg:text-6xl mt-3">Bu mağaza bir tanıtım sürümüdür.</h1>
    <div class="mt-8 space-y-5 text-tas-700 leading-relaxed">
        <p>{{ setting('store_name') }}, Vanspor taraftarlarına yönelik bir e-ticaret mağazasının nasıl görüneceğini ve çalışacağını göstermek için hazırlanmış <strong>demo</strong> bir projedir.</p>
        <ul class="list-disc pl-5 space-y-2">
            <li>Gerçek satış yapılmaz, ödeme alınmaz, kart veya banka bilgisi istenmez.</li>
            <li>Ürün görselleri CSS/SVG ile üretilmiş özgün ve temsilî mockup'lardır. Hiçbir kulüp logosu veya resmî marka görseli kullanılmamıştır.</li>
            <li>Ürünler resmî lisanslı değildir; fiyatlar örnek amaçlıdır.</li>
            <li>Yönetim panelindeki istatistiklerin bir kısmı örnek veridir ve panelde açıkça işaretlenmiştir.</li>
        </ul>
        <p>Yetkili kulüp görselleri ve marka rehberi sağlandığında tasarımlar resmî kimliğe göre güncellenebilir.</p>
    </div>
    <a href="{{ route('shop') }}" class="btn-primary mt-10">Ürünleri keşfet</a>
</div>
@endsection
