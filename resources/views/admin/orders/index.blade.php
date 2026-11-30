@extends('layouts.admin')
@section('title', 'Siparişler')
@section('content')
<form method="get" class="a-card p-4 flex flex-wrap gap-3 items-end">
    <div class="flex-1 min-w-[200px]"><label class="a-label">Ara</label><input name="q" value="{{ request('q') }}" class="a-input" placeholder="Sipariş no, müşteri adı veya e-posta"></div>
    <div><label class="a-label">Durum</label><select name="durum" class="a-input"><option value="">Tümü</option>@foreach(\App\Models\Order::STATUSES as $k => $v)<option value="{{ $k }}" @selected(request('durum') === $k)>{{ $v }}</option>@endforeach</select></div>
    <button class="a-btn-dark">Filtrele</button>
</form>
<div class="a-card mt-4 overflow-x-auto">
    <table class="w-full min-w-[760px]">
        <thead><tr><th class="a-th">Sipariş no</th><th class="a-th">Tarih</th><th class="a-th">Müşteri</th><th class="a-th">Ürün</th><th class="a-th">Durum</th><th class="a-th text-right">Toplam</th></tr></thead>
        <tbody>
        @forelse($orders as $o)
            <tr class="hover:bg-tas-100/50">
                <td class="a-td"><a href="{{ route('admin.orders.show', $o) }}" class="font-semibold text-bordo">{{ $o->order_number }}</a></td>
                <td class="a-td text-tas-700">{{ $o->created_at->format('d.m.Y H:i') }}</td>
                <td class="a-td">{{ $o->customer_name }}<p class="text-xs text-tas-500">{{ $o->city }}</p></td>
                <td class="a-td">{{ $o->items_count }} kalem</td>
                <td class="a-td">@include('admin.orders.badge', ['order' => $o])</td>
                <td class="a-td text-right font-semibold whitespace-nowrap">{{ tl($o->total) }}</td>
            </tr>
        @empty
            <tr><td colspan="6" class="a-td text-center text-tas-500 py-10">Sipariş bulunamadı.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
<div class="mt-4">{{ $orders->links('partials.pagination') }}</div>
@endsection
