@extends('layouts.admin')
@section('title', $item ? 'Edit Testimonial' : 'New Testimonial')
@section('page-title', 'Testimonials')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4"><div><div class="eyebrow mb-1">Storefront</div><h1 class="section-title mb-0">{{ $item ? 'Edit Testimonial' : 'New Testimonial' }}</h1></div><a href="{{ route('admin.testimonials.index') }}" class="btn btn-outline-dark btn-sm-aa">← Back</a></div>
<div class="row"><div class="col-lg-7"><div class="admin-card p-4">
<form method="POST" action="{{ $item ? route('admin.testimonials.update', $item) : route('admin.testimonials.store') }}">@csrf @if($item) @method('PUT') @endif
<div class="row g-3">
<div class="col-md-6"><label class="form-label">Name *</label><input name="name" required value="{{ old('name', $item?->name) }}" class="form-control"></div>
<div class="col-md-6"><label class="form-label">Role</label><input name="role" value="{{ old('role', $item?->role) }}" class="form-control" placeholder="Verified Buyer"></div>
<div class="col-12"><label class="form-label">Content *</label><textarea name="content" rows="4" required maxlength="1000" class="form-control">{{ old('content', $item?->content) }}</textarea></div>
<div class="col-md-4"><label class="form-label">Rating *</label><select name="rating" required class="form-select">
@for($r=5;$r>=1;$r--)<option value="{{ $r }}" {{ old('rating', $item?->rating ?? 5) == $r ? 'selected' : '' }}>{{ $r }} Stars</option>@endfor
</select></div>
<div class="col-md-8 d-flex align-items-end"><div class="form-check"><input class="form-check-input" type="checkbox" name="is_active" value="1" {{ old('is_active', $item?->is_active ?? true) ? 'checked' : '' }}><label class="form-check-label small">Active</label></div></div>
<div class="col-12"><button class="btn btn-aa btn-sm-aa">{{ $item ? 'Update Testimonial' : 'Add Testimonial' }}</button></div>
</div></form></div></div></div>
@endsection
