<?php

namespace App\Models;

use Database\Factories\ProductFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'category_id',
    'name',
    'slug',
    'sku',
    'barcode',
    'description',
    'price',
    'cost',
    'stock_qty',
    'min_stock',
    'weight_gram',
    'copper_grade',
    'image_url',
    'featured',
    'is_active',
])]
class Product extends Model
{
    /** @use HasFactory<ProductFactory> */
    use HasFactory;

    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
            'cost' => 'decimal:2',
            'stock_qty' => 'integer',
            'min_stock' => 'integer',
            'weight_gram' => 'integer',
            'featured' => 'boolean',
            'is_active' => 'boolean',
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    public function scopeFeatured(Builder $query): Builder
    {
        return $query->where('featured', true);
    }

    /**
     * One silver shekel = 180 barley grains (še) by the temple weight.
     */
    public function priceInGrains(): int
    {
        return (int) round((float) $this->price * 180);
    }

    public function formattedShekelPrice(): string
    {
        $amount = (float) $this->price;
        $formatted = number_format($amount, 2, '.', '');
        $unit = abs($amount - 1.0) < 0.005 ? 'shekel' : 'shekels';

        return $formatted.' '.$unit;
    }
}
