<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Product extends Model
{
    protected $fillable = [
        'category_id', 'code', 'name', 'slug', 'short_description', 'description', 'features',
        'price', 'old_price', 'colors', 'sizes', 'size_info', 'images', 'main_image', 'design',
        'stock', 'views', 'sold_count', 'is_published', 'is_featured', 'is_new', 'is_bestseller', 'status',
    ];

    protected $casts = [
        'features' => 'array',
        'colors' => 'array',
        'sizes' => 'array',
        'images' => 'array',
        'price' => 'decimal:2',
        'old_price' => 'decimal:2',
        'is_published' => 'boolean',
        'is_featured' => 'boolean',
        'is_new' => 'boolean',
        'is_bestseller' => 'boolean',
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function collections(): BelongsToMany
    {
        return $this->belongsToMany(Collection::class);
    }

    public function scopePublished($q)
    {
        return $q->where('is_published', true);
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function discountPercent(): ?int
    {
        if ($this->old_price && $this->old_price > $this->price) {
            return (int) round(100 - ($this->price / $this->old_price * 100));
        }

        return null;
    }

    /** Renk adına göre görünüm setleri: [['color'=>..., 'hex'=>..., 'views'=>['front'=>url,...]]] */
    public function gallery(): array
    {
        $out = [];
        $colors = $this->colors ?: [['name' => 'Standart', 'hex' => '#7a1428']];
        foreach ($colors as $c) {
            $views = $this->images[$c['name']] ?? [];
            $views = array_filter($views);
            if (! $views && $this->main_image) {
                $views = ['front' => $this->main_image];
            }
            $out[] = [
                'color' => $c['name'],
                'hex' => $c['hex'] ?? '#999999',
                'views' => array_map(fn ($p) => media($p), $views),
            ];
        }

        return $out;
    }

    public function imageUrl(): string
    {
        return $this->main_image ? media($this->main_image) : asset('images/placeholder.svg');
    }

    public function secondImageUrl(): ?string
    {
        $first = $this->colors[0]['name'] ?? null;
        $back = $first ? ($this->images[$first]['back'] ?? null) : null;

        return $back ? media($back) : null;
    }
}
