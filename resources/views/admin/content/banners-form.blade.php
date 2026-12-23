@extends('layouts.admin')
@section('title', $item ? 'Edit Banner' : 'New Banner')
@section('page-title', 'Banners')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4"><div><div class="eyebrow mb-1">Storefront</div><h1 class="section-title mb-0">{{ $item ? 'Edit Banner' : 'New Banner' }}</h1></div><a href="{{ route('admin.banners.index') }}" class="btn btn-outline-dark btn-sm-aa">← Back</a></div>
<div class="row"><div class="col-lg-8"><div class="admin-card p-4">
<form method="POST" action="{{ $item ? route('admin.banners.update', $item) : route('admin.banners.store') }}" enctype="multipart/form-data">@csrf @if($item) @method('PUT') @endif
<div class="row g-3">
<div class="col-md-6"><label class="form-label">Title *</label><input name="title" required value="{{ old('title', $item?->title) }}" class="form-control"></div>
<div class="col-md-6"><label class="form-label">Eyebrow</label><input name="eyebrow" value="{{ old('eyebrow', $item?->eyebrow) }}" class="form-control"></div>
<div class="col-12"><label class="form-label">Subtitle</label><textarea name="subtitle" rows="2" class="form-control">{{ old('subtitle', $item?->subtitle) }}</textarea></div>
<div class="col-md-4"><label class="form-label">Button Text</label><input name="button_text" value="{{ old('button_text', $item?->button_text) }}" class="form-control"></div>
<div class="col-md-4"><label class="form-label">Button Link</label><input name="button_link" value="{{ old('button_link', $item?->button_link) }}" class="form-control" placeholder="/shop"></div>
<div class="col-md-4"><label class="form-label">Position *</label><select name="position" required class="form-select">
@foreach(['hero','promo'] as $p)<option value="{{ $p }}" {{ old('position', $item?->position ?? 'hero') === $p ? 'selected' : '' }}>{{ ucfirst($p) }}</option>@endforeach
</select></div>
<div class="col-md-4"><label class="form-label">Sort Order</label><input type="number" name="sort_order" value="{{ old('sort_order', $item?->sort_order ?? 0) }}" class="form-control"></div>
<div class="col-md-8"><label class="form-label">Image Path (or upload)</label><input name="image_path" value="{{ old('image_path', $item?->image_path) }}" class="form-control"></div>
<div class="col-12"><label class="form-label">Upload Image (JPG/PNG/WEBP)</label><input type="file" name="image_file" accept="image/*" class="form-control"></div>
@if($item?->image_path)<div class="col-12"><img src="{{ asset($item->image_path) }}" alt="" style="max-width:240px;max-height:140px;object-fit:cover;background:var(--aa-cream);"></div>@endif
<div class="col-12"><div class="form-check"><input class="form-check-input" type="checkbox" name="is_active" value="1" {{ old('is_active', $item?->is_active ?? true) ? 'checked' : '' }}><label class="form-check-label small">Active</label></div></div>
<div class="col-12"><button class="btn btn-aa btn-sm-aa">{{ $item ? 'Update Banner' : 'Create Banner' }}</button></div>
</div></form></div></div></div>
@endsection
