<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class Setting extends Model
{
    protected $fillable = ['key', 'value'];

    public const DEFAULTS = [
        'store_name' => 'VANSPOR STORE',
        'store_tagline' => 'TARAFTARIN TUTKUSU, ŞEHRİN RUHU.',
        'hero_slogan' => 'BU ŞEHRİN HİKÂYESİ, BİR TAKIMIN ÖTESİNDE.',
        'logo' => null,
        'announcement' => 'DEMO MAĞAZA · Gerçek satış yapılmaz · 750 TL üzeri siparişlerde kargo ücretsiz (örnek kampanya)',
        'contact_email' => 'iletisim@ornek-vansporstore.test',
        'contact_phone' => '+90 432 000 00 00',
        'contact_address' => 'İskele Cad. No:65, İpekyolu / Van (temsili adres)',
        'instagram' => 'https://instagram.com/',
        'x' => 'https://x.com/',
        'youtube' => 'https://youtube.com/',
        'tiktok' => 'https://tiktok.com/',
        'free_shipping_limit' => '750',
        'shipping_fee' => '79.90',
    ];

    public static function allCached(): array
    {
        return Cache::remember('settings.all', 3600, function () {
            try {
                $db = static::query()->pluck('value', 'key')->all();
            } catch (\Throwable $e) {
                $db = [];
            }

            return array_merge(self::DEFAULTS, $db);
        });
    }

    public static function get(string $key, $default = null)
    {
        return static::allCached()[$key] ?? $default;
    }

    public static function put(string $key, $value): void
    {
        static::updateOrCreate(['key' => $key], ['value' => $value]);
        Cache::forget('settings.all');
    }
}
