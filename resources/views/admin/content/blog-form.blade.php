@extends('layouts.admin')
@section('title', $item ? 'Edit Post' : 'New Post')
@section('page-title', 'Journal')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4"><div><div class="eyebrow mb-1">Storefront</div><h1 class="section-title mb-0">{{ $item ? 'Edit Post' : 'New Post' }}</h1></div><a href="{{ route('admin.blog-posts.index') }}" class="btn btn-outline-dark btn-sm-aa">← Back</a></div>
<div class="row"><div class="col-lg-9"><div class="admin-card p-4">
<form method="POST" action="{{ $item ? route('admin.blog-posts.update', $item) : route('admin.blog-posts.store') }}" enctype="multipart/form-data">@csrf @if($item) @method('PUT') @endif
<div class="row g-3">
<div class="col-md-6"><label class="form-label">Title *</label><input name="title" required value="{{ old('title', $item?->title) }}" class="form-control"></div>
<div class="col-md-3"><label class="form-label">Slug</label><input name="slug" value="{{ old('slug', $item?->slug) }}" class="form-control"></div>
<div class="col-md-3"><label class="form-label">Category</label><input name="category" value="{{ old('category', $item?->category) }}" class="form-control"></div>
<div class="col-12"><label class="form-label">Excerpt</label><textarea name="excerpt" rows="2" class="form-control">{{ old('excerpt', $item?->excerpt) }}</textarea></div>
<div class="col-12"><label class="form-label">Content (HTML allowed) *</label><textarea name="content" rows="10" required class="form-control">{{ old('content', $item?->content) }}</textarea></div>
<div class="col-md-6"><label class="form-label">Status *</label><select name="status" required class="form-select">
@foreach(['published','draft'] as $s)<option value="{{ $s }}" {{ old('status', $item?->status ?? 'published') === $s ? 'selected' : '' }}>{{ ucfirst($s) }}</option>@endforeach
</select></div>
<div class="col-md-6"><label class="form-label">Image Path</label><input name="image_path" value="{{ old('image_path', $item?->image_path) }}" class="form-control"></div>
<div class="col-12"><label class="form-label">Upload Image</label><input type="file" name="image_file" accept="image/*" class="form-control"></div>
@if($item?->image_path)<div class="col-12"><img src="{{ asset($item->image_path) }}" alt="" style="max-width:240px;max-height:140px;object-fit:cover;"></div>@endif
<div class="col-12"><button class="btn btn-aa btn-sm-aa">{{ $item ? 'Update Post' : 'Publish Post' }}</button></div>
</div></form></div></div></div>
@endsection
