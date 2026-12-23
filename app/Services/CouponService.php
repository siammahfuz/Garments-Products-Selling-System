<?php

namespace App\Services;

use App\Models\Coupon;
use App\Models\CouponUsage;
use App\Models\Product;
use Carbon\Carbon;

class CouponService
{
    public function validate(?string $code, float $subtotal, array $items = [], ?int $userId = null, ?string $email = null): array
    {
        $code = strtoupper(trim((string) $code));
        if ($code === '') return ['valid' => false, 'message' => 'Please enter a coupon code.'];

        $coupon = Coupon::where('code', $code)->first();
        if (!$coupon || !$coupon->is_active) return ['valid' => false, 'message' => 'Invalid or inactive coupon code.'];
        if ($coupon->starts_at && Carbon::now()->lt($coupon->starts_at)) return ['valid' => false, 'message' => 'This coupon is not active yet.'];
        if ($coupon->expires_at && Carbon::now()->gt($coupon->expires_at)) return ['valid' => false, 'message' => 'This coupon has expired.'];
        if ($subtotal < (float) $coupon->min_order_amount) {
            return ['valid' => false, 'message' => 'Minimum order amount of ' . aa_currency($coupon->min_order_amount) . ' is required.'];
        }
        if ($coupon->usage_limit !== null && $coupon->usages()->count() >= $coupon->usage_limit) {
            return ['valid' => false, 'message' => 'This coupon has reached its usage limit.'];
        }
        if ($coupon->per_customer_limit !== null) {
            $q = $coupon->usages();
            if ($userId) $q->where('user_id', $userId);
            else $q->where('guest_email', $email ?: aa_guest_token());
            if ($q->count() >= $coupon->per_customer_limit) {
                return ['valid' => false, 'message' => 'You have already used this coupon the maximum number of times.'];
            }
        }

        // Category / product scoped discount base
        $base = $subtotal;
        if ($coupon->category_id || $coupon->product_id) {
            $base = 0;
            foreach ($items as $item) {
                $product = $item['product'] ?? ($item instanceof \App\Models\CartItem ? $item->product : null);
                if (!$product) continue;
                $lineTotal = (float) ($item['line_total'] ?? ($item->line_total ?? 0));
                if ($coupon->category_id && $product->category_id != $coupon->category_id && $product->subcategory_id != $coupon->category_id) continue;
                if ($coupon->product_id && $product->id != $coupon->product_id) continue;
                $base += $lineTotal;
            }
            if ($base <= 0) return ['valid' => false, 'message' => 'This coupon does not apply to items in your cart.'];
        }

        $discount = 0;
        if ($coupon->type === 'percentage') {
            $discount = $base * ((float) $coupon->value / 100);
            if ($coupon->max_discount !== null) $discount = min($discount, (float) $coupon->max_discount);
        } elseif ($coupon->type === 'fixed') {
            $discount = min((float) $coupon->value, $base);
        }
        $discount = round(min($discount, $subtotal), 2);

        return [
            'valid' => true,
            'message' => 'Coupon applied: ' . $coupon->code,
            'coupon' => $coupon,
            'discount' => $discount,
            'free_shipping' => (bool) $coupon->is_free_shipping || $coupon->type === 'free_shipping',
        ];
    }

    public function record(Coupon $coupon, float $discount, ?int $userId, ?int $orderId, ?string $email = null): void
    {
        CouponUsage::create([
            'coupon_id' => $coupon->id,
            'user_id' => $userId,
            'order_id' => $orderId,
            'guest_email' => $userId ? null : $email,
            'discount_amount' => $discount,
        ]);
    }
}
