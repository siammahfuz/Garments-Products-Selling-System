@extends('layouts.admin')
@section('title', $item ? 'Edit Page' : 'New Page')
@section('page-title', 'Pages')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4"><div><div class="eyebrow mb-1">Storefront</div><h1 class="section-title mb-0">{{ $item ? 'Edit Page' : 'New Page' }}</h1></div><a href="{{ route('admin.pages.index') }}" class="btn btn-outline-dark btn-sm-aa">← Back</a></div>
<div class="row"><div class="col-lg-9"><div class="admin-card p-4">
<form method="POST" action="{{ $item ? route('admin.pages.update', $item) : route('admin.pages.store') }}">@csrf @if($item) @method('PUT') @endif
<div class="row g-3">
<div class="col-md-6"><label class="form-label">Title *</label><input name="title" required value="{{ old('title', $item?->title) }}" class="form-control"></div>
<div class="col-md-6"><label class="form-label">Slug (auto if blank)</label><input name="slug" value="{{ old('slug', $item?->slug) }}" class="form-control"></div>
<div class="col-12"><label class="form-label">Content (HTML allowed)</label><textarea name="content" rows="10" class="form-control">{{ old('content', $item?->content) }}</textarea></div>
<div class="col-md-6"><label class="form-label">Meta Title</label><input name="meta_title" value="{{ old('meta_title', $item?->meta_title) }}" class="form-control"></div>
<div class="col-md-6"><label class="form-label">Meta Description</label><input name="meta_description" value="{{ old('meta_description', $item?->meta_description) }}" class="form-control"></div>
<div class="col-12"><div class="form-check"><input class="form-check-input" type="checkbox" name="is_active" value="1" {{ old('is_active', $item?->is_active ?? true) ? 'checked' : '' }}><label class="form-check-label small">Active</label></div></div>
<div class="col-12"><button class="btn btn-aa btn-sm-aa">{{ $item ? 'Update Page' : 'Create Page' }}</button></div>
</div></form></div></div></div>
@endsection
