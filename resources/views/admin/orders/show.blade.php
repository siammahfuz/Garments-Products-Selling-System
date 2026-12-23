@extends('layouts.admin')
@section('title', 'Order ' . $order->order_number)
@section('page-title', 'Order ' . $order->order_number)
@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
    <div><div class="eyebrow mb-1">Sales</div><h1 class="section-title mb-0">Order {{ $order->order_number }}</h1>
        <div class="small text-muted-aa">Placed {{ $order->placed_at?->format('d M Y, h:i A') }} · Tracking: <strong>{{ $order->tracking_number }}</strong></div></div>
    <div class="d-flex gap-2"><a href="{{ route('admin.orders.invoice', $order->order_number) }}" target="_blank" class="btn btn-outline-dark btn-sm-aa"><i class="bi bi-printer me-1"></i>Invoice</a>
        <a href="{{ route('admin.orders.index') }}" class="btn btn-outline-secondary btn-sm-aa">← Back</a></div>
</div>
<div class="row g-4">
    <div class="col-lg-8">
        <div class="admin-card p-4 mb-4">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-3">
                <h5 class="font-display mb-0" style="font-size:21px;">Order Status</h5>
                <form method="POST" action="{{ route('admin.orders.status', $order->order_number) }}" class="d-flex gap-2 align-items-center">@csrf @method('PATCH')
                    <select name="status" class="form-select form-select-sm" style="min-width:190px;">
                    @foreach(\App\Models\Order::STATUSES as $s)<option value="{{ $s }}" {{ $order->status === $s ? 'selected' : '' }}>{{ ucwords(str_replace('_',' ',$s)) }}</option>@endforeach
                    </select><button class="btn btn-aa btn-sm-aa">Update</button>
                </form>
            </div>
            <div class="d-flex flex-wrap gap-3 small">{!! aa_status_badge($order->status) !!} {!! aa_status_badge($order->payment_status) !!} {!! aa_status_badge($order->shipping_status) !!}</div>
        </div>
        <div class="admin-card p-4 mb-4">
            <h5 class="font-display mb-3" style="font-size:21px;">Items</h5>
            <div class="table-responsive"><table class="table table-aa"><thead><tr><th>Item</th><th>SKU</th><th>Variant</th><th class="text-end">Qty</th><th class="text-end">Price</th><th class="text-end">Total</th></tr></thead><tbody>
            @foreach($order->items as $it)
            <tr><td><div class="d-flex align-items-center gap-2"><img src="{{ $it->image_path ? asset($it->image_path) : asset('images/placeholders/product-default.svg') }}" alt="" style="width:36px;height:46px;object-fit:cover;background:var(--aa-cream);">{{ $it->product_name }}</div></td>
            <td><code>{{ $it->sku }}</code></td><td>{{ $it->size_label }} / {{ $it->color_label }}</td>
            <td class="text-end">{{ $it->quantity }}</td><td class="text-end">{{ aa_currency($it->unit_price) }}</td><td class="text-end fw-semibold">{{ aa_currency($it->line_total) }}</td></tr>
            @endforeach
            </tbody></table></div>
            <div class="ms-auto" style="max-width:300px;">
                <div class="d-flex justify-content-between small mb-1"><span>Subtotal</span><span>{{ aa_currency($order->subtotal) }}</span></div>
                @if($order->discount_amount > 0)<div class="d-flex justify-content-between small mb-1 text-success"><span>Discount ({{ $order->coupon_code }})</span><span>-{{ aa_currency($order->discount_amount) }}</span></div>@endif
                <div class="d-flex justify-content-between small mb-1"><span>Shipping</span><span>{{ aa_currency($order->shipping_charge) }}</span></div>
                @if($order->tax_amount > 0)<div class="d-flex justify-content-between small mb-1"><span>Tax</span><span>{{ aa_currency($order->tax_amount) }}</span></div>@endif
                <div class="d-flex justify-content-between fw-bold border-top border-line pt-2 mt-2"><span>Total</span><span>{{ aa_currency($order->total) }}</span></div>
            </div>
        </div>
        <div class="admin-card p-4">
            <h5 class="font-display mb-3" style="font-size:21px;">Payments & History</h5>
            @foreach($order->payments as $pay)
            <div class="d-flex flex-wrap justify-content-between align-items-center py-2 border-bottom border-line small">
                <div><strong>{{ strtoupper(str_replace('_',' ',$pay->method)) }}</strong> · Ref: {{ $pay->transaction_reference ?: '—' }} @if($pay->verified_at)· Verified {{ $pay->verified_at->format('d M Y') }}@endif</div>
                <div>{{ aa_currency($pay->amount) }} {!! aa_status_badge($pay->status) !!}</div>
            </div>
            @endforeach
            @if($order->payment?->instructions)<div class="p-3 bg-ivory small mt-3"><strong>Customer Instructions:</strong><br>{!! nl2br(e($order->payment->instructions)) !!}</div>@endif
            @if($order->shipments->count())
            <h6 class="mt-4">Shipments</h6>
            @foreach($order->shipments as $sh)<div class="small border-top border-line py-2">{{ $sh->carrier }} · {{ $sh->tracking_number }} · {!! aa_status_badge($sh->status) !!}</div>@endforeach
            @endif
        </div>
    </div>
    <div class="col-lg-4">
        <div class="admin-card p-4 mb-4">
            <h5 class="font-display mb-3" style="font-size:21px;">Customer</h5>
            <div class="small">
                @if($order->user)<a href="{{ route('admin.customers.show', $order->user) }}" class="fw-semibold text-dark">{{ $order->user->name }}</a>@else Guest @endif
                <div>{{ $order->shipping_email }}</div><div>{{ $order->shipping_phone }}</div>
            </div>
            <hr>
            <div class="small"><strong>Shipping Address</strong><br>{{ $order->shipping_name }}<br>{{ $order->shipping_address }}, {{ $order->shipping_city }}, {{ $order->shipping_district }}</div>
            <hr>
            <div class="small"><strong>Billing Address</strong><br>{{ $order->billing_name }}<br>{{ $order->billing_address }}, {{ $order->billing_city }}, {{ $order->billing_district }}</div>
            @if($order->note)<hr><div class="small"><strong>Order Note</strong><br>{{ $order->note }}</div>@endif
        </div>
        @if($order->returnRequests->count())
        <div class="admin-card p-4 mb-4"><h5 class="font-display mb-3" style="font-size:21px;">Return Requests</h5>
            @foreach($order->returnRequests as $r)<div class="small border-top border-line pt-2">{{ $r->reason }} — {!! aa_status_badge($r->status) !!}<div class="text-muted-aa">{{ $r->description }}</div></div>@endforeach
        </div>
        @endif
        @if($order->refunds->count())
        <div class="admin-card p-4"><h5 class="font-display mb-3" style="font-size:21px;">Refunds</h5>
            @foreach($order->refunds as $r)<div class="small border-top border-line pt-2">{{ aa_currency($r->amount) }} · {{ $r->method }} — {!! aa_status_badge($r->status) !!}</div>@endforeach
        </div>
        @endif
    </div>
</div>
@endsection
