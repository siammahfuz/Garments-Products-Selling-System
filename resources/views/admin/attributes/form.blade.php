@extends('layouts.admin')
@section('title', $attribute ? 'Edit Attribute' : 'New Attribute')
@section('page-title', 'Attributes')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4"><div><div class="eyebrow mb-1">Catalog</div><h1 class="section-title mb-0">{{ $attribute ? 'Edit Attribute' : 'New Attribute' }}</h1></div><a href="{{ route('admin.attributes.index') }}" class="btn btn-outline-dark btn-sm-aa">← Back</a></div>
<div class="row"><div class="col-lg-7"><div class="admin-card p-4">
<form method="POST" action="{{ $attribute ? route('admin.attributes.update', $attribute) : route('admin.attributes.store') }}">@csrf @if($attribute) @method('PUT') @endif
    <div class="mb-3"><label class="form-label">Name *</label><input name="name" required value="{{ old('name', $attribute?->name) }}" class="form-control"></div>
    <div class="mb-3"><label class="form-label">Type *</label><select name="type" required class="form-select">
        @foreach(['size','color','material','fabric','pattern','fit','gender','custom'] as $t)<option value="{{ $t }}" {{ old('type', $attribute?->type) === $t ? 'selected' : '' }}>{{ ucfirst($t) }}</option>@endforeach
    </select></div>
    <div class="mb-3"><label class="form-label">Slug (auto if blank)</label><input name="slug" value="{{ old('slug', $attribute?->slug) }}" class="form-control"></div>
    <div class="form-check mb-2"><input class="form-check-input" type="checkbox" name="is_filterable" value="1" {{ old('is_filterable', $attribute?->is_filterable ?? true) ? 'checked' : '' }}><label class="form-check-label small">Show in catalog filters</label></div>
    <div class="form-check mb-4"><input class="form-check-input" type="checkbox" name="is_active" value="1" {{ old('is_active', $attribute?->is_active ?? true) ? 'checked' : '' }}><label class="form-check-label small">Active</label></div>
    <button class="btn btn-aa btn-sm-aa">{{ $attribute ? 'Update Attribute' : 'Create Attribute' }}</button>
</form></div></div></div>
@endsection
