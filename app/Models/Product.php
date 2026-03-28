<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'category_id',
        'seller_id',
        'name',
        'slug',
        'sku',
        'price',
        'stock_quantity',
        'discount_type',
        'discount_value',
        'description',
        'is_active',
    ];

    protected $appends = [
        'final_price',
        'has_discount',
        'total_stock',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
            'discount_value' => 'decimal:2',
            'stock_quantity' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function seller(): BelongsTo
    {
        return $this->belongsTo(User::class, 'seller_id');
    }

    public function images(): HasMany
    {
        return $this->hasMany(ProductImage::class)->orderByDesc('is_primary')->orderBy('sort_order');
    }

    public function variants(): HasMany
    {
        return $this->hasMany(ProductVariant::class);
    }

    public function getFinalPriceAttribute(): string
    {
        $price = (float) $this->price;
        $discountType = $this->discount_type;
        $discountValue = (float) ($this->discount_value ?? 0);

        if ($discountType === 'percentage') {
            $discounted = $price - (($price * $discountValue) / 100);

            return number_format(max($discounted, 0), 2, '.', '');
        }

        if ($discountType === 'fixed') {
            $discounted = $price - $discountValue;

            return number_format(max($discounted, 0), 2, '.', '');
        }

        return number_format($price, 2, '.', '');
    }

    public function getHasDiscountAttribute(): bool
    {
        return in_array($this->discount_type, ['percentage', 'fixed'], true)
            && (float) ($this->discount_value ?? 0) > 0;
    }

    public function getTotalStockAttribute(): int
    {
        if ($this->relationLoaded('variants') && $this->variants->isNotEmpty()) {
            return (int) $this->variants->sum('stock');
        }

        return (int) $this->stock_quantity;
    }
}