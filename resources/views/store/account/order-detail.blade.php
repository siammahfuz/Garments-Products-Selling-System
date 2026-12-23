@extends('layouts.store')
@section('title', 'Order ' . $order->order_number . ' | ' . aa_setting('store_name'))
@section('content')
<div class="container py-4">
    <div class="eyebrow mb-1">My Account</div><h1 class="section-title mb-1">Order {{ $order->order_number }}</h1>
    <p class="small text-muted-aa mb-4">Placed on {{ $order->placed_at?->format('d M Y, h:i A') }} · Tracking: <strong>{{ $order->tracking_number }}</strong></p>
    <div class="row g-4">
        <div class="col-lg-3">@include('store.account.partials.nav')</div>
        <div class="col-lg-9">
            <div class="admin-card p-4 mb-3">
                <div class="row g-3 small">
                    <div class="col-md-4"><div class="text-muted-aa">Order Status</div>{!! aa_status_badge($order->status) !!}</div>
                    <div class="col-md-4"><div class="text-muted-aa">Payment</div><strong>{{ strtoupper(str_replace('_',' ',$order->payment_method)) }}</strong> {!! aa_status_badge($order->payment_status) !!}</div>
                    <div class="col-md-4"><div class="text-muted-aa">Shipping</div>{!! aa_status_badge($order->shipping_status) !!}</div>
                    <div class="col-md-6"><div class="text-muted-aa">Shipping Address</div>{{ $order->shipping_name }}<br>{{ $order->shipping_address }}, {{ $order->shipping_city }}, {{ $order->shipping_district }}<br>{{ $order->shipping_phone }}</div>
                    <div class="col-md-6"><div class="text-muted-aa">Billing Address</div>{{ $order->billing_name }}<br>{{ $order->billing_address }}, {{ $order->billing_city }}, {{ $order->billing_district }}</div>
                </div>
                @if($order->payment?->instructions)
                    <div class="mt-3 p-3 bg-ivory small"><strong>Payment Instructions</strong><br>{!! nl2br(e($order->payment->instructions)) !!}</div>
                @endif
            </div>

            <div class="admin-card p-4 mb-3">
                <h5 class="font-display mb-3" style="font-size:22px;">Items</h5>
                @foreach($order->items as $item)
                <div class="d-flex align-items-center gap-3 py-3 {{ !$loop->first ? 'border-top border-line' : '' }}">
                    <img src="{{ $item->image_path ? asset($item->image_path) : asset('images/placeholders/product-default.svg') }}" alt="" style="width:60px;height:76px;object-fit:cover;background:var(--aa-cream);">
                    <div class="flex-grow-1 small">
                        @if($item->product)<a href="{{ route('product.show', $item->product->slug) }}" class="fw-semibold text-dark">{{ $item->product_name }}</a>
                        @else<strong>{{ $item->product_name }}</strong>@endif
                        <div class="text-muted-aa">SKU: {{ $item->sku }} · {{ $item->size_label }} / {{ $item->color_label }} · Qty {{ $item->quantity }}</div>
                    </div>
                    <div class="small fw-semibold">{{ aa_currency($item->line_total) }}</div>
                </div>
                @endforeach
                <div class="border-top border-line pt-3 mt-2 ms-auto" style="max-width:300px;">
                    <div class="d-flex justify-content-between small mb-1"><span>Subtotal</span><span>{{ aa_currency($order->subtotal) }}</span></div>
                    @if($order->discount_amount > 0)<div class="d-flex justify-content-between small mb-1 text-success"><span>Discount</span><span>-{{ aa_currency($order->discount_amount) }}</span></div>@endif
                    <div class="d-flex justify-content-between small mb-1"><span>Shipping</span><span>{{ aa_currency($order->shipping_charge) }}</span></div>
                    @if($order->tax_amount > 0)<div class="d-flex justify-content-between small mb-1"><span>Tax</span><span>{{ aa_currency($order->tax_amount) }}</span></div>@endif
                    <div class="d-flex justify-content-between fw-bold border-top border-line pt-2 mt-2"><span>Total</span><span>{{ aa_currency($order->total) }}</span></div>
                </div>
                <div class="mt-3 no-print">
                    <a href="{{ route('account.orders.invoice', $order->order_number) }}" class="btn btn-aa-outline btn-sm-aa" target="_blank"><i class="bi bi-printer me-1"></i>Download / Print Invoice</a>
                </div>
            </div>

            @if($order->status === 'delivered' && $order->returnRequests->isEmpty())
            <div class="admin-card p-4 mb-3 no-print">
                <h5 class="font-display mb-3" style="font-size:22px;">Request a Return</h5>
                <form action="{{ route('account.orders.return', $order->order_number) }}" method="POST">
                    @csrf
                    <div class="row g-3">
                        <div class="col-md-5"><label class="form-label">Reason</label>
                            <select name="reason" required class="form-select"><option>Wrong size</option><option>Damaged item</option><option>Quality issue</option><option>Changed mind</option><option>Other</option></select>
                        </div>
                        <div class="col-md-7"><label class="form-label">Details</label><input name="description" class="form-control" placeholder="Optional details"></div>
                    </div>
                    <button class="btn btn-aa btn-sm-aa mt-3">Submit Return Request</button>
                </form>
            </div>
            @endif
            @if($order->returnRequests->count())
                <div class="admin-card p-4 mb-3"><h6 class="mb-2">Return Requests</h6>
                    @foreach($order->returnRequests as $r)
                        <div class="small border-top border-line pt-2">{{ $r->reason }} — {!! aa_status_badge($r->status) !!} <span class="text-muted-aa">{{ $r->created_at->format('d M Y') }}</span></div>
                    @endforeach
                </div>
            @endif

            @if($reviewableProducts->count() && in_array($order->status, ['confirmed','processing','packed','shipped','out_for_delivery','delivered']))
            <div class="admin-card p-4 no-print">
                <h5 class="font-display mb-3" style="font-size:22px;">Write a Review</h5>
                @foreach($reviewableProducts as $item)
                <form action="{{ route('account.reviews.store') }}" method="POST" class="border-top border-line pt-3 mb-3">
                    @csrf <input type="hidden" name="product_id" value="{{ $item->product_id }}">
                    <div class="fw-semibold small mb-2">{{ $item->product_name }}</div>
                    <div class="row g-2">
                        <div class="col-md-3"><select name="rating" class="form-select form-select-sm"><option value="5">5 ★</option><option value="4">4 ★</option><option value="3">3 ★</option><option value="2">2 ★</option><option value="1">1 ★</option></select></div>
                        <div class="col-md-9"><input name="title" class="form-control form-control-sm" placeholder="Review title (optional)"></div>
                        <div class="col-12"><textarea name="comment" required minlength="10" rows="2" class="form-control form-control-sm" placeholder="Share your experience…"></textarea></div>
                    </div>
                    <button class="btn btn-aa btn-sm-aa mt-2">Submit Review</button>
                </form>
                @endforeach
            </div>
            @endif
        </div>
    </div>
</div>
@endsection
