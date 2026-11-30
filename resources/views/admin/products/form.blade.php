@extends('layouts.admin')
@section('title', $product->exists ? 'Ürünü düzenle' : 'Yeni ürün')
@section('actions')
    @if($product->exists)<a href="{{ route('product', $product) }}" target="_blank" class="a-btn-ghost">Mağazada gör</a>@endif
@endsection
@section('content')
@php($colors = old('colors', $product->colors ?: [['name' => 'Siyah', 'hex' => '#121212']]))
<form method="post" enctype="multipart/form-data" action="{{ $product->exists ? route('admin.products.update', $product) : route('admin.products.store') }}" class="grid xl:grid-cols-3 gap-4"
      x-data="{ colors: @js(array_values($colors)) }">
    @csrf @if($product->exists) @method('PUT') @endif
    <div class="xl:col-span-2 space-y-4">
        <div class="a-card p-5 space-y-4">
            <h2 class="font-semibold">Temel bilgiler</h2>
            <div class="grid sm:grid-cols-3 gap-4">
                <div class="sm:col-span-2"><label class="a-label">Ürün adı *</label><input name="name" value="{{ old('name', $product->name) }}" class="a-input" required maxlength="160"></div>
                <div><label class="a-label">Ürün kodu *</label><input name="code" value="{{ old('code', $product->code) }}" class="a-input uppercase" required maxlength="40" placeholder="VS-TS-099"></div>
            </div>
            <div><label class="a-label">Kısa açıklama</label><input name="short_description" value="{{ old('short_description', $product->short_description) }}" class="a-input" maxlength="300"></div>
            <div><label class="a-label">Ürün açıklaması</label><textarea name="description" rows="6" class="a-input" maxlength="5000">{{ old('description', $product->description) }}</textarea></div>
            <div><label class="a-label">Özellikler (her satıra bir özellik)</label><textarea name="features_text" rows="4" class="a-input" maxlength="2000">{{ old('features_text', implode("\n", $product->features ?? [])) }}</textarea></div>
        </div>

        <div class="a-card p-5">
            <div class="flex items-center justify-between"><h2 class="font-semibold">Renkler ve görseller</h2><button type="button" class="a-btn-ghost h-8" @click="colors.push({ name: '', hex: '#7A1428' })">+ Renk ekle</button></div>
            <p class="text-xs text-tas-500 mt-1">Her renk için ön, arka ve detay görseli yükleyebilirsiniz (JPG, PNG, WEBP · en fazla 2 MB). Yüklenmezse mevcut özgün SVG görseller kullanılır.</p>
            <div class="mt-4 space-y-3">
                <template x-for="(c, i) in colors" :key="i">
                    <div class="rounded-md border border-tas-200 p-3">
                        <div class="flex flex-wrap items-end gap-3">
                            <div class="flex-1 min-w-[140px]"><label class="a-label">Renk adı</label><input :name="`colors[${i}][name]`" x-model="c.name" class="a-input" maxlength="40"></div>
                            <div><label class="a-label">Renk kodu</label><div class="flex gap-2"><input type="color" x-model="c.hex" class="h-10 w-12 rounded border border-tas-300 p-1"><input :name="`colors[${i}][hex]`" x-model="c.hex" class="a-input w-28 font-mono uppercase" maxlength="7"></div></div>
                            <button type="button" class="a-btn-danger" @click="colors.splice(i, 1)" x-show="colors.length > 1">Kaldır</button>
                        </div>
                        <div class="mt-3 grid sm:grid-cols-3 gap-3">
                            @foreach(['front' => 'Ön görünüş', 'back' => 'Arka görünüş', 'detail' => 'Detay'] as $v => $vl)
                                <label class="block text-xs"><span class="a-label">{{ $vl }}</span>
                                    <div class="flex items-center gap-2">
                                        <template x-if="@js($product->images ?? []) [c.name] && @js($product->images ?? [])[c.name]['{{ $v }}']"><img :src="'{{ url('/') }}/' + @js($product->images ?? [])[c.name]['{{ $v }}']" class="h-12 w-10 object-cover rounded bg-tas-100"></template>
                                        <input type="file" :name="`color_images[${i}][{{ $v }}]`" accept="image/jpeg,image/png,image/webp" class="text-xs w-full file:mr-2 file:rounded file:border-0 file:bg-tas-100 file:px-2 file:py-1.5">
                                    </div>
                                </label>
                            @endforeach
                        </div>
                    </div>
                </template>
            </div>
        </div>
    </div>

    <div class="space-y-4">
        <div class="a-card p-5 space-y-4">
            <h2 class="font-semibold">Yayın</h2>
            <label class="flex items-center justify-between text-sm"><span>Mağazada yayında</span><input type="checkbox" name="is_published" value="1" class="h-5 w-5 accent-bordo" @checked(old('is_published', $product->is_published))></label>
            <label class="flex items-center justify-between text-sm"><span>Öne çıkan</span><input type="checkbox" name="is_featured" value="1" class="h-5 w-5 accent-bordo" @checked(old('is_featured', $product->is_featured))></label>
            <label class="flex items-center justify-between text-sm"><span>Yeni ürün</span><input type="checkbox" name="is_new" value="1" class="h-5 w-5 accent-bordo" @checked(old('is_new', $product->is_new))></label>
            <label class="flex items-center justify-between text-sm"><span>Çok satan</span><input type="checkbox" name="is_bestseller" value="1" class="h-5 w-5 accent-bordo" @checked(old('is_bestseller', $product->is_bestseller))></label>
            <div><label class="a-label">Ürün durumu</label><select name="status" class="a-input">@foreach(['DEMO', 'AKTİF', 'PASİF'] as $s)<option @selected(old('status', $product->status) === $s)>{{ $s }}</option>@endforeach</select></div>
            <button class="a-btn-primary w-full">{{ $product->exists ? 'Değişiklikleri kaydet' : 'Ürünü oluştur' }}</button>
        </div>
        <div class="a-card p-5 space-y-4">
            <h2 class="font-semibold">Fiyat ve stok</h2>
            <div class="grid grid-cols-2 gap-3">
                <div><label class="a-label">Satış fiyatı (₺) *</label><input type="number" step="0.01" min="0" name="price" value="{{ old('price', $product->price) }}" class="a-input" required></div>
                <div><label class="a-label">Eski fiyat (₺)</label><input type="number" step="0.01" min="0" name="old_price" value="{{ old('old_price', $product->old_price) }}" class="a-input"></div>
            </div>
            <div><label class="a-label">Stok adedi *</label><input type="number" min="0" name="stock" value="{{ old('stock', $product->stock) }}" class="a-input" required></div>
        </div>
        <div class="a-card p-5 space-y-4">
            <h2 class="font-semibold">Düzen</h2>
            <div><label class="a-label">Kategori *</label><select name="category_id" class="a-input" required>@foreach($categories as $c)<option value="{{ $c->id }}" @selected(old('category_id', $product->category_id) == $c->id)>{{ $c->name }}</option>@endforeach</select></div>
            <div><label class="a-label">Bedenler / seçenekler (virgülle)</label><input name="sizes_text" value="{{ old('sizes_text', implode(', ', $product->sizes ?? [])) }}" class="a-input" placeholder="S, M, L, XL"></div>
            <div><label class="a-label">Beden bilgisi</label><input name="size_info" value="{{ old('size_info', $product->size_info) }}" class="a-input" maxlength="300"></div>
            <div><label class="a-label">Koleksiyonlar</label>
                @php($sel = old('collections', $product->exists ? $product->collections->pluck('id')->all() : []))
                <div class="space-y-1.5 max-h-44 overflow-y-auto rounded-md border border-tas-200 p-2">
                    @foreach($collections as $col)<label class="flex items-center gap-2 text-sm"><input type="checkbox" name="collections[]" value="{{ $col->id }}" class="accent-bordo" @checked(in_array($col->id, $sel))> {{ $col->name }}</label>@endforeach
                </div>
            </div>
            <div><label class="a-label">Ana görsel (liste kapak)</label>
                @if($product->main_image)<img src="{{ $product->imageUrl() }}" alt="" class="mb-2 h-28 w-22 object-cover rounded bg-tas-100">@endif
                <input type="file" name="main_image_upload" accept="image/jpeg,image/png,image/webp" class="text-xs file:mr-2 file:rounded file:border-0 file:bg-tas-100 file:px-2 file:py-1.5">
            </div>
        </div>
    </div>
</form>
@endsection
