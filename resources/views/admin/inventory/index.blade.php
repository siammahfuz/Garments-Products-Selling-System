@extends('layouts.admin')
@section('title', 'Inventory')
@section('page-title', 'Inventory')
@section('content')
<div class="eyebrow mb-1">Catalog</div><h1 class="section-title mb-4">Inventory & Stock Movements</h1>
<div class="admin-card p-3 mb-4">
    <form method="GET" class="row g-2 align-items-end">
        <div class="col-md-6"><label class="form-label">Search SKU or Product</label><input name="q" value="{{ request('q') }}" class="form-control" placeholder="SKU / product name"></div>
        <div class="col-md-3"><label class="form-label">Stock Filter</label><select name="stock" class="form-select">
            <option value="">All</option><option value="low" {{ request('stock') === 'low' ? 'selected' : '' }}>Low Stock</option><option value="out" {{ request('stock') === 'out' ? 'selected' : '' }}>Out of Stock</option>
        </select></div>
        <div class="col-md-3"><button class="btn btn-aa btn-sm-aa w-100">Filter</button></div>
    </form>
</div>
<div class="admin-card p-3 mb-4">
    <div class="table-responsive"><table class="table table-aa mb-0">
    <thead><tr><th>Product</th><th>SKU</th><th>Variant</th><th class="text-end">In Stock</th><th style="width:280px;">Adjust Stock</th></tr></thead>
    <tbody>
    @forelse($variants as $v)
        <tr>
            <td>{{ $v->product?->name }}</td><td><code>{{ $v->sku }}</code></td>
            <td>{{ $v->sizeValue?->value ?? 'OS' }} / {{ $v->colorValue?->value ?? 'STD' }}</td>
            <td class="text-end"><span class="badge {{ $v->stock_quantity === 0 ? 'bg-danger' : ($v->stock_quantity <= $v->low_stock_threshold ? 'bg-warning text-dark' : 'bg-success') }}">{{ $v->stock_quantity }}</span>
                <div class="small text-muted-aa">Alert ≤ {{ $v->low_stock_threshold }}</div>
            </td>
            <td><form method="POST" action="{{ route('admin.inventory.update', $v) }}" class="row g-1">@csrf @method('PATCH')
                <div class="col-4"><input type="number" name="stock_quantity" required min="0" value="{{ $v->stock_quantity }}" class="form-control form-control-sm"></div>
                <div class="col-4"><input type="number" name="low_stock_threshold" min="0" value="{{ $v->low_stock_threshold }}" class="form-control form-control-sm" title="Low stock threshold"></div>
                <div class="col-4"><input name="note" class="form-control form-control-sm" placeholder="Note"></div>
                <div class="col-12 text-end"><button class="btn btn-outline-dark btn-sm mt-1">Save Adjustment</button></div>
            </form></td>
        </tr>
    @empty<tr><td colspan="5" class="text-center py-4 text-muted-aa">No variants found.</td></tr>@endforelse
    </tbody></table></div>
    <div class="mt-3">{{ $variants->links() }}</div>
</div>
<div class="admin-card p-4">
    <h5 class="font-display mb-3" style="font-size:21px;">Recent Stock Movements</h5>
    <div class="table-responsive"><table class="table table-aa mb-0"><thead><tr><th>Date</th><th>SKU</th><th>Type</th><th class="text-end">Change</th><th class="text-end">Balance</th><th>Note</th><th>By</th></tr></thead><tbody>
    @forelse($movements as $m)
        <tr><td>{{ $m->created_at->format('d M Y h:i A') }}</td><td><code>{{ $m->variant?->sku }}</code></td>
        <td>{{ ucfirst($m->type) }}</td><td class="text-end {{ $m->quantity > 0 ? 'text-success' : 'text-danger' }}">{{ $m->quantity > 0 ? '+' : '' }}{{ $m->quantity }}</td>
        <td class="text-end">{{ $m->balance_after }}</td><td class="small">{{ $m->note }}</td><td class="small">{{ $m->user?->name ?? 'System' }}</td></tr>
    @empty<tr><td colspan="7" class="text-center text-muted-aa py-3">No movements recorded.</td></tr>@endforelse
    </tbody></table></div>
</div>
@endsection
