@extends('layouts.store')
@section('title', 'Sipariş alındı')

@section('content')
<div class="container-x pt-14 max-w-3xl">
    <div class="text-center">
        <span class="inline-grid place-items-center h-16 w-16 bg-kirmizi text-white">@include('partials.icon', ['name' => 'check', 'class' => 'h-8 w-8', 'sw' => 2.4])</span>
        <p class="eyebrow text-kirmizi mt-6">Demo sipariş oluşturuldu</p>
        <h1 class="h-display text-4xl lg:text-5xl mt-3">Teşekkürler, {{ \Illuminate\Support\Str::of($order->customer_name)->before(' ') }}!</h1>
        <p class="mt-4 text-tas-700">Siparişin yönetim paneline “DEMO” durumuyla kaydedildi. Ödeme alınmadı ve gönderim yapılmayacak.</p>
    </div>
    <div class="mt-10 bg-white border border-tas-200">
        <div class="grid sm:grid-cols-3 divide-y sm:divide-y-0 sm:divide-x divide-tas-200 border-b border-tas-200">
            <div class="p-5"><p class="text-[11px] uppercase tracking-wider text-tas-500">Sipariş no</p><p class="font-bold mt-1 break-all">{{ $order->order_number }}</p></div>
            <div class="p-5"><p class="text-[11px] uppercase tracking-wider text-tas-500">Durum</p><p class="mt-1"><span class="badge bg-amber-100 text-amber-900">DEMO · {{ $order->statusLabel() }}</span></p></div>
            <div class="p-5"><p class="text-[11px] uppercase tracking-wider text-tas-500">Toplam</p><p class="font-bold mt-1">{{ tl($order->total) }}</p></div>
        </div>
        <ul class="divide-y divide-tas-200">
            @foreach($order->items as $it)
                <li class="flex justify-between gap-4 p-5 text-sm"><span><strong>{{ $it->quantity }} ×</strong> {{ $it->product_name }} <span class="text-tas-500">({{ $it->color }}@if($it->size) · {{ $it->size }}@endif)</span></span><span class="font-semibold">{{ tl($it->line_total) }}</span></li>
            @endforeach
        </ul>
        <div class="p-5 border-t border-tas-200 text-sm text-tas-700">Teslimat: {{ $order->address }}, {{ $order->district }} / {{ $order->city }}</div>
    </div>
    <div class="mt-8 flex justify-center gap-3"><a href="{{ route('shop') }}" class="btn-primary">Alışverişe devam</a><a href="{{ route('home') }}" class="btn-outline">Ana sayfa</a></div>
</div>
@endsection
