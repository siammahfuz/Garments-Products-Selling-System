<!DOCTYPE html>
<html>
<head><meta charset="utf-8"><title>Order Confirmation</title></head>
<body style="font-family:Arial,sans-serif;color:#1b1a18;background:#faf8f5;padding:24px;">
<div style="max-width:600px;margin:auto;background:#fff;padding:32px;border:1px solid #e6e0d8;">
    <h1 style="font-family:Georgia,serif;margin:0 0 4px;">{{ $storeName }}</h1>
    <p style="letter-spacing:2px;font-size:11px;color:#9b5d42;text-transform:uppercase;margin-top:0;">Order Confirmation</p>
    <p>Hello {{ $order->shipping_name }},</p>
    <p>Thank you for shopping with us. Your order <strong>{{ $order->order_number }}</strong> has been received.</p>
    <table style="width:100%;border-collapse:collapse;margin:20px 0;font-size:13px;">
        <tr><td style="padding:6px 0;color:#8a857e;">Order Number</td><td style="text-align:right;"><strong>{{ $order->order_number }}</strong></td></tr>
        <tr><td style="padding:6px 0;color:#8a857e;">Payment Method</td><td style="text-align:right;">{{ strtoupper(str_replace('_',' ',$order->payment_method)) }}</td></tr>
        <tr><td style="padding:6px 0;color:#8a857e;">Subtotal</td><td style="text-align:right;">{{ aa_currency($order->subtotal) }}</td></tr>
        <tr><td style="padding:6px 0;color:#8a857e;">Shipping</td><td style="text-align:right;">{{ aa_currency($order->shipping_charge) }}</td></tr>
        @if($order->discount_amount > 0)
        <tr><td style="padding:6px 0;color:#8a857e;">Discount</td><td style="text-align:right;">-{{ aa_currency($order->discount_amount) }}</td></tr>
        @endif
        <tr style="border-top:1px solid #e6e0d8;"><td style="padding:10px 0;"><strong>Total</strong></td><td style="text-align:right;"><strong>{{ aa_currency($order->total) }}</strong></td></tr>
    </table>
    <p style="font-size:12px;color:#8a857e;">We will notify you as your order progresses. Tracking number: {{ $order->tracking_number }}</p>
    <p style="font-size:11px;color:#8a857e;margin-top:24px;">© {{ date('Y') }} {{ $storeName }}. Demo store — no real payment is processed.</p>
</div>
</body>
</html>
