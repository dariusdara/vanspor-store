@extends('layouts.admin')
@section('title', $collection->exists ? 'Koleksiyonu düzenle' : 'Yeni koleksiyon')
@section('content')
<form method="post" enctype="multipart/form-data" action="{{ $collection->exists ? route('admin.collections.update', $collection) : route('admin.collections.store') }}" class="grid xl:grid-cols-3 gap-4" x-data="{ f: '' }">
    @csrf @if($collection->exists) @method('PUT') @endif
    <div class="xl:col-span-2 a-card p-6 space-y-4">
        <div class="grid sm:grid-cols-2 gap-4">
            <div><label class="a-label">Koleksiyon adı *</label><input name="name" value="{{ old('name', $collection->name) }}" class="a-input" required maxlength="120"></div>
            <div><label class="a-label">Bağlantı (slug)</label><input name="slug" value="{{ old('slug', $collection->slug) }}" class="a-input" placeholder="otomatik"></div>
        </div>
        <div><label class="a-label">Kısa slogan</label><input name="tagline" value="{{ old('tagline', $collection->tagline) }}" class="a-input" maxlength="200"></div>
        <div><label class="a-label">Açıklama</label><textarea name="description" rows="4" class="a-input" maxlength="2000">{{ old('description', $collection->description) }}</textarea></div>
        <div>
            <div class="flex items-end justify-between gap-3"><label class="a-label">Koleksiyondaki ürünler</label><input x-model="f" placeholder="Ürün ara…" class="a-input h-8 w-48 text-xs"></div>
            @php($sel = old('products', $selected))
            <div class="mt-2 grid sm:grid-cols-2 gap-1 max-h-80 overflow-y-auto rounded-md border border-tas-200 p-2">
                @foreach($products as $p)
                    <label class="flex items-center gap-2 text-sm px-1.5 py-1 rounded hover:bg-tas-100" x-show="!f || @js(mb_strtolower($p->name.' '.$p->code)).includes(f.toLocaleLowerCase('tr'))"><input type="checkbox" name="products[]" value="{{ $p->id }}" class="accent-bordo" @checked(in_array($p->id, $sel))> <span class="truncate">{{ $p->name }}</span> <span class="text-[10px] text-tas-500 ml-auto">{{ $p->code }}</span></label>
                @endforeach
            </div>
        </div>
    </div>
    <div class="a-card p-6 space-y-4 self-start">
        <div><label class="a-label">Tema</label><select name="theme" class="a-input">@foreach(['bordo' => 'Bordo', 'dark' => 'Koyu', 'red' => 'Kırmızı', 'light' => 'Açık'] as $k => $v)<option value="{{ $k }}" @selected(old('theme', $collection->theme) === $k)>{{ $v }}</option>@endforeach</select></div>
        <div><label class="a-label">Sıra</label><input type="number" name="sort_order" min="0" value="{{ old('sort_order', $collection->sort_order ?? 0) }}" class="a-input"></div>
        <label class="flex items-center gap-2 text-sm"><input type="checkbox" name="is_featured" value="1" class="h-5 w-5 accent-bordo" @checked(old('is_featured', $collection->is_featured))> Ana sayfada öne çıkar</label>
        <label class="flex items-center gap-2 text-sm"><input type="checkbox" name="is_active" value="1" class="h-5 w-5 accent-bordo" @checked(old('is_active', $collection->is_active))> Aktif</label>
        <div><label class="a-label">Koleksiyon görseli</label>
            @if($collection->image)<img src="{{ asset($collection->image) }}" class="mb-2 h-32 w-full object-cover rounded bg-tas-100" alt="">@endif
            <input type="file" name="image_upload" accept="image/jpeg,image/png,image/webp" class="text-sm"><p class="text-xs text-tas-500 mt-1">JPG/PNG/WEBP, en fazla 2 MB.</p>
        </div>
        <button class="a-btn-primary w-full">Kaydet</button>
    </div>
</form>
@endsection
