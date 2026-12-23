@extends('layouts.admin')
@section('title', 'Product Reviews')
@section('page-title', 'Product Reviews')
@section('content')
<div class="eyebrow mb-1">Storefront</div><h1 class="section-title mb-4">Product Reviews</h1>
<div class="admin-card p-3 mb-4"><form method="GET" class="row g-2 align-items-end"><div class="col-md-4"><label class="form-label">Status</label><select name="status" class="form-select"><option value="">All</option>
@foreach(['pending','approved','rejected'] as $s)<option value="{{ $s }}" {{ request('status') === $s ? 'selected' : '' }}>{{ ucfirst($s) }}</option>@endforeach
</select></div><div class="col-md-2"><button class="btn btn-aa btn-sm-aa w-100">Filter</button></div></form></div>
<div class="admin-card p-3"><div class="table-responsive"><table class="table table-aa mb-0">
<thead><tr><th>Product</th><th>Customer</th><th>Rating</th><th>Comment</th><th>Status</th><th>Action</th></tr></thead><tbody>
@forelse($reviews as $r)
<tr><td>{{ $r->product?->name }}</td><td>{{ $r->user?->name }}<div class="small text-muted-aa">{{ $r->created_at->format('d M Y') }}</div></td>
<td class="star-rating">{{ str_repeat('★', $r->rating) }}</td>
<td><strong>{{ $r->title }}</strong><div class="small">{{ $r->comment }}</div>@if($r->is_verified_purchase)<span class="badge bg-light border text-dark">Verified</span>@endif</td>
<td>{!! aa_status_badge($r->status) !!}</td>
<td><form method="POST" action="{{ route('admin.reviews.update', $r) }}">@csrf @method('PATCH')
<select name="status" class="form-select form-select-sm"><option value="pending" {{ $r->status === 'pending' ? 'selected' : '' }}>Pending</option><option value="approved" {{ $r->status === 'approved' ? 'selected' : '' }}>Approved</option><option value="rejected" {{ $r->status === 'rejected' ? 'selected' : '' }}>Rejected</option></select>
<button class="btn btn-outline-dark btn-sm mt-1">Save</button></form></td></tr>
@empty<tr><td colspan="6" class="text-center py-4 text-muted-aa">No reviews yet.</td></tr>@endforelse
</tbody></table></div><div class="mt-3">{{ $reviews->links() }}</div></div>
@endsection
