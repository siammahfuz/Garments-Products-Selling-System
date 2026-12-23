@extends('layouts.admin')
@section('title', 'Attributes')
@section('page-title', 'Attributes')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4"><div><div class="eyebrow mb-1">Catalog</div><h1 class="section-title mb-0">Attributes & Values</h1></div><a href="{{ route('admin.attributes.create') }}" class="btn btn-aa btn-sm-aa"><i class="bi bi-plus-lg me-1"></i>New Attribute</a></div>
@foreach($attributes as $attr)
<div class="admin-card p-4 mb-3">
    <div class="d-flex flex-wrap justify-content-between align-items-start gap-2 mb-3">
        <div><h5 class="font-display mb-1" style="font-size:21px;">{{ $attr->name }} <span class="badge bg-light border text-dark ms-1">{{ ucfirst($attr->type) }}</span></h5>
            <div class="small text-muted-aa">{{ $attr->slug }} · {{ $attr->is_filterable ? 'Filterable' : 'Not filterable' }} · {!! aa_status_badge($attr->is_active ? 'active' : 'inactive') !!}</div></div>
        <div class="d-flex gap-2"><a href="{{ route('admin.attributes.edit', $attr) }}" class="btn btn-outline-dark btn-sm"><i class="bi bi-pencil"></i> Edit</a>
            <form method="POST" action="{{ route('admin.attributes.destroy', $attr) }}" onsubmit="return confirm('Delete or deactivate this attribute?')">@csrf @method('DELETE')<button class="btn btn-outline-danger btn-sm"><i class="bi bi-trash"></i></button></form>
        </div>
    </div>
    <div class="d-flex flex-wrap gap-2 mb-3">
        @forelse($attr->values as $v)
            <form method="POST" action="{{ route('admin.attribute-values.update', $v) }}" class="d-flex align-items-center gap-1 border border-line px-2 py-1">@csrf @method('PATCH')
                @if($v->hex_code)<span class="color-dot d-inline-block" style="background:{{ $v->hex_code }};"></span>@endif
                <input name="value" value="{{ $v->value }}" class="form-control form-control-sm border-0 p-0" style="width:90px;" required>
                <input name="label" value="{{ $v->label }}" class="form-control form-control-sm border-0 p-0" style="width:90px;" placeholder="Label">
                <input name="hex_code" value="{{ $v->hex_code }}" class="form-control form-control-sm border-0 p-0" style="width:72px;" placeholder="#hex">
                <button class="btn btn-sm btn-link text-success p-0" title="Save value"><i class="bi bi-check"></i></button>
            </form>
            <form method="POST" action="{{ route('admin.attribute-values.destroy', $v) }}" onsubmit="return confirm('Delete or deactivate value?')">@csrf @method('DELETE')
                <button class="btn btn-sm btn-outline-danger" title="Remove value"><i class="bi bi-x"></i></button>
            </form>
        @empty<span class="small text-muted-aa">No values yet.</span>@endforelse
    </div>
    <form method="POST" action="{{ route('admin.attributes.values.store', $attr) }}" class="row g-2 align-items-end">
        @csrf
        <div class="col-md-3"><label class="form-label">Value *</label><input name="value" required class="form-control form-control-sm" placeholder="e.g. M / Navy"></div>
        <div class="col-md-3"><label class="form-label">Label</label><input name="label" class="form-control form-control-sm" placeholder="Display label"></div>
        <div class="col-md-2"><label class="form-label">Hex (colors)</label><input name="hex_code" class="form-control form-control-sm" placeholder="#1b2a4a"></div>
        <div class="col-md-2"><label class="form-label">Sort</label><input type="number" name="sort_order" value="0" class="form-control form-control-sm"></div>
        <div class="col-md-2"><button class="btn btn-aa btn-sm-aa w-100">Add Value</button></div>
    </form>
</div>
@endforeach
<div class="mt-3">{{ $attributes->links() }}</div>
@endsection
