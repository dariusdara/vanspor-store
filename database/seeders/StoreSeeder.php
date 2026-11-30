<?php

namespace Database\Seeders;

use App\Models\Banner;
use App\Models\Category;
use App\Models\Collection;
use App\Models\Order;
use App\Models\Product;
use App\Models\Setting;
use App\Support\CatalogImages;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class StoreSeeder extends Seeder
{
    public function run(): void
    {
        $data = require database_path('data/catalog.php');
        $img = new CatalogImages;
        $C = $data['C'];

        foreach (Setting::DEFAULTS as $k => $v) {
            Setting::firstOrCreate(['key' => $k], ['value' => $v]);
        }

        $catModels = [];
        foreach ($data['categories'] as $i => [$slug, $name, $type, $desc]) {
            $image = $img->single("images/categories/$slug.svg", $type ?? 'oversize', ['#121212', '#7A1428', '#C8102E', '#F7F5F2'][$i % 4], ['silhouette', 'lake', 'tribune', 'cat', 'wave65', 'castle'][$i % 6]);
            $catModels[$slug] = Category::updateOrCreate(['slug' => $slug], [
                'name' => $name, 'description' => $desc, 'image' => $image, 'sort_order' => $i, 'is_active' => true,
            ]);
        }

        $colModels = [];
        foreach ($data['collections'] as $i => [$slug, $name, $tagline, $motif, $theme, $featured, $desc]) {
            $hex = ['bordo' => '#7A1428', 'dark' => '#121212', 'red' => '#C8102E', 'light' => '#EFE6D8'][$theme];
            $image = $img->single("images/collections/$slug.svg", 'poster', $hex, $motif, 'back', 'VANSPOR', mb_strtoupper($name));
            $colModels[$slug] = Collection::updateOrCreate(['slug' => $slug], [
                'name' => $name, 'tagline' => $tagline, 'description' => $desc, 'image' => $image,
                'theme' => $theme, 'is_featured' => $featured, 'is_active' => true, 'sort_order' => $i,
            ]);
        }

        mt_srand(65);
        foreach ($data['products'] as $row) {
            [$code, $name, $cat, $type, $motif, $colorKeys, $price, $old, $flags, $cols, $short, $back] = $row;
            $text = $row[12] ?? 'VANSPOR';
            $colors = array_map(fn ($k) => $C[$k], $colorKeys);
            [$features, $sizes, $sizeInfo] = $data['typeInfo'][$type];
            $images = $img->forProduct('VS-'.$code, $type, $motif, $colors, $back, $text);
            $first = $colors[0]['name'];

            $desc = $short.' '.$data['story'][$motif]."\n\n"
                .'Bu ürün Vanspor FK resmî mağaza demosu için özgün olarak tasarlanmıştır. Görseller temsilî mockup\'lardır. '
                .'Renk seçenekleri: '.implode(', ', array_column($colors, 'name')).'.';

            $product = Product::updateOrCreate(['code' => 'VS-'.$code], [
                'category_id' => $catModels[$cat]->id,
                'name' => $name,
                'slug' => Str::slug($name),
                'short_description' => $short,
                'description' => $desc,
                'features' => $features,
                'price' => $price,
                'old_price' => $old,
                'colors' => $colors,
                'sizes' => $sizes,
                'size_info' => $sizeInfo,
                'images' => $images,
                'main_image' => $images[$first]['front'],
                'design' => $motif,
                'stock' => mt_rand(8, 120),
                'views' => mt_rand(120, 2400),
                'sold_count' => str_contains($flags, 'b') ? mt_rand(60, 240) : mt_rand(0, 50),
                'is_published' => true,
                'is_featured' => str_contains($flags, 'f'),
                'is_new' => str_contains($flags, 'n'),
                'is_bestseller' => str_contains($flags, 'b'),
                'status' => 'DEMO',
            ]);
            $product->collections()->sync(array_map(fn ($s) => $colModels[$s]->id, $cols));
        }

        // Vitrin kartları için kategori/koleksiyon görsellerini ürün fotoğraflarından seç.
        foreach ($catModels as $cat) {
            $p = $cat->products()->orderByDesc('is_featured')->orderBy('id')->first();
            if ($p && str_ends_with($p->main_image, '.webp')) {
                $cat->update(['image' => $p->main_image]);
            }
        }
        foreach ($colModels as $col) {
            $p = $col->products()->whereHas('category', fn ($q) => $q->whereIn('slug', ['hoodie', 'sweatshirt', 'esofman']))->orderBy('products.id')->first()
                ?? $col->products()->orderBy('products.id')->first();
            if ($p && str_ends_with($p->main_image, '.webp')) {
                $col->update(['image' => $p->main_image]);
            }
        }

        if (! Banner::exists()) {
            $banners = [
                ['2026-27 SEZONU · DEMO KOLEKSİYON', 'KIRMIZI SİYAH SOKAKTA.', 'Vanspor\'un renkleri tribünden sokağa iniyor. Oversize kesimler, kulüp baskıları; taraftar olan da olmayan da giyer.', 'Koleksiyonu gör', '/magaza', 'lake'],
                ['TRİBÜN SERİSİ', 'SESİNİ YÜKSELT VANSPOR.', 'Kırmızı-siyah hoodie, atkı ve eşofmanlar. Maç günü de, sıradan bir salı da.', 'Tribün Serisi', '/koleksiyon/tribun-kulturu', 'tribune'],
                ['1982\'DEN BERİ', 'VAN\'IN TAKIMI VANSPOR.', 'Kale, göl ve şehir silüeti kulübün renkleriyle buluştu. Şehrin hikâyesi, takımın formasında.', 'Tarihi Van Serisi', '/koleksiyon/tarihi-van', 'castle'],
            ];
            foreach ($banners as $i => [$eyebrow, $title, $sub, $btn, $url, $scene]) {
                Banner::create([
                    'eyebrow' => $eyebrow, 'title' => $title, 'subtitle' => $sub, 'button_text' => $btn, 'button_url' => $url,
                    'image' => $img->scene("images/banners/$scene.svg", $scene), 'theme' => 'dark', 'sort_order' => $i, 'is_active' => true,
                ]);
            }
        }

        if (! Order::exists()) {
            $this->sampleOrders();
        }
    }

    private function sampleOrders(): void
    {
        $names = [['Ayşe Yılmaz', 'Van', 'İpekyolu'], ['Mehmet Demir', 'İstanbul', 'Kadıköy'], ['Zeynep Kaya', 'Ankara', 'Çankaya'], ['Ali Şahin', 'Van', 'Tuşba'], ['Elif Arslan', 'İzmir', 'Bornova'], ['Burak Çelik', 'Van', 'Edremit']];
        $statuses = ['teslim_edildi', 'kargoda', 'hazirlaniyor', 'beklemede', 'teslim_edildi', 'iptal'];
        $products = Product::inRandomOrder()->limit(14)->get();
        foreach ($names as $i => [$n, $city, $dist]) {
            $order = Order::create([
                'order_number' => 'VS-DEMO-ORNEK-'.str_pad($i + 1, 3, '0', STR_PAD_LEFT),
                'customer_name' => $n.' (örnek)',
                'customer_email' => 'ornek'.($i + 1).'@example.com',
                'customer_phone' => '05000000'.str_pad($i, 3, '0', STR_PAD_LEFT),
                'city' => $city, 'district' => $dist,
                'address' => 'Örnek Mah. Demo Sok. No:'.($i + 1),
                'note' => 'Örnek veri: gerçek sipariş değildir.',
                'subtotal' => 0, 'shipping' => 0, 'total' => 0,
                'status' => $statuses[$i], 'is_demo' => true,
            ]);
            $sub = 0;
            foreach ($products->slice($i * 2, 2) as $p) {
                $q = ($i % 2) + 1;
                $order->items()->create([
                    'product_id' => $p->id, 'product_name' => $p->name, 'product_code' => $p->code,
                    'color' => $p->colors[0]['name'] ?? null, 'size' => $p->sizes[1] ?? $p->sizes[0] ?? null,
                    'quantity' => $q, 'unit_price' => $p->price, 'line_total' => $p->price * $q,
                ]);
                $sub += $p->price * $q;
            }
            $ship = $sub >= 750 ? 0 : 79.90;
            $order->update(['subtotal' => $sub, 'shipping' => $ship, 'total' => $sub + $ship, 'created_at' => now()->subDays(6 - $i)->subHours($i * 3)]);
        }
    }
}
