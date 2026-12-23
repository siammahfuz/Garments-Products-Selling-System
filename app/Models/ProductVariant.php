<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class ProductVariant extends Model
{
    use SoftDeletes;
    protected $fillable = [
        'product_id', 'size_value_id', 'color_value_id', 'sku', 'price_adjustment',
        'stock_quantity', 'low_stock_threshold', 'is_active',
    ];
    protected function casts(): array
    {
        return ['price_adjustment' => 'decimal:2', 'is_active' => 'boolean'];
    }
    public function product(): BelongsTo { return $this->belongsTo(Product::class); }
    public function sizeValue(): BelongsTo { return $this->belongsTo(AttributeValue::class, 'size_value_id'); }
    public function colorValue(): BelongsTo { return $this->belongsTo(AttributeValue::class, 'color_value_id'); }
    public function movements(): HasMany { return $this->hasMany(InventoryMovement::class); }
    public function getDisplayNameAttribute(): string
    {
        return trim(($this->sizeValue?->display_label ?? 'One Size') . ' / ' . ($this->colorValue?->display_label ?? 'Standard'));
    }
    public function getPriceAttribute(): float
    {
        return (float) ($this->product?->effective_price + $this->price_adjustment);
    }
    public function getIsLowStockAttribute(): bool
    {
        return $this->stock_quantity <= $this->low_stock_threshold;
    }
}
