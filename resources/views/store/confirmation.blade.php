@extends('layouts.store')
@section('title', 'Order Confirmation | ' . aa_setting('store_name'))

@section('content')
<div class="container py-5">
    <div class="mx-auto text-center" style="max-width:640px;">
        <div class="mb-3" style="font-size:56px;color:var(--aa-accent);"><i class="bi bi-check-circle"></i></div>
        <div class="eyebrow mb-2">Thank You</div>
        <h1 class="section-title mb-3">Your Order is Confirmed</h1>
        <p class="text-muted-aa">Order <strong>{{ $order->order_number }}</strong> has been placed successfully. We have sent a confirmation to {{ $order->shipping_email }}.</p>
        <div class="admin-card text-start my-4 p-4">
            <div class="row g-3 small">
                <div class="col-6"><div class="text-muted-aa">Order Number</div><strong>{{ $order->order_number }}</strong></div>
                <div class="col-6"><div class="text-muted-aa">Tracking Number</div><strong>{{ $order->tracking_number }}</strong></div>
                <div class="col-6"><div class="text-muted-aa">Payment Method</div><strong>{{ strtoupper(str_replace('_',' ',$order->payment_method)) }}</strong></div>
                <div class="col-6"><div class="text-muted-aa">Payment Status</div>{!! aa_status_badge($order->payment_status) !!}</div>
                <div class="col-6"><div class="text-muted-aa">Estimated Delivery</div><strong>{{ $order->zone?->estimated_days_min ?? 1 }}–{{ $order->zone?->estimated_days_max ?? 3 }} days</strong></div>
                <div class="col-6"><div class="text-muted-aa">Total</div><strong class="text-accent">{{ aa_currency($order->total) }}</strong></div>
            </div>
            <hr>
            @foreach($order->items as $item)
                <div class="d-flex justify-content-between small py-1">
                    <span>{{ $item->product_name }} <span class="text-muted-aa">({{ $item->size_label }} / {{ $item->color_label }}) × {{ $item->quantity }}</span></span>
                    <strong>{{ aa_currency($item->line_total) }}</strong>
                </div>
            @endforeach
            @if($order->payment?->instructions)
                <div class="mt-3 p-3 bg-ivory small"><strong>Payment Instructions:</strong><br>{!! nl2br(e($order->payment->instructions)) !!}</div>
            @endif
        </div>
        <a href="{{ auth()->check() ? route('account.orders.show', $order->order_number) : route('track.order') }}" class="btn btn-aa me-2">View Order Details</a>
        <a href="{{ route('products') }}" class="btn btn-aa-outline">Continue Shopping</a>
    </div>
</div>
@endsection
