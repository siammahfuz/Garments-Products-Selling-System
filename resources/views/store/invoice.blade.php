<!doctype html>
<html lang="en"><head><meta charset="utf-8"><title>Invoice {{ $order->order_number }}</title>
<style>
    * { box-sizing: border-box; } body { font-family: Arial, sans-serif; color: #1b1a18; margin: 0; padding: 40px; font-size: 13px; }
    h1 { font-family: Georgia, serif; font-weight: 400; margin: 0; font-size: 28px; }
    .top { display: flex; justify-content: space-between; border-bottom: 2px solid #1b1a18; padding-bottom: 20px; margin-bottom: 24px; }
    .muted { color: #777; } .grid { display: flex; justify-content: space-between; gap: 30px; margin-bottom: 28px; }
    table { width: 100%; border-collapse: collapse; } th, td { border-bottom: 1px solid #e5e1d9; padding: 10px 6px; text-align: left; }
    th { background: #f6f3ed; font-size: 11px; text-transform: uppercase; letter-spacing: .06em; }
    .right { text-align: right; } .totals { width: 300px; margin-left: auto; margin-top: 20px; }
    .totals td { border: 0; padding: 6px; } .grand { font-weight: bold; font-size: 16px; border-top: 2px solid #1b1a18 !important; }
    .foot { margin-top: 40px; border-top: 1px solid #e5e1d9; padding-top: 14px; color: #777; }
    @media print { .no-print { display: none; } body { padding: 20px; } }
</style></head>
<body>
<div class="top">
    <div><h1>{{ aa_setting('store_name') }}</h1><div class="muted">{{ aa_setting('store_tagline') }}</div><div class="muted">{{ aa_setting('store_address') }} · {{ aa_setting('store_phone') }} · {{ aa_setting('store_email') }}</div></div>
    <div class="right"><strong>INVOICE</strong><div class="muted">{{ $order->order_number }}</div><div class="muted">{{ $order->placed_at?->format('d M Y, h:i A') }}</div></div>
</div>
<div class="grid">
    <div><strong>Bill To</strong><div>{{ $order->billing_name }}</div><div>{{ $order->billing_address }}</div><div>{{ $order->billing_city }}, {{ $order->billing_district }}</div><div>{{ $order->billing_phone }}</div></div>
    <div><strong>Ship To</strong><div>{{ $order->shipping_name }}</div><div>{{ $order->shipping_address }}</div><div>{{ $order->shipping_city }}, {{ $order->shipping_district }}</div><div>{{ $order->shipping_phone }}</div></div>
    <div><strong>Payment</strong><div>{{ strtoupper(str_replace('_', ' ', $order->payment_method)) }}</div><div>Status: {{ ucwords(str_replace('_', ' ', $order->payment_status)) }}</div><div>Tracking: {{ $order->tracking_number }}</div></div>
</div>
<table>
    <thead><tr><th>Item</th><th>SKU</th><th>Variant</th><th class="right">Qty</th><th class="right">Unit Price</th><th class="right">Line Total</th></tr></thead>
    <tbody>
        @foreach($order->items as $item)
        <tr><td>{{ $item->product_name }}</td><td>{{ $item->sku }}</td><td>{{ $item->size_label }} / {{ $item->color_label }}</td><td class="right">{{ $item->quantity }}</td><td class="right">{{ aa_currency($item->unit_price) }}</td><td class="right">{{ aa_currency($item->line_total) }}</td></tr>
        @endforeach
    </tbody>
</table>
<table class="totals">
    <tr><td>Subtotal</td><td class="right">{{ aa_currency($order->subtotal) }}</td></tr>
    @if($order->discount_amount > 0)<tr><td>Discount @if($order->coupon_code)({{ $order->coupon_code }})@endif</td><td class="right">-{{ aa_currency($order->discount_amount) }}</td></tr>@endif
    <tr><td>Shipping</td><td class="right">{{ aa_currency($order->shipping_charge) }}</td></tr>
    @if($order->tax_amount > 0)<tr><td>Tax</td><td class="right">{{ aa_currency($order->tax_amount) }}</td></tr>@endif
    <tr class="grand"><td>Total</td><td class="right">{{ aa_currency($order->total) }}</td></tr>
</table>
<div class="foot">Thank you for shopping with {{ aa_setting('store_name') }}. This is a computer-generated invoice.</div>
<div class="no-print" style="margin-top:20px;"><button onclick="window.print()" style="padding:10px 18px;background:#1b1a18;color:#fff;border:0;cursor:pointer;">Print / Save PDF</button></div>
</body></html>
