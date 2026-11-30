@extends('layouts.admin')
@section('title', $banner->exists ? 'Bannerı düzenle' : 'Yeni banner')
@section('content')
<form method="post" enctype="multipart/form-data" action="{{ $banner->exists ? route('admin.banners.update', $banner) : route('admin.banners.store') }}" class="a-card p-6 max-w-3xl space-y-4">
    @csrf @if($banner->exists) @method('PUT') @endif
    <div><label class="a-label">Üst başlık</label><input name="eyebrow" value="{{ old('eyebrow', $banner->eyebrow) }}" class="a-input" maxlength="120"></div>
    <div><label class="a-label">Başlık *</label><input name="title" value="{{ old('title', $banner->title) }}" class="a-input" required maxlength="200"></div>
    <div><label class="a-label">Alt metin</label><textarea name="subtitle" rows="2" class="a-input" maxlength="400">{{ old('subtitle', $banner->subtitle) }}</textarea></div>
    <div class="grid sm:grid-cols-2 gap-4">
        <div><label class="a-label">Buton metni</label><input name="button_text" value="{{ old('button_text', $banner->button_text) }}" class="a-input" maxlength="60"></div>
        <div><label class="a-label">Buton bağlantısı</label><input name="button_url" value="{{ old('button_url', $banner->button_url) }}" class="a-input" placeholder="/magaza" maxlength="300"></div>
    </div>
    <div class="grid sm:grid-cols-2 gap-4">
        <div><label class="a-label">Tema</label><select name="theme" class="a-input"><option value="dark" @selected(old('theme', $banner->theme) === 'dark')>Koyu</option><option value="light" @selected(old('theme', $banner->theme) === 'light')>Açık</option></select></div>
        <label class="flex items-center gap-2 text-sm mt-6"><input type="checkbox" name="is_active" value="1" class="h-5 w-5 accent-bordo" @checked(old('is_active', $banner->is_active))> Aktif</label>
    </div>
    <div><label class="a-label">Banner görseli (önerilen 1600×900, JPG/PNG/WEBP, maks. 2 MB)</label>
        @if($banner->image)<img src="{{ asset($banner->image) }}" class="mb-2 h-40 w-full max-w-md object-cover rounded bg-tas-100" alt="">@endif
        <input type="file" name="image_upload" accept="image/jpeg,image/png,image/webp" class="text-sm">
    </div>
    <div class="flex gap-2"><button class="a-btn-primary">Kaydet</button><a href="{{ route('admin.banners.index') }}" class="a-btn-ghost">Vazgeç</a></div>
</form>
@endsection
