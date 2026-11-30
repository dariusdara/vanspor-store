@extends('layouts.admin')
@section('title', 'Mağaza ayarları')
@section('content')
<form method="post" enctype="multipart/form-data" action="{{ route('admin.settings.update') }}" class="grid xl:grid-cols-2 gap-4 max-w-6xl">
    @csrf @method('PUT')
    <div class="a-card p-6 space-y-4">
        <h2 class="font-semibold">Marka</h2>
        <div><label class="a-label">Mağaza adı *</label><input name="store_name" value="{{ old('store_name', $s['store_name']) }}" class="a-input" required maxlength="80"></div>
        <div><label class="a-label">Alt başlık</label><input name="store_tagline" value="{{ old('store_tagline', $s['store_tagline']) }}" class="a-input" maxlength="120"></div>
        <div><label class="a-label">Ana sayfa sloganı</label><input name="hero_slogan" value="{{ old('hero_slogan', $s['hero_slogan']) }}" class="a-input" maxlength="160"></div>
        <div><label class="a-label">Üst bilgilendirme bandı</label><input name="announcement" value="{{ old('announcement', $s['announcement']) }}" class="a-input" maxlength="200"></div>
        <div><label class="a-label">Logo (JPG/PNG/WEBP, maks. 2 MB)</label>
            <div class="flex items-center gap-4 p-3 rounded-md bg-tas-100">@include('partials.logo')</div>
            <input type="file" name="logo_upload" accept="image/jpeg,image/png,image/webp" class="text-sm mt-2">
            @if($s['logo'])<label class="flex items-center gap-2 text-sm mt-2"><input type="checkbox" name="remove_logo" value="1" class="accent-bordo"> Yüklenen logoyu kaldır (varsayılan logoya dön)</label>@endif
        </div>
    </div>
    <div class="space-y-4">
        <div class="a-card p-6 space-y-4">
            <h2 class="font-semibold">İletişim bilgileri</h2>
            <div class="grid sm:grid-cols-2 gap-4">
                <div><label class="a-label">E-posta</label><input type="email" name="contact_email" value="{{ old('contact_email', $s['contact_email']) }}" class="a-input"></div>
                <div><label class="a-label">Telefon</label><input name="contact_phone" value="{{ old('contact_phone', $s['contact_phone']) }}" class="a-input"></div>
            </div>
            <div><label class="a-label">Adres</label><input name="contact_address" value="{{ old('contact_address', $s['contact_address']) }}" class="a-input" maxlength="300"></div>
        </div>
        <div class="a-card p-6 space-y-4">
            <h2 class="font-semibold">Sosyal medya</h2>
            <div class="grid sm:grid-cols-2 gap-4">
                @foreach(['instagram' => 'Instagram', 'x' => 'X (Twitter)', 'youtube' => 'YouTube', 'tiktok' => 'TikTok'] as $k => $l)
                    <div><label class="a-label">{{ $l }}</label><input type="url" name="{{ $k }}" value="{{ old($k, $s[$k]) }}" class="a-input" placeholder="https://"></div>
                @endforeach
            </div>
        </div>
        <div class="a-card p-6 space-y-4">
            <h2 class="font-semibold">Demo kargo kuralları</h2>
            <div class="grid sm:grid-cols-2 gap-4">
                <div><label class="a-label">Ücretsiz kargo limiti (₺)</label><input type="number" step="0.01" name="free_shipping_limit" value="{{ old('free_shipping_limit', $s['free_shipping_limit']) }}" class="a-input"></div>
                <div><label class="a-label">Kargo ücreti (₺)</label><input type="number" step="0.01" name="shipping_fee" value="{{ old('shipping_fee', $s['shipping_fee']) }}" class="a-input"></div>
            </div>
        </div>
        <button class="a-btn-primary">Ayarları kaydet</button>
    </div>
</form>
@endsection
