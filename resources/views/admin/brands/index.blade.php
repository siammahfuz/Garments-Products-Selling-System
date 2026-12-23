@extends('layouts.admin')
@section('title', 'Brands')
@section('page-title', 'Brands')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4"><div><div class="eyebrow mb-1">Catalog</div><h1 class="section-title mb-0">Brands</h1></div><a href="{{ route('admin.brands.create') }}" class="btn btn-aa btn-sm-aa"><i class="bi bi-plus-lg me-1"></i>New Brand</a></div>
<div class="admin-card p-3"><div class="table-responsive"><table class="table table-aa mb-0">
<thead><tr><th>Name</th><th>Slug</th><th class="text-end">Products</th><th>Status</th><th></th></tr></thead><tbody>
@forelse($brands as $b)<tr><td><strong>{{ $b->name }}</strong></td><td>{{ $b->slug }}</td><td class="text-end">{{ $b->products_count }}</td>
<td>{!! aa_status_badge($b->is_active ? 'active' : 'inactive') !!}</td>
<td class="text-end"><a href="{{ route('admin.brands.edit', $b) }}" class="btn btn-outline-dark btn-sm"><i class="bi bi-pencil"></i></a>
<form method="POST" action="{{ route('admin.brands.destroy', $b) }}" class="d-inline" onsubmit="return confirm('Delete brand?')">@csrf @method('DELETE')<button class="btn btn-outline-danger btn-sm"><i class="bi bi-trash"></i></button></form></td></tr>
@empty<tr><td colspan="5" class="text-center py-4 text-muted-aa">No brands yet.</td></tr>@endforelse
</tbody></table></div><div class="mt-3">{{ $brands->links() }}</div></div>
@endsection
