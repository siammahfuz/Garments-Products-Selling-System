@extends('layouts.admin')
@section('title', 'Reports')
@section('page-title', 'Reports & Analytics')
@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
    <div><div class="eyebrow mb-1">Analytics</div><h1 class="section-title mb-0">Reports & Analytics</h1></div>
    <form method="GET" class="d-flex gap-2 align-items-end">
        <div><label class="form-label">From</label><input type="date" name="from" value="{{ $from }}" class="form-control form-control-sm"></div>
        <div><label class="form-label">To</label><input type="date" name="to" value="{{ $to }}" class="form-control form-control-sm"></div>
        <button class="btn btn-aa btn-sm-aa">Apply</button>
    </form>
</div>
<div class="row g-3 mb-4">
    @foreach([
        ['Orders', $summary['orders'], 'bi-cart'],
        ['Revenue', aa_currency($summary['revenue']), 'bi-currency-exchange'],
        ['Units Sold', $summary['units'], 'bi-box-seam'],
        ['Avg. Order Value', aa_currency($summary['avg_order']), 'bi-graph-up'],
    ] as [$label, $value, $icon])
    <div class="col-6 col-lg-3"><div class="stat-card"><div class="stat-icon mb-3"><i class="bi {{ $icon }}"></i></div><div class="stat-value">{{ $value }}</div><div class="small text-muted-aa">{{ $label }}</div></div></div>
    @endforeach
</div>
<div class="row g-4 mb-4">
    <div class="col-lg-6"><div class="admin-card p-4 h-100"><h5 class="font-display mb-3" style="font-size:21px;">Sales by Status</h5>
        <table class="table table-aa mb-0"><thead><tr><th>Status</th><th class="text-end">Orders</th><th class="text-end">Total</th></tr></thead><tbody>
        @forelse($byStatus as $r)<tr><td>{!! aa_status_badge($r->status) !!}</td><td class="text-end">{{ $r->count }}</td><td class="text-end">{{ aa_currency($r->total) }}</td></tr>
        @empty<tr><td colspan="3" class="text-center text-muted-aa">No data.</td></tr>@endforelse
        </tbody></table>
    </div></div>
    <div class="col-lg-6"><div class="admin-card p-4 h-100"><h5 class="font-display mb-3" style="font-size:21px;">Revenue by Category</h5>
        <table class="table table-aa mb-0"><thead><tr><th>Category</th><th class="text-end">Units</th><th class="text-end">Revenue</th></tr></thead><tbody>
        @forelse($byCategory as $r)<tr><td>{{ $r->name }}</td><td class="text-end">{{ $r->units }}</td><td class="text-end">{{ aa_currency($r->revenue) }}</td></tr>
        @empty<tr><td colspan="3" class="text-center text-muted-aa">No data.</td></tr>@endforelse
        </tbody></table>
    </div></div>
</div>
<div class="row g-4">
    <div class="col-lg-6"><div class="admin-card p-4 h-100"><h5 class="font-display mb-3" style="font-size:21px;">Top Products</h5>
        <table class="table table-aa mb-0"><thead><tr><th>Product</th><th class="text-end">Units</th><th class="text-end">Revenue</th></tr></thead><tbody>
        @forelse($topProducts as $r)<tr><td>{{ $r->product_name }}</td><td class="text-end">{{ $r->units }}</td><td class="text-end">{{ aa_currency($r->revenue) }}</td></tr>
        @empty<tr><td colspan="3" class="text-center text-muted-aa">No data.</td></tr>@endforelse
        </tbody></table>
    </div></div>
    <div class="col-lg-6"><div class="admin-card p-4 h-100"><h5 class="font-display mb-3" style="font-size:21px;">Top Customers</h5>
        <table class="table table-aa mb-0"><thead><tr><th>Customer</th><th class="text-end">Orders</th><th class="text-end">Spent</th></tr></thead><tbody>
        @forelse($customerTotals as $c)<tr><td>{{ $c->name }}</td><td class="text-end">{{ $c->orders_count }}</td><td class="text-end">{{ aa_currency($c->total_spent) }}</td></tr>
        @empty<tr><td colspan="3" class="text-center text-muted-aa">No data.</td></tr>@endforelse
        </tbody></table>
    </div></div>
</div>
<div class="admin-card p-4 mt-4"><h5 class="font-display mb-3" style="font-size:21px;">Lowest Stock Variants</h5>
    <table class="table table-aa mb-0"><thead><tr><th>Product</th><th>SKU</th><th>Variant</th><th class="text-end">Stock</th></tr></thead><tbody>
    @forelse($inventory as $v)<tr><td>{{ $v->product?->name }}</td><td><code>{{ $v->sku }}</code></td><td>{{ $v->sizeValue?->value ?? 'OS' }} / {{ $v->colorValue?->value ?? 'STD' }}</td><td class="text-end">{{ $v->stock_quantity }}</td></tr>
    @empty<tr><td colspan="4" class="text-center text-muted-aa">No variants.</td></tr>@endforelse
    </tbody></table>
</div>
@endsection
