<?php

namespace App\Services;

use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Product;
use App\Models\ProductVariant;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;

class CartService
{
    public function __construct(
        private CouponService $coupons,
        private ShippingService $shipping,
    ) {}

    public function current(): Cart
    {
        if (Auth::check()) {
            $cart = Cart::firstOrCreate(['user_id' => Auth::id()]);
            $sessionId = Session::get('cart_session');
            if ($sessionId && $sessionId !== 'u' . Auth::id()) {
                $guest = Cart::where('session_id', $sessionId)->whereNull('user_id')->first();
                if ($guest) {
                    foreach ($guest->items as $gi) {
                        $existing = $cart->items()->where('product_variant_id', $gi->product_variant_id)->first();
                        if ($existing) {
                            $existing->increment('quantity', $gi->quantity);
                        } else {
                            $cart->items()->create([
                                'product_id' => $gi->product_id,
                                'product_variant_id' => $gi->product_variant_id,
                                'quantity' => $gi->quantity,
                                'unit_price' => $gi->unit_price,
                            ]);
                        }
                    }
                    $guest->delete();
                }
                Session::put('cart_session', 'u' . Auth::id());
            }
            return $cart;
        }

        $sessionId = Session::get('cart_session');
        if (!$sessionId) {
            $sessionId = 'g_' . \Illuminate\Support\Str::random(32);
            Session::put('cart_session', $sessionId);
        }
        return Cart::firstOrCreate(['session_id' => $sessionId, 'user_id' => null]);
    }

    public function add(Product $product, ProductVariant $variant, int $quantity = 1): array
    {
        if ($variant->product_id !== $product->id || !$variant->is_active) {
            return ['ok' => false, 'message' => 'This product variation is unavailable.'];
        }
        $cart = $this->current();
        $existing = $cart->items()->where('product_variant_id', $variant->id)->first();
        $desired = ($existing?->quantity ?? 0) + max(1, $quantity);
        if ($desired > $variant->stock_quantity) {
            return ['ok' => false, 'message' => 'Only ' . $variant->stock_quantity . ' item(s) available in stock for this variation.'];
        }
        $unitPrice = round((float) $product->effective_price + (float) $variant->price_adjustment, 2);
        if ($existing) {
            $existing->update(['quantity' => $desired, 'unit_price' => $unitPrice]);
        } else {
            $cart->items()->create([
                'product_id' => $product->id,
                'product_variant_id' => $variant->id,
                'quantity' => $desired,
                'unit_price' => $unitPrice,
            ]);
        }
        return ['ok' => true, 'message' => 'Added to cart.'];
    }

    public function update(int $cartItemId, int $quantity): array
    {
        $item = CartItem::whereHas('cart', fn ($q) => $this->scopeCurrentCart($q))->find($cartItemId);
        if (!$item) return ['ok' => false, 'message' => 'Cart item not found.'];
        if ($quantity <= 0) return $this->remove($cartItemId);
        if ($quantity > $item->variant->stock_quantity) {
            return ['ok' => false, 'message' => 'Only ' . $item->variant->stock_quantity . ' available in stock.'];
        }
        $item->update(['quantity' => $quantity]);
        return ['ok' => true, 'message' => 'Cart updated.'];
    }

    public function remove(int $cartItemId): array
    {
        CartItem::whereHas('cart', fn ($q) => $this->scopeCurrentCart($q))->find($cartItemId)?->delete();
        return ['ok' => true, 'message' => 'Removed from cart.'];
    }

    public function clear(): void
    {
        $cart = $this->current();
        $cart->items()->delete();
        $cart->update(['coupon_code' => null]);
    }

    public function setCoupon(?string $code): array
    {
        $cart = $this->current();
        if (!$code) {
            $cart->update(['coupon_code' => null]);
            return ['ok' => true, 'message' => 'Coupon removed.'];
        }
        $summary = $this->summary(null, $code);
        if (!$summary['coupon_valid']) return ['ok' => false, 'message' => $summary['coupon_message']];
        $cart->update(['coupon_code' => strtoupper(trim($code))]);
        return ['ok' => true, 'message' => $summary['coupon_message']];
    }

    public function count(): int
    {
        return (int) $this->current()->items()->sum('quantity');
    }

    public function summary(?string $district = null, ?string $couponOverride = null): array
    {
        $cart = $this->current()->load('items.product.primaryImage', 'items.variant.sizeValue', 'items.variant.colorValue');
        $items = $cart->items;
        $subtotal = $items->sum(fn ($i) => $i->line_total);
        $couponCode = $couponOverride !== null ? $couponOverride : $cart->coupon_code;
        $couponResult = $this->coupons->validate($couponCode, (float) $subtotal, $items->all(), Auth::id(), Auth::user()?->email ?? aa_guest_token());
        $discount = $couponResult['valid'] ? $couponResult['discount'] : 0;
        $shipping = $this->shipping->calculate(max(0, (float) $subtotal - $discount), $district, null, $couponResult['free_shipping'] ?? false);
        $taxRate = (float) aa_setting('tax_rate', 0);
        $tax = ($taxRate > 0) ? round(((float) $subtotal - $discount) * ($taxRate / 100), 2) : 0;
        $total = round(max(0, (float) $subtotal - $discount) + $shipping['charge'] + $tax, 2);

        return [
            'cart' => $cart,
            'items' => $items,
            'count' => $items->sum('quantity'),
            'subtotal' => round((float) $subtotal, 2),
            'discount' => $discount,
            'shipping_charge' => $shipping['charge'],
            'shipping' => $shipping,
            'tax' => $tax,
            'total' => $total,
            'coupon_code' => $couponCode,
            'coupon_valid' => $couponResult['valid'],
            'coupon_message' => $couponResult['message'],
            'coupon_data' => $couponResult,
        ];
    }

    private function scopeCurrentCart($query): void
    {
        if (Auth::check()) $query->where('user_id', Auth::id());
        else $query->where('session_id', Session::get('cart_session'));
    }
}
