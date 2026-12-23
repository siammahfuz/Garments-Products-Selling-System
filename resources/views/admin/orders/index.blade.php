@extends('layouts.admin')
@section('title', 'Orders')
@section('page-title', 'Orders')
@section('content')
<div class="eyebrow mb-1">Sales</div><h1 class="section-title mb-4">Orders</h1>
<div class="admin-card p-3 mb-4"><form method="GET" class="row g-2 align-items-end">
    <div class="col-md-5"><label class="form-label">Search</label><input name="q" value="{{ request('q') }}" class="form-control" placeholder="Order #, name, phone, email"></div>
    <div class="col-md-3"><label class="form-label">Status</label><select name="status" class="form-select"><option value="">All</option>
        @foreach(\App\Models\Order::STATUSES as $s)<option value="{{ $s }}" {{ request('status') === $s ? 'selected' : '' }}>{{ ucwords(str_replace('_',' ',$s)) }}</option>@endforeach
    </select></div>
    <div class="col-md-2"><label class="form-label">Payment</label><select name="payment_status" class="form-select"><option value="">All</option>
        @foreach(['pending','awaiting_verification','paid','failed','refunded'] as $s)<option value="{{ $s }}" {{ request('payment_status') === $s ? 'selected' : '' }}>{{ ucwords(str_replace('_',' ',$s)) }}</option>@endforeach
    </select></div>
    <div class="col-md-2"><button class="btn btn-aa btn-sm-aa w-100">Filter</button></div>
</form></div>
<div class="admin-card p-3">
    <div class="table-responsive"><table class="table table-aa mb-0">
    <thead><tr><th>Order</th><th>Date</th><th>Customer</th><th>Payment</th><th>Status</th><th class="text-end">Total</th><th></th></tr></thead>
    <tbody>
    @forelse($orders as $o)
        <tr><td><a href="{{ route('admin.orders.show', $o->order_number) }}" class="fw-semibold text-dark">{{ $o->order_number }}</a></td>
            <td>{{ $o->created_at->format('d M Y') }}</td><td>{{ $o->shipping_name }}<div class="small text-muted-aa">{{ $o->shipping_phone }}</div></td>
            <td>{{ strtoupper(str_replace('_',' ',$o->payment_method)) }}<div>{!! aa_status_badge($o->payment_status) !!}</div></td>
            <td>{!! aa_status_badge($o->status) !!}</td><td class="text-end fw-semibold">{{ aa_currency($o->total) }}</td>
            <td class="text-end"><a href="{{ route('admin.orders.show', $o->order_number) }}" class="btn btn-outline-dark btn-sm">Manage</a></td></tr>
    @empty<tr><td colspan="7" class="text-center py-4 text-muted-aa">No orders found.</td></tr>@endforelse
    </tbody></table></div>
    <div class="mt-3">{{ $orders->links() }}</div>
</div>
@endsection
