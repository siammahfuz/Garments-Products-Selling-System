@extends('layouts.store')
@section('title', $title . ' | ' . aa_setting('store_name'))
@section('meta_description', 'Shop ' . $title . ' at ' . aa_setting('store_name') . ' with size and color variations.')
@include('partials.breadcrumb')

@section('content')
<div class="container py-4">
    <div class="d-flex flex-wrap justify-content-between align-items-end mb-4 gap-2">
        <div>
            <div class="eyebrow mb-1">Aurelia Collection</div>
            <h1 class="section-title mb-0">{{ $title }}</h1>
            <div class="small text-muted-aa mt-1">{{ $products->total() }} product(s) found</div>
        </div>
        <div class="d-flex align-items-center gap-2">
            <label for="sortSelect" class="small text-muted-aa mb-0">Sort by</label>
            <select id="sortSelect" class="form-select form-select-sm" style="min-width:190px;" onchange="aaApplyFilter('sort', this.value)">
                @foreach(['newest' => 'Newest', 'price_asc' => 'Price: Low to High', 'price_desc' => 'Price: High to Low', 'popular' => 'Popularity', 'best_sellers' => 'Best Sellers'] as $val => $label)
                    <option value="{{ $val }}" {{ request('sort') === $val ? 'selected' : '' }}>{{ $label }}</option>
                @endforeach
            </select>
            <button class="d-lg-none btn btn-outline-dark btn-sm" type="button" data-bs-toggle="offcanvas" data-bs-target="#filterDrawer"><i class="bi bi-sliders"></i> Filters</button>
        </div>
    </div>

    <div class="row g-4">
        <aside class="col-lg-3 d-none d-lg-block">
            @include('store.partials.filters')
        </aside>
        <div class="col-lg-9">
            @if($products->count())
                <div class="row g-4 row-cols-2 row-cols-md-3">
                    @foreach($products as $product)
                        <div class="col"><x-product-card :product="$product" /></div>
                    @endforeach
                </div>
                <div class="mt-4">{{ $products->links() }}</div>
            @else
                <div class="text-center py-5 border border-line bg-ivory">
                    <i class="bi bi-search fs-1 text-muted-aa"></i>
                    <h4 class="mt-3">No products found</h4>
                    <p class="text-muted-aa small">Try adjusting your filters or search terms.</p>
                    <a href="{{ route('products') }}" class="btn btn-aa btn-sm-aa">Clear All Filters</a>
                </div>
            @endif
        </div>
    </div>
</div>

<div class="offcanvas offcanvas-start" tabindex="-1" id="filterDrawer">
    <div class="offcanvas-header"><h5 class="offcanvas-title font-display">Filters</h5><button type="button" class="btn-close" data-bs-dismiss="offcanvas"></button></div>
    <div class="offcanvas-body">@include('store.partials.filters')</div>
</div>
@endsection

@push('scripts')
<script>
function aaApplyFilter(key, value) {
    const url = new URL(window.location.href);
    if (value === '' || value === null) url.searchParams.delete(key); else url.searchParams.set(key, value);
    url.searchParams.delete('page');
    window.location.href = url.toString();
}
document.querySelectorAll('[data-filter-check]').forEach(el => {
    el.addEventListener('change', () => {
        const key = el.dataset.filterKey;
        const values = [...document.querySelectorAll('[data-filter-key="'+key+'"]:checked')].map(x => x.value);
        aaApplyFilter(key, values.join(','));
    });
});
</script>
@endpush
