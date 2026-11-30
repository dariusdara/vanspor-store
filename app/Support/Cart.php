<?php

namespace App\Support;

use App\Models\Product;
use App\Models\Setting;
use Illuminate\Support\Collection;

class Cart
{
    private const KEY = 'cart.items';

    public static function raw(): array
    {
        return session(self::KEY, []);
    }

    public static function add(Product $product, ?string $color, ?string $size, int $qty): void
    {
        $items = self::raw();
        $key = substr(md5($product->id.'|'.$color.'|'.$size), 0, 12);
        $current = $items[$key]['qty'] ?? 0;
        $items[$key] = [
            'product_id' => $product->id,
            'color' => $color,
            'size' => $size,
            'qty' => min(10, $current + $qty),
        ];
        session([self::KEY => $items]);
    }

    public static function update(string $key, int $qty): void
    {
        $items = self::raw();
        if (isset($items[$key])) {
            if ($qty <= 0) {
                unset($items[$key]);
            } else {
                $items[$key]['qty'] = min(10, $qty);
            }
            session([self::KEY => $items]);
        }
    }

    public static function remove(string $key): void
    {
        $items = self::raw();
        unset($items[$key]);
        session([self::KEY => $items]);
    }

    public static function clear(): void
    {
        session()->forget(self::KEY);
    }

    public static function count(): int
    {
        return array_sum(array_column(self::raw(), 'qty'));
    }

    /** Veritabanındaki güncel fiyatlarla sepet satırları. */
    public static function lines(): Collection
    {
        $raw = self::raw();
        if (! $raw) {
            return collect();
        }
        $products = Product::published()->whereIn('id', array_column($raw, 'product_id'))->get()->keyBy('id');

        return collect($raw)->map(function ($row, $key) use ($products) {
            $p = $products->get($row['product_id']);
            if (! $p) {
                return null;
            }
            $image = $p->images[$row['color']]['front'] ?? $p->main_image;

            return (object) [
                'key' => $key,
                'product' => $p,
                'color' => $row['color'],
                'size' => $row['size'],
                'qty' => $row['qty'],
                'unit' => (float) $p->price,
                'total' => (float) $p->price * $row['qty'],
                'image' => $image ? asset($image) : $p->imageUrl(),
            ];
        })->filter()->values();
    }

    public static function totals(?Collection $lines = null): array
    {
        $lines ??= self::lines();
        $sub = round($lines->sum('total'), 2);
        $limit = (float) Setting::get('free_shipping_limit', 750);
        $fee = (float) Setting::get('shipping_fee', 79.90);
        $ship = ($sub == 0 || $sub >= $limit) ? 0.0 : $fee;

        return ['subtotal' => $sub, 'shipping' => $ship, 'total' => round($sub + $ship, 2), 'free_limit' => $limit];
    }
}
