@extends('layouts.admin')
@section('title', $coupon ? 'Edit Coupon' : 'New Coupon')
@section('page-title', 'Coupons')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4"><div><div class="eyebrow mb-1">Sales</div><h1 class="section-title mb-0">{{ $coupon ? 'Edit Coupon' : 'New Coupon' }}</h1></div><a href="{{ route('admin.coupons.index') }}" class="btn btn-outline-dark btn-sm-aa">← Back</a></div>
<div class="row"><div class="col-lg-8"><div class="admin-card p-4">
<form method="POST" action="{{ $coupon ? route('admin.coupons.update', $coupon) : route('admin.coupons.store') }}">@csrf @if($coupon) @method('PUT') @endif
<div class="row g-3">
    <div class="col-md-4"><label class="form-label">Code *</label><input name="code" required value="{{ old('code', $coupon?->code) }}" class="form-control text-uppercase" placeholder="WELCOME10"></div>
    <div class="col-md-4"><label class="form-label">Type *</label><select name="type" required class="form-select">
        @foreach(['percentage','fixed','free_shipping'] as $t)<option value="{{ $t }}" {{ old('type', $coupon?->type) === $t ? 'selected' : '' }}>{{ ucwords(str_replace('_',' ',$t)) }}</option>@endforeach
    </select></div>
    <div class="col-md-4"><label class="form-label">Value (৳ or %)</label><input type="number" step="0.01" min="0" name="value" value="{{ old('value', $coupon?->value) }}" class="form-control"></div>
    <div class="col-md-4"><label class="form-label">Min Order Amount (৳)</label><input type="number" step="0.01" min="0" name="min_order_amount" value="{{ old('min_order_amount', $coupon?->min_order_amount) }}" class="form-control"></div>
    <div class="col-md-4"><label class="form-label">Max Discount (৳)</label><input type="number" step="0.01" min="0" name="max_discount" value="{{ old('max_discount', $coupon?->max_discount) }}" class="form-control"></div>
    <div class="col-md-4"><label class="form-label">Usage Limit</label><input type="number" min="1" name="usage_limit" value="{{ old('usage_limit', $coupon?->usage_limit) }}" class="form-control"></div>
    <div class="col-md-4"><label class="form-label">Per Customer Limit</label><input type="number" min="1" name="per_customer_limit" value="{{ old('per_customer_limit', $coupon?->per_customer_limit) }}" class="form-control"></div>
    <div class="col-md-4"><label class="form-label">Applicable Category</label><select name="category_id" class="form-select"><option value="">All categories</option>
        @foreach($categories as $c)<option value="{{ $c->id }}" {{ old('category_id', $coupon?->category_id) == $c->id ? 'selected' : '' }}>{{ $c->name }}</option>@endforeach
    </select></div>
    <div class="col-md-4"><label class="form-label">Applicable Product</label><select name="product_id" class="form-select"><option value="">All products</option>
        @foreach($products as $p)<option value="{{ $p->id }}" {{ old('product_id', $coupon?->product_id) == $p->id ? 'selected' : '' }}>{{ $p->name }}</option>@endforeach
    </select></div>
    <div class="col-md-6"><label class="form-label">Starts At</label><input type="date" name="starts_at" value="{{ old('starts_at', $coupon?->starts_at?->format('Y-m-d')) }}" class="form-control"></div>
    <div class="col-md-6"><label class="form-label">Expires At</label><input type="date" name="expires_at" value="{{ old('expires_at', $coupon?->expires_at?->format('Y-m-d')) }}" class="form-control"></div>
    <div class="col-md-6"><div class="form-check"><input class="form-check-input" type="checkbox" name="is_free_shipping" value="1" {{ old('is_free_shipping', $coupon?->is_free_shipping) ? 'checked' : '' }}><label class="form-check-label small">Also grant free shipping</label></div></div>
    <div class="col-md-6"><div class="form-check"><input class="form-check-input" type="checkbox" name="is_active" value="1" {{ old('is_active', $coupon?->is_active ?? true) ? 'checked' : '' }}><label class="form-check-label small">Active</label></div></div>
    <div class="col-12"><button class="btn btn-aa btn-sm-aa">{{ $coupon ? 'Update Coupon' : 'Create Coupon' }}</button></div>
</div></form></div></div></div>
@endsection
