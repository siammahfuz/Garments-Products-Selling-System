@extends('layouts.admin')
@section('title', 'Coupons')
@section('page-title', 'Coupons')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4"><div><div class="eyebrow mb-1">Sales</div><h1 class="section-title mb-0">Coupons</h1></div><a href="{{ route('admin.coupons.create') }}" class="btn btn-aa btn-sm-aa"><i class="bi bi-plus-lg me-1"></i>New Coupon</a></div>
<div class="admin-card p-3"><div class="table-responsive"><table class="table table-aa mb-0">
<thead><tr><th>Code</th><th>Type</th><th>Value</th><th>Min Order</th><th>Uses</th><th>Expires</th><th>Status</th><th></th></tr></thead><tbody>
@forelse($coupons as $c)
<tr><td><code class="fw-semibold">{{ $c->code }}</code></td><td>{{ ucwords(str_replace('_',' ',$c->type)) }}</td>
<td>{{ $c->type === 'free_shipping' ? 'Free Shipping' : ($c->type === 'percentage' ? $c->value . '%' : aa_currency($c->value)) }}</td>
<td>{{ aa_currency($c->min_order_amount) }}</td><td>{{ $c->usages_count }}{{ $c->usage_limit ? ' / ' . $c->usage_limit : '' }}</td>
<td>{{ $c->expires_at?->format('d M Y') ?: 'No expiry' }}</td><td>{!! aa_status_badge($c->is_active ? 'active' : 'inactive') !!}</td>
<td class="text-end"><a href="{{ route('admin.coupons.edit', $c) }}" class="btn btn-outline-dark btn-sm"><i class="bi bi-pencil"></i></a>
<form method="POST" action="{{ route('admin.coupons.destroy', $c) }}" class="d-inline" onsubmit="return confirm('Delete coupon?')">@csrf @method('DELETE')<button class="btn btn-outline-danger btn-sm"><i class="bi bi-trash"></i></button></form></td></tr>
@empty<tr><td colspan="8" class="text-center py-4 text-muted-aa">No coupons yet.</td></tr>@endforelse
</tbody></table></div><div class="mt-3">{{ $coupons->links() }}</div></div>
@endsection
