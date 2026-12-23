@extends('layouts.store')
@section('title', 'Track Order | ' . aa_setting('store_name'))

@section('content')
<div class="container py-5" style="max-width:760px;">
    <div class="text-center mb-4"><div class="eyebrow mb-2">Order Tracking</div><h1 class="section-title">Track Your Order</h1></div>
    <form method="POST" action="{{ route('track.order.submit') }}" class="admin-card p-4">
        @csrf
        <div class="row g-3">
            <div class="col-md-6"><label class="form-label">Order Number</label><input name="order_number" required value="{{ old('order_number') }}" class="form-control" placeholder="AA-20261223-XXXXXX"></div>
            <div class="col-md-6"><label class="form-label">Email Address</label><input type="email" name="email" required value="{{ old('email') }}" class="form-control"></div>
        </div>
        <button class="btn btn-aa mt-3">Track Order</button>
    </form>

    @isset($order)
    @if($order)
    <div class="admin-card p-4 mt-4">
        <div class="d-flex flex-wrap justify-content-between gap-2 mb-3">
            <div><strong>{{ $order->order_number }}</strong> <span class="small text-muted-aa">· {{ $order->placed_at?->format('d M Y') }}</span></div>
            <div>{!! aa_status_badge($order->status) !!} {!! aa_status_badge($order->payment_status) !!}</div>
        </div>
        @php $steps = ['pending','confirmed','processing','packed','shipped','out_for_delivery','delivered']; @endphp
        <div class="d-flex flex-wrap gap-2 mb-4">
            @foreach($steps as $i => $step)
                @php $active = array_search($order->status, $steps) !== false && $i <= array_search($order->status, $steps); @endphp
                <span class="status-pill {{ $active ? 'status-delivered' : 'status-pending' }}">{{ $i+1 }}. {{ ucwords(str_replace('_',' ',$step)) }}</span>
            @endforeach
        </div>
        <div class="row g-3 small">
            <div class="col-6"><div class="text-muted-aa">Tracking Number</div><strong>{{ $order->tracking_number }}</strong></div>
            <div class="col-6"><div class="text-muted-aa">Estimated Delivery</div><strong>{{ $order->zone?->estimated_days_min ?? 1 }}–{{ $order->zone?->estimated_days_max ?? 3 }} days</strong></div>
            <div class="col-12"><div class="text-muted-aa">Deliver To</div>{{ $order->shipping_name }}, {{ $order->shipping_address }}, {{ $order->shipping_city }}, {{ $order->shipping_district }}</div>
        </div>
    </div>
    @endif
    @endisset
</div>
@endsection
