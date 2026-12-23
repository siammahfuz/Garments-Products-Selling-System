<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Order extends Model
{
    protected $fillable = [
        'order_number', 'user_id', 'status', 'payment_status', 'shipping_status', 'payment_method',
        'currency', 'subtotal', 'discount_amount', 'shipping_charge', 'tax_amount', 'total',
        'coupon_code', 'shipping_name', 'shipping_email', 'shipping_phone', 'shipping_address',
        'shipping_city', 'shipping_district', 'shipping_postal_code', 'shipping_instructions',
        'billing_name', 'billing_email', 'billing_phone', 'billing_address', 'billing_city',
        'billing_district', 'billing_postal_code', 'shipping_zone_id', 'tracking_number', 'notes', 'placed_at',
    ];
    protected function casts(): array
    {
        return [
            'subtotal' => 'decimal:2', 'discount_amount' => 'decimal:2', 'shipping_charge' => 'decimal:2',
            'tax_amount' => 'decimal:2', 'total' => 'decimal:2', 'placed_at' => 'datetime',
        ];
    }

    public const STATUSES = ['pending', 'confirmed', 'processing', 'packed', 'shipped', 'out_for_delivery', 'delivered', 'cancelled', 'returned', 'refunded'];

    public function user(): BelongsTo { return $this->belongsTo(User::class); }
    public function items(): HasMany { return $this->hasMany(OrderItem::class); }
    public function payment(): HasOne { return $this->hasOne(Payment::class)->latestOfMany(); }
    public function payments(): HasMany { return $this->hasMany(Payment::class); }
    public function shipment(): HasOne { return $this->hasOne(Shipment::class)->latestOfMany(); }
    public function shipments(): HasMany { return $this->hasMany(Shipment::class); }
    public function zone(): BelongsTo { return $this->belongsTo(ShippingZone::class, 'shipping_zone_id'); }
    public function reviews(): HasMany { return $this->hasMany(ProductReview::class); }
    public function returnRequests(): HasMany { return $this->hasMany(ReturnRequest::class); }
    public function refunds(): HasMany { return $this->hasMany(RefundRecord::class); }
    public function couponUsages(): HasMany { return $this->hasMany(CouponUsage::class); }
}
