@extends('layouts.admin')
@section('title', $user->name)
@section('page-title', 'Customer Details')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4"><div><div class="eyebrow mb-1">Sales</div><h1 class="section-title mb-0">{{ $user->name }}</h1>
<div class="small text-muted-aa">{{ $user->email }} · Joined {{ $user->created_at->format('d M Y') }} · {!! aa_status_badge($user->is_active ? 'active' : 'inactive') !!}</div></div><a href="{{ route('admin.customers.index') }}" class="btn btn-outline-dark btn-sm-aa">← Back</a></div>
<div class="row g-4">
<div class="col-lg-4"><div class="admin-card p-4 mb-4"><h5 class="font-display mb-3" style="font-size:21px;">Contact</h5>
<div class="small">Phone: {{ $user->phone ?: '—' }}<br>Orders: {{ $user->orders()->count() }}<br>Total Spent: {{ aa_currency($user->orders()->whereNotIn('status', ['cancelled','returned','refunded'])->sum('total')) }}</div>
<form method="POST" action="{{ route('admin.customers.status', $user) }}" class="mt-3">@csrf @method('PATCH')<button class="btn btn-outline-dark btn-sm-aa">{{ $user->is_active ? 'Deactivate Account' : 'Activate Account' }}</button></form>
</div>
<div class="admin-card p-4"><h5 class="font-display mb-3" style="font-size:21px;">Addresses</h5>
@forelse($user->addresses as $a)<div class="small border-top border-line pt-2"><strong>{{ $a->label }}</strong> · {{ $a->full_name }}<br>{{ $a->address_line_1 }}, {{ $a->city }}, {{ $a->district }}<br>{{ $a->phone }}</div>
@empty<div class="small text-muted-aa">No saved addresses.</div>@endforelse
</div></div>
<div class="col-lg-8"><div class="admin-card p-3"><h5 class="font-display px-2 mt-1 mb-3" style="font-size:21px;">Order History</h5>
<table class="table table-aa mb-0"><thead><tr><th>Order</th><th>Date</th><th>Items</th><th>Status</th><th class="text-end">Total</th></tr></thead><tbody>
@forelse($orders as $o)<tr><td><a href="{{ route('admin.orders.show', $o->order_number) }}" class="fw-semibold text-dark">{{ $o->order_number }}</a></td><td>{{ $o->created_at->format('d M Y') }}</td><td>{{ $o->items->sum('quantity') }}</td><td>{!! aa_status_badge($o->status) !!}</td><td class="text-end">{{ aa_currency($o->total) }}</td></tr>
@empty<tr><td colspan="5" class="text-center py-4 text-muted-aa">No orders yet.</td></tr>@endforelse
</tbody></table><div class="mt-3">{{ $orders->links() }}</div></div></div>
</div>
@endsection
