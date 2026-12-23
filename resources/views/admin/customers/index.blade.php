@extends('layouts.admin')
@section('title', 'Customers')
@section('page-title', 'Customers')
@section('content')
<div class="eyebrow mb-1">Sales</div><h1 class="section-title mb-4">Customers</h1>
<div class="admin-card p-3 mb-4"><form method="GET" class="row g-2 align-items-end"><div class="col-md-9"><label class="form-label">Search</label><input name="q" value="{{ request('q') }}" class="form-control" placeholder="Name, email or phone"></div><div class="col-md-3"><button class="btn btn-aa btn-sm-aa w-100">Search</button></div></form></div>
<div class="admin-card p-3"><div class="table-responsive"><table class="table table-aa mb-0">
<thead><tr><th>Name</th><th>Email</th><th>Phone</th><th class="text-end">Orders</th><th>Status</th><th>Joined</th><th></th></tr></thead><tbody>
@forelse($customers as $c)
<tr><td><a href="{{ route('admin.customers.show', $c) }}" class="fw-semibold text-dark">{{ $c->name }}</a></td><td>{{ $c->email }}</td><td>{{ $c->phone ?: '—' }}</td>
<td class="text-end">{{ $c->orders_count }}</td><td>{!! aa_status_badge($c->is_active ? 'active' : 'inactive') !!}</td><td>{{ $c->created_at->format('d M Y') }}</td>
<td class="text-end"><a href="{{ route('admin.customers.show', $c) }}" class="btn btn-outline-dark btn-sm">View</a>
<form method="POST" action="{{ route('admin.customers.status', $c) }}" class="d-inline">@csrf @method('PATCH')<button class="btn btn-outline-secondary btn-sm">{{ $c->is_active ? 'Deactivate' : 'Activate' }}</button></form></td></tr>
@empty<tr><td colspan="7" class="text-center py-4 text-muted-aa">No customers yet.</td></tr>@endforelse
</tbody></table></div><div class="mt-3">{{ $customers->links() }}</div></div>
@endsection
