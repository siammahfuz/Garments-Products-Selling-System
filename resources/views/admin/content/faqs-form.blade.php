@extends('layouts.admin')
@section('title', $item ? 'Edit FAQ' : 'New FAQ')
@section('page-title', 'FAQs')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4"><div><div class="eyebrow mb-1">Storefront</div><h1 class="section-title mb-0">{{ $item ? 'Edit FAQ' : 'New FAQ' }}</h1></div><a href="{{ route('admin.faqs.index') }}" class="btn btn-outline-dark btn-sm-aa">← Back</a></div>
<div class="row"><div class="col-lg-8"><div class="admin-card p-4">
<form method="POST" action="{{ $item ? route('admin.faqs.update', $item) : route('admin.faqs.store') }}">@csrf @if($item) @method('PUT') @endif
<div class="row g-3">
<div class="col-md-6"><label class="form-label">Category *</label><input name="category" required value="{{ old('category', $item?->category) }}" class="form-control" placeholder="Shipping"></div>
<div class="col-md-3"><label class="form-label">Sort Order</label><input type="number" name="sort_order" value="{{ old('sort_order', $item?->sort_order ?? 0) }}" class="form-control"></div>
<div class="col-md-3 d-flex align-items-end"><div class="form-check"><input class="form-check-input" type="checkbox" name="is_active" value="1" {{ old('is_active', $item?->is_active ?? true) ? 'checked' : '' }}><label class="form-check-label small">Active</label></div></div>
<div class="col-12"><label class="form-label">Question *</label><input name="question" required value="{{ old('question', $item?->question) }}" class="form-control"></div>
<div class="col-12"><label class="form-label">Answer *</label><textarea name="answer" rows="5" required class="form-control">{{ old('answer', $item?->answer) }}</textarea></div>
<div class="col-12"><button class="btn btn-aa btn-sm-aa">{{ $item ? 'Update FAQ' : 'Add FAQ' }}</button></div>
</div></form></div></div></div>
@endsection
