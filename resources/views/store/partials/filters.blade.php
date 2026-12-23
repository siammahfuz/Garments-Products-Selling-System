@php
    $checked = fn($key, $val) => in_array($val, array_filter(explode(',', (string) request($key))));
@endphp
<form method="GET" action="{{ request()->url() }}" id="catalogFilterForm">
    @if(request('q'))<input type="hidden" name="q" value="{{ request('q') }}">@endif
    @if(request('sort'))<input type="hidden" name="sort" value="{{ request('sort') }}">@endif
    @if(request('preset'))<input type="hidden" name="preset" value="{{ request('preset') }}">@endif

    <div class="mb-4 pb-3 border-bottom border-line">
        <div class="filter-title">Gender</div>
        @foreach(['men' => "Men's", 'women' => "Women's", 'kids' => "Kids'"] as $val => $label)
            <label class="filter-check"><input type="checkbox" data-filter-check data-filter-key="gender" value="{{ $val }}" {{ $checked('gender', $val) ? 'checked' : '' }}> {{ $label }}</label>
        @endforeach
    </div>

    <div class="mb-4 pb-3 border-bottom border-line">
        <div class="filter-title">Category</div>
        @foreach($filterCategories as $cat)
            <label class="filter-check"><input type="checkbox" data-filter-check data-filter-key="category" value="{{ $cat->slug }}" {{ $checked('category', $cat->slug) ? 'checked' : '' }}> {{ $cat->name }}</label>
        @endforeach
    </div>

    <div class="mb-4 pb-3 border-bottom border-line">
        <div class="filter-title">Size</div>
        <div class="d-flex flex-wrap gap-2">
            @foreach($filterSizes as $s)
                <label class="size-chip {{ $checked('size', $s->value) ? 'selected' : '' }}" style="cursor:pointer;">
                    <input type="checkbox" class="d-none" data-filter-check data-filter-key="size" value="{{ $s->value }}" {{ $checked('size', $s->value) ? 'checked' : '' }}>{{ $s->display_label }}
                </label>
            @endforeach
        </div>
    </div>

    <div class="mb-4 pb-3 border-bottom border-line">
        <div class="filter-title">Color</div>
        <div class="d-flex flex-wrap gap-2 align-items-center">
            @foreach($filterColors as $c)
                <label title="{{ $c->display_label }}" class="color-choice {{ $checked('color', $c->value) ? 'selected' : '' }}" style="cursor:pointer;">
                    <input type="checkbox" class="d-none" data-filter-check data-filter-key="color" value="{{ $c->value }}" {{ $checked('color', $c->value) ? 'checked' : '' }}>
                    <span style="background:{{ $c->hex_code ?: '#ccc' }}"></span>
                </label>
            @endforeach
        </div>
        <div class="small text-muted-aa mt-1">{{ $filterColors->whereIn('value', array_filter(explode(',', (string) request('color'))))->pluck('display_label')->implode(', ') ?: 'Any color' }}</div>
    </div>

    <div class="mb-4 pb-3 border-bottom border-line">
        <div class="filter-title">Brand</div>
        @foreach($filterBrands as $b)
            <label class="filter-check"><input type="checkbox" data-filter-check data-filter-key="brand" value="{{ $b->slug }}" {{ $checked('brand', $b->slug) ? 'checked' : '' }}> {{ $b->name }}</label>
        @endforeach
    </div>

    <div class="mb-4 pb-3 border-bottom border-line">
        <div class="filter-title">Price Range</div>
        <div class="row g-2">
            <div class="col-6"><input type="number" min="0" name="min_price" value="{{ request('min_price') }}" class="form-control form-control-sm" placeholder="Min ৳"></div>
            <div class="col-6"><input type="number" min="0" name="max_price" value="{{ request('max_price') }}" class="form-control form-control-sm" placeholder="Max ৳"></div>
        </div>
    </div>

    <div class="mb-4">
        <div class="filter-title">Availability</div>
        <label class="filter-check"><input type="checkbox" name="availability" value="in_stock" {{ request('availability') === 'in_stock' ? 'checked' : '' }} onchange="this.form.submit()"> In Stock Only</label>
    </div>

    <button type="submit" class="btn btn-aa w-100 btn-sm-aa">Apply Filters</button>
    <a href="{{ request()->url() }}" class="btn btn-link btn-sm w-100 mt-2 small">Clear All</a>
</form>
