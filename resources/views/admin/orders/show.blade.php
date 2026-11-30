@extends('layouts.admin')
@section('title', 'Sipariş '.$order->order_number)
@section('actions')<a href="{{ route('admin.orders.index') }}" class="a-btn-ghost">← Siparişler</a>@endsection
@section('content')
<div class="grid xl:grid-cols-3 gap-4">
    <div class="xl:col-span-2 space-y-4">
        <div class="a-card overflow-x-auto">
            <div class="p-5 flex items-center justify-between"><h2 class="font-semibold">Ürünler</h2>@include('admin.orders.badge')</div>
            <table class="w-full min-w-[560px]">
                <thead><tr><th class="a-th">Ürün</th><th class="a-th">Seçenek</th><th class="a-th">Adet</th><th class="a-th text-right">Birim</th><th class="a-th text-right">Toplam</th></tr></thead>
                <tbody>
                @foreach($order->items as $it)
                    <tr>
                        <td class="a-td"><div class="flex items-center gap-3">@if($it->product)<img src="{{ asset($it->product->images[$it->color]['front'] ?? $it->product->main_image) }}" class="h-12 w-10 object-cover rounded bg-tas-100" alt="">@endif<div><p class="font-semibold">{{ $it->product_name }}</p><p class="text-xs text-tas-500">{{ $it->product_code }}</p></div></div></td>
                        <td class="a-td text-tas-700">{{ $it->color }}@if($it->size) · {{ $it->size }}@endif</td>
                        <td class="a-td">{{ $it->quantity }}</td>
                        <td class="a-td text-right">{{ tl($it->unit_price) }}</td>
                        <td class="a-td text-right font-semibold">{{ tl($it->line_total) }}</td>
                    </tr>
                @endforeach
                </tbody>
            </table>
            <dl class="p-5 border-t border-tas-200 text-sm space-y-1.5 max-w-xs ml-auto">
                <div class="flex justify-between"><dt class="text-tas-500">Ara toplam</dt><dd>{{ tl($order->subtotal) }}</dd></div>
                <div class="flex justify-between"><dt class="text-tas-500">Kargo</dt><dd>{{ $order->shipping > 0 ? tl($order->shipping) : 'Ücretsiz' }}</dd></div>
                <div class="flex justify-between font-bold text-base pt-1.5 border-t border-tas-200"><dt>Toplam</dt><dd>{{ tl($order->total) }}</dd></div>
            </dl>
        </div>
        @if($order->note)<div class="a-card p-5"><h2 class="font-semibold">Müşteri notu</h2><p class="text-sm text-tas-700 mt-2">{{ $order->note }}</p></div>@endif
    </div>
    <div class="space-y-4">
        <div class="a-card p-5">
            <h2 class="font-semibold">Sipariş durumu</h2>
            <form method="post" action="{{ route('admin.orders.status', $order) }}" class="mt-3 flex gap-2">@csrf @method('PATCH')
                <select name="status" class="a-input">@foreach(\App\Models\Order::STATUSES as $k => $v)<option value="{{ $k }}" @selected($order->status === $k)>{{ $v }}</option>@endforeach</select>
                <button class="a-btn-primary">Güncelle</button>
            </form>
            @if($order->status !== 'iptal')
                <form method="post" action="{{ route('admin.orders.cancel', $order) }}" class="mt-3" onsubmit="return confirm('Sipariş iptal edilsin mi?')">@csrf @method('PATCH')<button class="a-btn-danger w-full">Siparişi iptal et</button></form>
            @endif
            <p class="text-xs text-tas-500 mt-3">Bu bir demo siparişidir; ödeme alınmamıştır ve gönderim yapılmaz.</p>
        </div>
        <div class="a-card p-5 text-sm space-y-2">
            <h2 class="font-semibold mb-1">Müşteri</h2>
            <p>{{ $order->customer_name }}</p>
            <p class="text-tas-700">{{ $order->customer_email }}</p>
            <p class="text-tas-700">{{ $order->customer_phone }}</p>
            <h2 class="font-semibold pt-3">Teslimat adresi</h2>
            <p class="text-tas-700">{{ $order->address }}<br>{{ $order->district }} / {{ $order->city }}</p>
            <p class="text-xs text-tas-500 pt-3">Oluşturulma: {{ $order->created_at->format('d.m.Y H:i') }}</p>
        </div>
    </div>
</div>
@endsection
