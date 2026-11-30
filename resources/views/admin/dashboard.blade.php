@extends('layouts.admin')
@section('title', 'Dashboard')
@section('content')
<div class="grid grid-cols-2 xl:grid-cols-4 gap-4">
    @foreach([['Toplam ürün', $stats['products'], $stats['published'].' yayında', 'tag', false], ['Kategori', $stats['categories'], 'aktif kategori yapısı', 'grid', false], ['Demo sipariş', $stats['orders'], tl($stats['revenue']).' demo ciro', 'cart', false], ['Bülten aboneliği', $stats['subscribers'], $stats['low_stock'].' üründe stok azaldı', 'users', false]] as [$l, $v, $s, $ic, $isSample])
        <div class="a-card p-5">
            <div class="flex items-center justify-between"><p class="text-sm text-tas-500">{{ $l }}</p><span class="h-9 w-9 rounded-md bg-bordo-50 text-bordo grid place-items-center">@include('partials.icon', ['name' => $ic, 'class' => 'h-[18px] w-[18px]'])</span></div>
            <p class="text-3xl font-bold mt-2">{{ $v }}</p>
            <p class="text-xs text-tas-500 mt-1">{{ $s }}</p>
        </div>
    @endforeach
</div>

<div class="grid xl:grid-cols-3 gap-4 mt-4">
    @php($max = max(array_column($sample, 'value')))
    <div class="a-card p-5 xl:col-span-2">
        <div class="flex items-center justify-between gap-3">
            <div><h2 class="font-semibold">Aylık satış grafiği</h2><p class="text-xs text-tas-500">Son 12 ay · ₺</p></div>
            <span class="sample-tag">@include('partials.icon', ['name' => 'info', 'class' => 'h-3 w-3']) Örnek veri – gerçek değildir</span>
        </div>
        <div class="mt-6 h-64 flex items-end gap-2 sm:gap-3 border-b border-l border-tas-200 pl-2 pb-0 relative">
            @foreach([0.25, 0.5, 0.75] as $g)<div class="absolute left-0 right-0 border-t border-dashed border-tas-200" style="bottom: {{ $g * 100 }}%"></div>@endforeach
            @foreach($sample as $m)
                <div class="flex-1 h-full flex flex-col justify-end items-center group relative">
                    <div class="absolute -top-1 opacity-0 group-hover:opacity-100 transition bg-ink text-white text-[11px] rounded px-2 py-1 whitespace-nowrap z-10" style="bottom: calc({{ $m['value'] / $max * 100 }}% + 6px); top:auto">{{ tl($m['value']) }}</div>
                    <div class="w-full max-w-[34px] rounded-t {{ $loop->last ? 'bg-kirmizi' : 'bg-bordo/80 group-hover:bg-bordo' }}" style="height: {{ round($m['value'] / $max * 100, 1) }}%"></div>
                </div>
            @endforeach
        </div>
        <div class="flex gap-2 sm:gap-3 pl-2 mt-2">@foreach($sample as $m)<span class="flex-1 text-center text-[11px] text-tas-500">{{ $m['label'] }}</span>@endforeach</div>
    </div>
    <div class="a-card p-5">
        <div class="flex items-center justify-between gap-2"><h2 class="font-semibold">Kategoriye göre satış</h2><span class="sample-tag">Örnek</span></div>
        @php($catMax = max(1, $byCategory->max('sold')))
        <ul class="mt-5 space-y-4">
            @foreach($byCategory as $c)
                <li><div class="flex justify-between text-sm"><span>{{ $c->name }}</span><span class="font-semibold">{{ (int) $c->sold }} adet</span></div><div class="mt-1.5 h-2 rounded-full bg-tas-100"><div class="h-full rounded-full bg-bordo" style="width: {{ round($c->sold / $catMax * 100) }}%"></div></div></li>
            @endforeach
        </ul>
        <p class="text-xs text-tas-500 mt-5">Satış adetleri demo seed verisi ve demo siparişlerden hesaplanır.</p>
    </div>
</div>

<div class="grid xl:grid-cols-2 gap-4 mt-4">
    <div class="a-card overflow-hidden">
        <div class="p-5 flex items-center justify-between"><h2 class="font-semibold">Son siparişler</h2><a href="{{ route('admin.orders.index') }}" class="text-sm text-bordo font-semibold">Tümü →</a></div>
        <div class="overflow-x-auto"><table class="w-full">
            <thead><tr><th class="a-th">Sipariş</th><th class="a-th">Müşteri</th><th class="a-th">Durum</th><th class="a-th text-right">Tutar</th></tr></thead>
            <tbody>
            @forelse($recent as $o)
                <tr class="hover:bg-tas-100/50"><td class="a-td"><a href="{{ route('admin.orders.show', $o) }}" class="font-semibold text-bordo">{{ $o->order_number }}</a><p class="text-xs text-tas-500">{{ $o->created_at->format('d.m.Y H:i') }}</p></td><td class="a-td">{{ $o->customer_name }}</td><td class="a-td">@include('admin.orders.badge', ['order' => $o])</td><td class="a-td text-right font-semibold whitespace-nowrap">{{ tl($o->total) }}</td></tr>
            @empty
                <tr><td colspan="4" class="a-td text-center text-tas-500">Henüz sipariş yok.</td></tr>
            @endforelse
            </tbody>
        </table></div>
    </div>
    <div class="a-card overflow-hidden">
        <div class="p-5 flex items-center justify-between gap-2"><h2 class="font-semibold">En çok incelenen ürünler</h2><span class="sample-tag">Başlangıç değerleri örnek</span></div>
        <ul class="divide-y divide-tas-200">
            @foreach($mostViewed as $p)
                <li class="flex items-center gap-3 px-5 py-3">
                    <img src="{{ $p->imageUrl() }}" alt="" class="h-12 w-10 object-cover rounded bg-tas-100">
                    <div class="flex-1 min-w-0"><a href="{{ route('admin.products.edit', $p) }}" class="text-sm font-semibold hover:text-bordo truncate block">{{ $p->name }}</a><p class="text-xs text-tas-500">{{ $p->code }}</p></div>
                    <span class="text-sm font-semibold flex items-center gap-1">@include('partials.icon', ['name' => 'eye', 'class' => 'h-4 w-4 text-tas-500']) {{ number_format($p->views, 0, ',', '.') }}</span>
                </li>
            @endforeach
        </ul>
    </div>
</div>
@endsection
