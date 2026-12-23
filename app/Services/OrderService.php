<?php

namespace App\Services;

use App\Mail\StoreNotification;
use App\Models\CartItem;
use App\Models\InventoryMovement;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Payment;
use App\Models\ProductVariant;
use App\Models\Shipment;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

class OrderService
{
    public function __construct(
        private CartService $cart,
        private CouponService $coupons,
        private ShippingService $shipping,
    ) {}

    public function place(array $data): Order
    {
        return DB::transaction(function () use ($data) {
            $summary = $this->cart->summary($data['shipping_district'] ?? null);
            $items = $summary['items'];
            if ($items->isEmpty()) {
                throw new \RuntimeException('Your cart is empty.');
            }

            // Lock every variant row and verify stock atomically
            $variantIds = $items->pluck('product_variant_id')->all();
            $variants = ProductVariant::whereIn('id', $variantIds)->lockForUpdate()->get()->keyBy('id');
            foreach ($items as $item) {
                $v = $variants->get($item->product_variant_id);
                if (!$v || !$v->is_active || $v->stock_quantity < $item->quantity) {
                    throw new \RuntimeException('Insufficient stock for ' . $item->product->name . ' (' . ($v?->display_name ?? 'N/A') . '). Please update your cart.');
                }
            }

            $discount = $summary['discount'];
            $shipCalc = $this->shipping->calculate(
                max(0, $summary['subtotal'] - $discount),
                $data['shipping_district'] ?? null,
                $data['shipping_city'] ?? null,
                $summary['coupon_data']['free_shipping'] ?? false
            );
            $tax = $summary['tax'];
            $total = round(max(0, $summary['subtotal'] - $discount) + $shipCalc['charge'] + $tax, 2);

            $order = Order::create([
                'order_number' => 'AA-' . date('Ymd') . '-' . strtoupper(Str::random(6)),
                'user_id' => auth()->id(),
                'status' => 'pending',
                'payment_status' => 'pending',
                'shipping_status' => 'pending',
                'payment_method' => $data['payment_method'],
                'currency' => aa_setting('currency_code', 'BDT'),
                'subtotal' => $summary['subtotal'],
                'discount_amount' => $discount,
                'shipping_charge' => $shipCalc['charge'],
                'tax_amount' => $tax,
                'total' => $total,
                'coupon_code' => $summary['coupon_valid'] ? $summary['coupon_code'] : null,
                'shipping_name' => $data['shipping_name'],
                'shipping_email' => $data['shipping_email'],
                'shipping_phone' => $data['shipping_phone'],
                'shipping_address' => $data['shipping_address'],
                'shipping_city' => $data['shipping_city'],
                'shipping_district' => $data['shipping_district'],
                'shipping_postal_code' => $data['shipping_postal_code'] ?? null,
                'shipping_instructions' => $data['shipping_instructions'] ?? null,
                'billing_name' => $data['billing_name'] ?? $data['shipping_name'],
                'billing_email' => $data['billing_email'] ?? $data['shipping_email'],
                'billing_phone' => $data['billing_phone'] ?? $data['shipping_phone'],
                'billing_address' => $data['billing_address'] ?? $data['shipping_address'],
                'billing_city' => $data['billing_city'] ?? $data['shipping_city'],
                'billing_district' => $data['billing_district'] ?? $data['shipping_district'],
                'billing_postal_code' => $data['billing_postal_code'] ?? ($data['shipping_postal_code'] ?? null),
                'shipping_zone_id' => $shipCalc['zone']?->id,
                'tracking_number' => 'TRK' . strtoupper(Str::random(10)),
                'notes' => $data['notes'] ?? null,
                'placed_at' => now(),
            ]);

            foreach ($items as $item) {
                $variant = $variants->get($item->product_variant_id);
                $image = $item->product->images()->where('is_primary', true)->first() ?? $item->product->images()->first();
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $item->product_id,
                    'product_variant_id' => $item->product_variant_id,
                    'product_name' => $item->product->name,
                    'sku' => $variant->sku,
                    'size_label' => $variant->sizeValue?->display_label,
                    'color_label' => $variant->colorValue?->display_label,
                    'color_hex' => $variant->colorValue?->hex_code,
                    'image_path' => $image?->image_path,
                    'unit_price' => $item->unit_price,
                    'quantity' => $item->quantity,
                    'line_total' => $item->line_total,
                ]);

                // Deduct inventory & log movement
                $variant->decrement('stock_quantity', $item->quantity);
                InventoryMovement::create([
                    'product_variant_id' => $variant->id,
                    'type' => 'out',
                    'quantity' => -$item->quantity,
                    'balance_after' => $variant->stock_quantity,
                    'reference_type' => Order::class,
                    'reference_id' => $order->id,
                    'note' => 'Order ' . $order->order_number,
                    'user_id' => auth()->id(),
                ]);
                $item->product->increment('sold_count', $item->quantity);
            }

            $method = aa_payment_methods()[$data['payment_method']] ?? null;
            $isCod = $data['payment_method'] === 'cod';
            Payment::create([
                'order_id' => $order->id,
                'method' => $data['payment_method'],
                'status' => $isCod ? 'pending' : ($method && $method['manual'] ? 'awaiting_verification' : 'pending'),
                'amount' => $total,
                'transaction_reference' => $data['transaction_reference'] ?? null,
                'sender_number' => $data['sender_number'] ?? null,
                'instructions' => aa_setting('payment_instructions_' . $data['payment_method']),
            ]);

            Shipment::create([
                'order_id' => $order->id,
                'shipping_zone_id' => $shipCalc['zone']?->id,
                'carrier' => 'Aurelia Express',
                'tracking_number' => $order->tracking_number,
                'status' => 'pending',
            ]);

            if ($summary['coupon_valid'] && $summary['coupon_data']['coupon']) {
                $this->coupons->record($summary['coupon_data']['coupon'], $discount, auth()->id(), $order->id, auth()->id() ? null : aa_guest_token());
            }

            $this->cart->clear();

            // Notification (uses configured Laravel mailer; log mailer by default)
            try {
                Mail::to($order->shipping_email)->send(
                    new StoreNotification('Order Confirmation — ' . $order->order_number, 'emails.order-confirmation', compact('order'))
                );
            } catch (\Throwable $e) {
                \Log::warning('Order email failed: ' . $e->getMessage());
            }

            aa_log('order_placed', 'Order ' . $order->order_number . ' placed', Order::class, $order->id);
            return $order;
        });
    }

    public function updateStatus(Order $order, string $status): void
    {
        if (!in_array($status, Order::STATUSES, true)) throw new \InvalidArgumentException('Invalid order status.');
        DB::transaction(function () use ($order, $status) {
            $oldStatus = $order->status;
            $order->update(['status' => $status]);
            $shippingStatus = match ($status) {
                'shipped' => 'shipped', 'out_for_delivery' => 'out_for_delivery',
                'delivered' => 'delivered', 'returned' => 'returned', 'cancelled' => 'cancelled',
                default => $order->shipping_status,
            };
            $order->update(['shipping_status' => $shippingStatus]);
            $shipment = $order->shipment;
            if ($shipment) {
                $shipment->update([
                    'status' => $shippingStatus,
                    'shipped_at' => in_array($status, ['shipped', 'out_for_delivery', 'delivered']) ? ($shipment->shipped_at ?? now()) : $shipment->shipped_at,
                    'delivered_at' => $status === 'delivered' ? now() : $shipment->delivered_at,
                ]);
            }
            if ($status === 'cancelled' && !in_array($oldStatus, ['cancelled', 'delivered', 'returned', 'refunded'], true)) {
                foreach ($order->items as $item) {
                    if ($item->product_variant_id) {
                        $v = ProductVariant::find($item->product_variant_id);
                        if ($v) {
                            $v->increment('stock_quantity', $item->quantity);
                            InventoryMovement::create([
                                'product_variant_id' => $v->id, 'type' => 'in', 'quantity' => $item->quantity,
                                'balance_after' => $v->stock_quantity, 'reference_type' => Order::class,
                                'reference_id' => $order->id, 'note' => 'Restock on cancellation ' . $order->order_number,
                                'user_id' => auth()->id(),
                            ]);
                        }
                    }
                }
            }
        });
        aa_log('order_status_updated', 'Order ' . $order->order_number . ' → ' . $status, Order::class, $order->id);
    }
}
