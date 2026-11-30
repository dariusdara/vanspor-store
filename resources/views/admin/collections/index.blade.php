@extends('layouts.admin')
@section('title', 'Koleksiyonlar')
@section('actions')<a href="{{ route('admin.collections.create') }}" class="a-btn-primary">+ Yeni koleksiyon</a>@endsection
@section('content')
<div class="grid sm:grid-cols-2 xl:grid-cols-3 gap-4">
    @foreach($collections as $c)
        <div class="a-card overflow-hidden flex flex-col">
            <div class="relative h-44 bg-ink">@if($c->image)<img src="{{ asset($c->image) }}" class="h-full w-full object-cover opacity-90" alt="">@endif
                <div class="absolute top-3 left-3 flex gap-1.5">@if($c->is_featured)<span class="rounded bg-white px-2 py-0.5 text-[10px] font-bold">ANA SAYFADA</span>@endif @unless($c->is_active)<span class="rounded bg-tas-300 px-2 py-0.5 text-[10px] font-bold">PASİF</span>@endunless</div>
            </div>
            <div class="p-4 flex-1"><p class="font-semibold">{{ $c->name }}</p><p class="text-sm text-tas-500">{{ $c->tagline }}</p><p class="text-xs text-tas-500 mt-2">{{ $c->products_count }} ürün</p></div>
            <div class="px-4 pb-4 flex gap-2">
                <a href="{{ route('admin.collections.edit', $c) }}" class="a-btn-ghost h-8 flex-1">Düzenle</a>
                <a href="{{ route('collection', $c) }}" target="_blank" class="a-btn-ghost h-8">Gör</a>
                <form method="post" action="{{ route('admin.collections.destroy', $c) }}" onsubmit="return confirm('Koleksiyon silinsin mi? Ürünler silinmez.')">@csrf @method('DELETE')<button class="a-btn-danger h-8">Sil</button></form>
            </div>
        </div>
    @endforeach
</div>
@endsection
