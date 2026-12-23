@extends('layouts.admin')
@section('title', $brand ? 'Edit Brand' : 'New Brand')
@section('page-title', 'Brands')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4"><div><div class="eyebrow mb-1">Catalog</div><h1 class="section-title mb-0">{{ $brand ? 'Edit Brand' : 'New Brand' }}</h1></div><a href="{{ route('admin.brands.index') }}" class="btn btn-outline-dark btn-sm-aa">← Back</a></div>
<div class="row"><div class="col-lg-7"><div class="admin-card p-4">
<form method="POST" action="{{ $brand ? route('admin.brands.update', $brand) : route('admin.brands.store') }}">@csrf @if($brand) @method('PUT') @endif
    <div class="mb-3"><label class="form-label">Name *</label><input name="name" required value="{{ old('name', $brand?->name) }}" class="form-control"></div>
    <div class="mb-3"><label class="form-label">Slug (auto if blank)</label><input name="slug" value="{{ old('slug', $brand?->slug) }}" class="form-control"></div>
    <div class="mb-3"><label class="form-label">Description</label><textarea name="description" rows="3" class="form-control">{{ old('description', $brand?->description) }}</textarea></div>
    <div class="form-check mb-4"><input class="form-check-input" type="checkbox" name="is_active" value="1" {{ old('is_active', $brand?->is_active ?? true) ? 'checked' : '' }}><label class="form-check-label small">Active</label></div>
    <button class="btn btn-aa btn-sm-aa">{{ $brand ? 'Update Brand' : 'Create Brand' }}</button>
</form></div></div></div>
@endsection
