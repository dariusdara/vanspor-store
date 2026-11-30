@extends('layouts.admin')
@section('title', $category->exists ? 'Kategoriyi düzenle' : 'Yeni kategori')
@section('content')
<form method="post" enctype="multipart/form-data" action="{{ $category->exists ? route('admin.categories.update', $category) : route('admin.categories.store') }}" class="a-card p-6 max-w-2xl space-y-4">
    @csrf @if($category->exists) @method('PUT') @endif
    <div class="grid sm:grid-cols-2 gap-4">
        <div><label class="a-label">Kategori adı *</label><input name="name" value="{{ old('name', $category->name) }}" class="a-input" required maxlength="120"></div>
        <div><label class="a-label">Bağlantı (slug)</label><input name="slug" value="{{ old('slug', $category->slug) }}" class="a-input" placeholder="otomatik"></div>
    </div>
    <div><label class="a-label">Açıklama</label><textarea name="description" rows="3" class="a-input" maxlength="500">{{ old('description', $category->description) }}</textarea></div>
    <div class="grid sm:grid-cols-2 gap-4">
        <div><label class="a-label">Sıra</label><input type="number" name="sort_order" min="0" value="{{ old('sort_order', $category->sort_order ?? 0) }}" class="a-input"></div>
        <label class="flex items-center gap-2 text-sm mt-6"><input type="checkbox" name="is_active" value="1" class="h-5 w-5 accent-bordo" @checked(old('is_active', $category->is_active))> Aktif</label>
    </div>
    <div><label class="a-label">Kategori görseli (JPG/PNG/WEBP, maks. 2 MB)</label>
        @if($category->image)<img src="{{ asset($category->image) }}" class="mb-2 h-24 w-24 object-cover rounded bg-tas-100" alt="">@endif
        <input type="file" name="image_upload" accept="image/jpeg,image/png,image/webp" class="text-sm">
    </div>
    <div class="flex gap-2"><button class="a-btn-primary">Kaydet</button><a href="{{ route('admin.categories.index') }}" class="a-btn-ghost">Vazgeç</a></div>
</form>
@endsection
