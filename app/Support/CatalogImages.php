<?php

namespace App\Support;

use App\Models\Product;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class CatalogImages
{
    public function __construct(private ProductArt $art = new ProductArt) {}

    /** Ürün için tüm renk/görünüm görsellerini (hazır WEBP mockup ya da SVG) bulur/üretir ve images dizisini döndürür. */
    public function forProduct(string $code, string $type, string $motif, array $colors, string $backText, string $text = 'VAN'): array
    {
        $dir = public_path('images/products/'.Str::lower($code));
        File::ensureDirectoryExists($dir);
        $images = [];
        foreach ($colors as $c) {
            $slug = Str::slug($c['name']);
            foreach (['front', 'back', 'detail'] as $view) {
                // Fotoğraf tabanlı mockup (WEBP) varsa onu kullan; yoksa SVG çizimini üret.
                $file = "$slug-$view.webp";
                if (! File::exists("$dir/$file")) {
                    $file = "$slug-$view.svg";
                    File::put("$dir/$file", $this->art->render($type, $c['hex'], $view, ['motif' => $motif, 'back_text' => $backText, 'text' => $text]));
                }
                $images[$c['name']][$view] = 'images/products/'.Str::lower($code).'/'.$file;
            }
        }

        return $images;
    }

    public function single(string $path, string $type, string $hex, string $motif, string $view = 'front', string $text = 'VAN', string $backText = 'VAN 65'): string
    {
        File::ensureDirectoryExists(dirname(public_path($path)));
        File::put(public_path($path), $this->art->render($type, $hex, $view, ['motif' => $motif, 'text' => $text, 'back_text' => $backText]));

        return $path;
    }

    public function scene(string $path, string $variant): string
    {
        File::ensureDirectoryExists(dirname(public_path($path)));
        File::put(public_path($path), $this->art->scene($variant));

        return $path;
    }
}
