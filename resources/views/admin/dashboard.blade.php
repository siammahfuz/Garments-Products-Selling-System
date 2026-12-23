@extends('layouts.admin')
@section('title', 'Dashboard')
@section('page-title', 'Dashboard')
@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
    <div><div class="eyebrow mb-1">Overview</div><h1 class="section-title mb-0">Good day, {{ auth()->user()->name }}</h1></div>
    <a href="{{ route('admin.products.create') }}" class="btn btn-aa btn-sm-aa"><i class="bi bi-plus-lg me-1"></i>Add Product</a>
</div>
<div class="row g-3 mb-4">
    @foreach([
        ['Total Revenue', aa_currency($stats['revenue']), 'bi-currency-exchange'],
        ['Total Orders', $stats['orders'], 'bi-cart-check'],
        ['Pending Orders', $stats['pending_orders'], 'bi-hourglass-split'],
        ['Delivered', $stats['delivered_orders'], 'bi-check-circle'],
        ['Customers', $stats['customers'], 'bi-people'],
        ['Products', $stats['products'], 'bi-tag'],
        ['Low Stock', $stats['low_stock'], 'bi-exclamation-triangle'],
        ['Out of Stock', $stats['out_of_stock'], 'bi-x-circle'],
    ] as [$label, $value, $icon])
    <div class="col-6 col-md-3 col-xl-3">
        <div class="stat-card">
            <div class="stat-icon mb-3"><i class="bi {{ $icon }}"></i></div>
            <div class="stat-value">{{ $value }}</div>
            <div class="small text-muted-aa">{{ $label }}</div>
        </div>
    </div>
    @endforeach
</div>

<div class="row g-4 mb-4">
    <div class="col-lg-7">
        <div class="admin-card p-4 h-100">
            <h5 class="font-display mb-3" style="font-size:22px;">Monthly Revenue</h5>
            @if($monthly->count())
                <table class="table table-aa mb-0">
                    <thead><tr><th>Month</th><th class="text-end">Orders</th><th class="text-end">Revenue</th></tr></thead>
                    <tbody>
                        @foreach($monthly as $m)
                        <tr><td>{{ $m['label'] }}</td><td class="text-end">{{ $m['orders'] }}</td><td class="text-end fw-semibold">{{ aa_currency($m['total']) }}</td></tr>
                        @endforeach
                    </tbody>
                </table>
            @else
                <p class="small text-muted-aa mb-0">No sales data yet.</p>
            @endif
        </div>
    </div>
    <div class="col-lg-5">
        <div class="admin-card p-4 h-100">
            <h5 class="font-display mb-3" style="font-size:22px;">Orders by Status</h5>
            @forelse($statusCounts as $status => $count)
            <div class="d-flex justify-content-between align-items-center py-2 border-bottom border-line small">
                <span>{!! aa_status_badge($status) !!}</span><strong>{{ $count }}</strong>
            </div>
            @empty
                <p class="small text-muted-aa mb-0">No orders yet.</p>
            @endforelse
            <a href="{{ route('admin.orders.index') }}" class="small text-accent d-inline-block mt-3">Manage Orders →</a>
        </div>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-7">
        <div class="admin-card p-4 mb-4">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="font-display mb-0" style="font-size:22px;">Recent Orders</h5>
                <a href="{{ route('admin.orders.index') }}" class="small text-accent">View All →</a>
            </div>
            <div class="table-responsive"><table class="table table-aa mb-0">
                <thead><tr><th>Order</th><th>Customer</th><th>Status</th><th class="text-end">Total</th><th></th></tr></thead>
                <tbody>
                @forelse($recentOrders as $order)
                    <tr><td><a href="{{ route('admin.orders.show', $order->order_number) }}" class="fw-semibold text-dark">{{ $order->order_number }}</a><div class="small text-muted-aa">{{ $order->created_at->format('d M Y') }}</div></td>
                    <td>{{ $order->shipping_name }}</td><td>{!! aa_status_badge($order->status) !!}</td>
                    <td class="text-end fw-semibold">{{ aa_currency($order->total) }}</td>
                    <td class="text-end"><a href="{{ route('admin.orders.show', $order->order_number) }}" class="btn btn-outline-dark btn-sm">Open</a></td></tr>
                @empty
                    <tr><td colspan="5" class="text-center text-muted-aa py-4">No orders yet.</td></tr>
                @endforelse
                </tbody>
            </table></div>
        </div>
    </div>
    <div class="col-lg-5">
        <div class="admin-card p-4 mb-4">
            <h5 class="font-display mb-3" style="font-size:22px;">Low Stock Alerts</h5>
            @forelse($lowStockVariants as $v)
            <div class="d-flex justify-content-between align-items-center py-2 border-bottom border-line small">
                <div><strong>{{ $v->product?->name }}</strong><div class="text-muted-aa">{{ $v->sku }} · {{ $v->sizeValue?->value ?? 'OS' }} / {{ $v->colorValue?->value ?? 'STD' }}</div></div>
                <span class="badge {{ $v->stock_quantity === 0 ? 'bg-danger' : 'bg-warning text-dark' }}">{{ $v->stock_quantity }} left</span>
            </div>
            @empty
                <p class="small text-muted-aa mb-0">All variants are well stocked.</p>
            @endforelse
            <a href="{{ route('admin.inventory') }}" class="small text-accent d-inline-block mt-3">Manage Inventory →</a>
        </div>
        <div class="admin-card p-4">
            <h5 class="font-display mb-3" style="font-size:22px;">Best Sellers</h5>
            @forelse($bestSellers as $p)
            <div class="d-flex justify-content-between py-2 border-bottom border-line small">
                <span>{{ $p->name }}</span><strong>{{ $p->sold_count }} sold</strong>
            </div>
            @empty
                <p class="small text-muted-aa mb-0">No sales yet.</p>
            @endforelse
        </div>
    </div>
</div>
@endsection
