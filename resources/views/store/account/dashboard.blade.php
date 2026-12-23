@extends('layouts.store')
@section('title', 'My Dashboard | ' . aa_setting('store_name'))
@section('content')
<div class="container py-4">
    <div class="eyebrow mb-1">My Account</div>
    <h1 class="section-title mb-4">Hello, {{ $user->name }}</h1>
    <div class="row g-4">
        <div class="col-lg-3">@include('store.account.partials.nav')</div>
        <div class="col-lg-9">
            <div class="row g-3 mb-4">
                @foreach([
                    ['Total Orders', $stats['total_orders'], 'bi-box-seam'],
                    ['Delivered', $stats['delivered'], 'bi-check-circle'],
                    ['In Progress', $stats['pending'], 'bi-truck'],
                    ['Total Spent', aa_currency($stats['total_spent']), 'bi-wallet2'],
                ] as [$label, $value, $icon])
                <div class="col-6 col-md-3">
                    <div class="stat-card">
                        <div class="stat-icon mb-3"><i class="bi {{ $icon }}"></i></div>
                        <div class="stat-value">{{ $value }}</div>
                        <div class="small text-muted-aa">{{ $label }}</div>
                    </div>
                </div>
                @endforeach
            </div>
            <div class="admin-card p-4">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5 class="font-display mb-0" style="font-size:22px;">Recent Orders</h5>
                    <a href="{{ route('account.orders') }}" class="small text-accent">View All →</a>
                </div>
                @forelse($orders as $order)
                    <div class="d-flex flex-wrap justify-content-between align-items-center py-3 border-top border-line small gap-2">
                        <div><strong>{{ $order->order_number }}</strong><div class="text-muted-aa">{{ $order->placed_at?->format('d M Y') }} · {{ $order->items->count() }} item(s)</div></div>
                        <div>{!! aa_status_badge($order->status) !!}</div>
                        <div class="fw-semibold">{{ aa_currency($order->total) }}</div>
                        <a href="{{ route('account.orders.show', $order->order_number) }}" class="btn btn-outline-dark btn-sm">Details</a>
                    </div>
                @empty
                    <p class="text-muted-aa small mb-0">No orders yet. <a href="{{ route('products') }}" class="text-accent">Start shopping</a>.</p>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection
