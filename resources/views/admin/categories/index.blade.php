@extends('layouts.admin')
@section('title', 'Kategoriler')
@section('actions')<a href="{{ route('admin.categories.create') }}" class="a-btn-primary">+ Yeni kategori</a>@endsection
@section('content')
<div class="a-card overflow-x-auto">
    <table class="w-full min-w-[640px]">
        <thead><tr><th class="a-th">Kategori</th><th class="a-th">Bağlantı</th><th class="a-th">Ürün</th><th class="a-th">Sıra</th><th class="a-th">Durum</th><th class="a-th text-right">İşlem</th></tr></thead>
        <tbody>
        @foreach($categories as $c)
            <tr class="hover:bg-tas-100/50">
                <td class="a-td"><div class="flex items-center gap-3">@if($c->image)<img src="{{ asset($c->image) }}" class="h-12 w-12 object-cover rounded bg-tas-100" alt="">@endif<div><p class="font-semibold">{{ $c->name }}</p><p class="text-xs text-tas-500 line-clamp-1">{{ $c->description }}</p></div></div></td>
                <td class="a-td text-tas-500 text-xs font-mono">/magaza?kategori={{ $c->slug }}</td>
                <td class="a-td">{{ $c->products_count }}</td>
                <td class="a-td">{{ $c->sort_order }}</td>
                <td class="a-td">{!! $c->is_active ? '<span class="text-emerald-700 text-xs font-semibold">Aktif</span>' : '<span class="text-tas-500 text-xs">Pasif</span>' !!}</td>
                <td class="a-td text-right whitespace-nowrap">
                    <a href="{{ route('admin.categories.edit', $c) }}" class="a-btn-ghost h-8">Düzenle</a>
                    <form method="post" action="{{ route('admin.categories.destroy', $c) }}" class="inline" onsubmit="return confirm('Kategori silinsin mi?')">@csrf @method('DELETE')<button class="a-btn-danger h-8">Sil</button></form>
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>
</div>
@endsection
