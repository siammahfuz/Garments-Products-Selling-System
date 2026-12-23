@extends('layouts.admin')
@section('title', 'Categories')
@section('page-title', 'Categories')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div><div class="eyebrow mb-1">Catalog</div><h1 class="section-title mb-0">Categories</h1></div>
    <a href="{{ route('admin.categories.create') }}" class="btn btn-aa btn-sm-aa"><i class="bi bi-plus-lg me-1"></i>New Category</a>
</div>
<div class="admin-card p-3">
    <div class="table-responsive"><table class="table table-aa mb-0">
        <thead><tr><th>Name</th><th>Parent</th><th>Gender</th><th class="text-end">Products</th><th>Status</th><th></th></tr></thead>
        <tbody>
        @forelse($categories as $c)
            <tr><td><strong>{{ $c->name }}</strong><div class="small text-muted-aa">{{ $c->slug }}</div></td>
                <td>{{ $c->parent?->name ?? '—' }}</td><td>{{ ucfirst($c->gender) }}</td><td class="text-end">{{ $c->products_count }}</td>
                <td>{!! aa_status_badge($c->is_active ? 'active' : 'inactive') !!}</td>
                <td class="text-end"><a href="{{ route('admin.categories.edit', $c) }}" class="btn btn-outline-dark btn-sm"><i class="bi bi-pencil"></i></a>
                    <form method="POST" action="{{ route('admin.categories.destroy', $c) }}" class="d-inline" onsubmit="return confirm('Delete this category?')">@csrf @method('DELETE')
                    <button class="btn btn-outline-danger btn-sm"><i class="bi bi-trash"></i></button></form></td></tr>
        @empty<tr><td colspan="6" class="text-center py-4 text-muted-aa">No categories yet.</td></tr>@endforelse
        </tbody>
    </table></div>
    <div class="mt-3">{{ $categories->links() }}</div>
</div>
@endsection
