<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Order extends Model
{
    public const STATUSES = [
        'beklemede' => 'Beklemede (Demo)',
        'hazirlaniyor' => 'Hazırlanıyor',
        'kargoda' => 'Kargoda',
        'teslim_edildi' => 'Teslim edildi',
        'iptal' => 'İptal edildi',
    ];

    protected $fillable = [
        'order_number', 'customer_name', 'customer_email', 'customer_phone', 'city', 'district',
        'address', 'note', 'subtotal', 'shipping', 'total', 'status', 'is_demo',
    ];

    protected $casts = ['subtotal' => 'decimal:2', 'shipping' => 'decimal:2', 'total' => 'decimal:2', 'is_demo' => 'boolean'];

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function statusLabel(): string
    {
        return self::STATUSES[$this->status] ?? $this->status;
    }

    public static function generateNumber(): string
    {
        do {
            $n = 'VS-DEMO-'.now()->format('ymd').'-'.strtoupper(substr(bin2hex(random_bytes(3)), 0, 5));
        } while (static::where('order_number', $n)->exists());

        return $n;
    }
}
