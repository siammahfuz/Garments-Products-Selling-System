<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Coupon extends Model
{
    use SoftDeletes;
    protected $fillable = [
        'code', 'type', 'value', 'min_order_amount', 'max_discount', 'usage_limit',
        'per_customer_limit', 'category_id', 'product_id', 'is_free_shipping',
        'starts_at', 'expires_at', 'is_active',
    ];
    protected function casts(): array
    {
        return ['value' => 'decimal:2', 'min_order_amount' => 'decimal:2', 'max_discount' => 'decimal:2',
            'is_free_shipping' => 'boolean', 'is_active' => 'boolean', 'starts_at' => 'datetime', 'expires_at' => 'datetime'];
    }
    public function category(): BelongsTo { return $this->belongsTo(Category::class); }
    public function product(): BelongsTo { return $this->belongsTo(Product::class); }
    public function usages(): HasMany { return $this->hasMany(CouponUsage::class); }
}
