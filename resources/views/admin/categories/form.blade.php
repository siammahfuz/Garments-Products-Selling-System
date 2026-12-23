@extends('layouts.admin')
@section('title', $category ? 'Edit Category' : 'New Category')
@section('page-title', 'Categories')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4"><div><div class="eyebrow mb-1">Catalog</div><h1 class="section-title mb-0">{{ $category ? 'Edit Category' : 'New Category' }}</h1></div><a href="{{ route('admin.categories.index') }}" class="btn btn-outline-dark btn-sm-aa">← Back</a></div>
<div class="row"><div class="col-lg-7"><div class="admin-card p-4">
<form method="POST" action="{{ $category ? route('admin.categories.update', $category) : route('admin.categories.store') }}">@csrf @if($category) @method('PUT') @endif
    <div class="row g-3">
        <div class="col-md-6"><label class="form-label">Name *</label><input name="name" required value="{{ old('name', $category?->name) }}" class="form-control"></div>
        <div class="col-md-6"><label class="form-label">Slug (auto if blank)</label><input name="slug" value="{{ old('slug', $category?->slug) }}" class="form-control"></div>
        <div class="col-md-6"><label class="form-label">Parent Category</label><select name="parent_id" class="form-select"><option value="">None (Top Level)</option>
            @foreach($parents as $p)<option value="{{ $p->id }}" {{ old('parent_id', $category?->parent_id) == $p->id ? 'selected' : '' }}>{{ $p->name }}</option>@endforeach
        </select></div>
        <div class="col-md-6"><label class="form-label">Gender *</label><select name="gender" required class="form-select">
            @foreach(['men','women','kids','all'] as $g)<option value="{{ $g }}" {{ old('gender', $category?->gender ?? 'all') === $g ? 'selected' : '' }}>{{ ucfirst($g) }}</option>@endforeach
        </select></div>
        <div class="col-12"><label class="form-label">Description</label><textarea name="description" rows="3" class="form-control">{{ old('description', $category?->description) }}</textarea></div>
        <div class="col-md-4"><label class="form-label">Sort Order</label><input type="number" name="sort_order" value="{{ old('sort_order', $category?->sort_order ?? 0) }}" class="form-control"></div>
        <div class="col-md-8 d-flex align-items-end"><div class="form-check"><input class="form-check-input" type="checkbox" name="is_active" value="1" {{ old('is_active', $category?->is_active ?? true) ? 'checked' : '' }}><label class="form-check-label small">Active</label></div></div>
        <div class="col-12"><button class="btn btn-aa btn-sm-aa">{{ $category ? 'Update Category' : 'Create Category' }}</button></div>
    </div>
</form></div></div></div>
@endsection
