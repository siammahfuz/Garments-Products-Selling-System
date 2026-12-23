@extends('layouts.admin')
@section('title', 'Products')
@section('page-title', 'Products')
@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
    <div><div class="eyebrow mb-1">Catalog</div><h1 class="section-title mb-0">Products</h1></div>
    <a href="{{ route('admin.products.create') }}" class="btn btn-aa btn-sm-aa"><i class="bi bi-plus-lg me-1"></i>New Product</a>
</div>
<div class="admin-card p-3 mb-4">
    <form method="GET" class="row g-2 align-items-end">
        <div class="col-md-4"><label class="form-label">Search</label><input name="q" value="{{ request('q') }}" class="form-control" placeholder="Product name or SKU"></div>
        <div class="col-md-3"><label class="form-label">Category</label><select name="category" class="form-select"><option value="">All</option>
            @foreach($categories as $c)<option value="{{ $c->id }}" {{ request('category') == $c->id ? 'selected' : '' }}>{{ $c->name }}</option>@endforeach
        </select></div>
        <div class="col-md-3"><label class="form-label">Status</label><select name="status" class="form-select"><option value="">All</option>
            @foreach(['active','draft','archived'] as $s)<option value="{{ $s }}" {{ request('status') === $s ? 'selected' : '' }}>{{ ucfirst($s) }}</option>@endforeach
        </select></div>
        <div class="col-md-2 d-flex gap-2"><button class="btn btn-aa btn-sm-aa flex-fill">Filter</button><a href="{{ route('admin.products.index') }}" class="btn btn-outline-dark btn-sm-aa">Reset</a></div>
    </form>
</div>
<div class="admin-card p-3">
    <div class="table-responsive"><table class="table table-aa mb-0">
        <thead><tr><th>Product</th><th>SKU</th><th>Category</th><th class="text-end">Price</th><th class="text-end">Stock</th><th>Status</th><th></th></tr></thead>
        <tbody>
        @forelse($products as $p)
            <tr>
                <td><div class="d-flex align-items-center gap-2">
                    <img src="{{ $p->image_url }}" alt="" style="width:42px;height:52px;object-fit:cover;background:var(--aa-cream);">
                    <div><a href="{{ route('admin.products.edit', $p) }}" class="fw-semibold text-dark">{{ $p->name }}</a>
                        @if($p->is_featured)<span class="badge bg-light border text-dark ms-1">Featured</span>@endif</div>
                </div></td>
                <td><code>{{ $p->sku }}</code></td>
                <td>{{ $p->category?->name }}</td>
                <td class="text-end">{{ aa_currency($p->effective_price) }}</td>
                <td class="text-end">{{ $p->total_stock }}</td>
                <td>{!! aa_status_badge($p->status) !!}</td>
                <td class="text-end text-nowrap">
                    <a href="{{ route('product.show', $p->slug) }}" target="_blank" class="btn btn-outline-secondary btn-sm" title="View"><i class="bi bi-eye"></i></a>
                    <a href="{{ route('admin.products.edit', $p) }}" class="btn btn-outline-dark btn-sm" title="Edit"><i class="bi bi-pencil"></i></a>
                    <form method="POST" action="{{ route('admin.products.destroy', $p) }}" class="d-inline" onsubmit="return confirm('Archive this product?')">@csrf @method('DELETE')
                        <button class="btn btn-outline-danger btn-sm" title="Archive"><i class="bi bi-trash"></i></button>
                    </form>
                </td>
            </tr>
        @empty
            <tr><td colspan="7" class="text-center py-5 text-muted-aa">No products found.</td></tr>
        @endforelse
        </tbody>
    </table></div>
    <div class="mt-3">{{ $products->links() }}</div>
</div>
@endsection
