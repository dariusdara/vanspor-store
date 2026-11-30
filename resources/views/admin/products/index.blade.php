@extends('layouts.admin')
@section('title', 'Ürünler')
@section('actions')<a href="{{ route('admin.products.create') }}" class="a-btn-primary">@include('partials.icon', ['name' => 'plus', 'class' => 'h-4 w-4']) Yeni ürün</a>@endsection
@section('content')
<form method="get" class="a-card p-4 flex flex-wrap gap-3 items-end">
    <div class="flex-1 min-w-[180px]"><label class="a-label">Ara</label><input name="q" value="{{ request('q') }}" class="a-input" placeholder="Ürün adı veya kodu"></div>
    <div><label class="a-label">Kategori</label><select name="kategori" class="a-input"><option value="">Tümü</option>@foreach($categories as $c)<option value="{{ $c->id }}" @selected(request('kategori') == $c->id)>{{ $c->name }}</option>@endforeach</select></div>
    <div><label class="a-label">Durum</label><select name="durum" class="a-input"><option value="">Tümü</option><option value="yayinda" @selected(request('durum') === 'yayinda')>Yayında</option><option value="taslak" @selected(request('durum') === 'taslak')>Yayında değil</option></select></div>
    <button class="a-btn-dark">Filtrele</button>
</form>
<div class="a-card mt-4 overflow-x-auto">
    <table class="w-full min-w-[860px]">
        <thead><tr><th class="a-th">Ürün</th><th class="a-th">Kategori</th><th class="a-th">Fiyat</th><th class="a-th">Stok</th><th class="a-th">Durum</th><th class="a-th">Yayın</th><th class="a-th text-right">İşlem</th></tr></thead>
        <tbody>
        @forelse($products as $p)
            <tr class="hover:bg-tas-100/50">
                <td class="a-td"><div class="flex items-center gap-3"><img src="{{ $p->imageUrl() }}" alt="" class="h-14 w-11 object-cover rounded bg-tas-100"><div><a href="{{ route('admin.products.edit', $p) }}" class="font-semibold hover:text-bordo">{{ $p->name }}</a><p class="text-xs text-tas-500">{{ $p->code }} · {{ count($p->colors ?? []) }} renk</p></div></div></td>
                <td class="a-td text-tas-700">{{ $p->category->name ?? '–' }}</td>
                <td class="a-td"><span class="font-semibold">{{ tl($p->price) }}</span>@if($p->old_price)<br><span class="text-xs text-tas-500 line-through">{{ tl($p->old_price) }}</span>@endif</td>
                <td class="a-td"><span class="{{ $p->stock < 15 ? 'text-red-700 font-semibold' : '' }}">{{ $p->stock }}</span></td>
                <td class="a-td"><span class="rounded px-1.5 py-0.5 text-[10px] font-bold bg-amber-100 text-amber-800">{{ $p->status }}</span></td>
                <td class="a-td">
                    <form method="post" action="{{ route('admin.products.toggle', $p) }}">@csrf @method('PATCH')
                        <button class="relative inline-flex h-6 w-11 items-center rounded-full transition {{ $p->is_published ? 'bg-emerald-500' : 'bg-tas-300' }}" title="{{ $p->is_published ? 'Yayından kaldır' : 'Yayına al' }}" aria-label="Yayın durumunu değiştir"><span class="inline-block h-5 w-5 rounded-full bg-white shadow transform transition {{ $p->is_published ? 'translate-x-5' : 'translate-x-0.5' }}"></span></button>
                    </form>
                </td>
                <td class="a-td text-right whitespace-nowrap">
                    <a href="{{ route('product', $p) }}" target="_blank" class="a-btn-ghost h-8 px-2.5" title="Mağazada gör">@include('partials.icon', ['name' => 'eye', 'class' => 'h-4 w-4'])</a>
                    <a href="{{ route('admin.products.edit', $p) }}" class="a-btn-ghost h-8 px-2.5" title="Düzenle">@include('partials.icon', ['name' => 'edit', 'class' => 'h-4 w-4'])</a>
                    <form method="post" action="{{ route('admin.products.destroy', $p) }}" class="inline" onsubmit="return confirm('“{{ addslashes($p->name) }}” silinsin mi? Bu işlem geri alınamaz.')">@csrf @method('DELETE')<button class="a-btn-danger h-8 px-2.5" title="Sil">@include('partials.icon', ['name' => 'trash', 'class' => 'h-4 w-4'])</button></form>
                </td>
            </tr>
        @empty
            <tr><td colspan="7" class="a-td text-center text-tas-500 py-10">Ürün bulunamadı.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
<div class="mt-4">{{ $products->links('partials.pagination') }}</div>
@endsection
