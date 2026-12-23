@extends('layouts.admin')
@section('title', $product ? 'Edit Product' : 'New Product')
@section('page-title', $product ? 'Edit Product' : 'New Product')
@section('content')
@php
    $selectedSizes = old('size_ids', $selectedSizes ?? ($product?->variants->pluck('size_value_id')->filter()->unique()->all() ?? []));
    $selectedColors = old('color_ids', $selectedColors ?? ($product?->variants->pluck('color_value_id')->filter()->unique()->all() ?? []));
    $variantMap = $product ? $product->variants->keyBy(fn ($v) => ($v->size_value_id ?? 0) . '_' . ($v->color_value_id ?? 0)) : collect();
@endphp
<div class="d-flex justify-content-between align-items-center mb-4">
    <div><div class="eyebrow mb-1">Catalog</div><h1 class="section-title mb-0">{{ $product ? 'Edit: ' . $product->name : 'Create Product' }}</h1></div>
    <a href="{{ route('admin.products.index') }}" class="btn btn-outline-dark btn-sm-aa">← Back to Products</a>
</div>
<form method="POST" action="{{ $product ? route('admin.products.update', $product) : route('admin.products.store') }}" enctype="multipart/form-data" id="productForm">
    @csrf @if($product) @method('PUT') @endif
    <input type="hidden" name="remove_image" id="removeImageInput" value="">

    <div class="row g-4">
        <div class="col-lg-8">
            <div class="admin-card p-4 mb-4">
                <h5 class="font-display mb-3" style="font-size:21px;">Basic Information</h5>
                <div class="row g-3">
                    <div class="col-md-8"><label class="form-label">Product Name *</label><input name="name" required value="{{ old('name', $product?->name) }}" class="form-control"></div>
                    <div class="col-md-4"><label class="form-label">SKU (auto if blank)</label><input name="sku" value="{{ old('sku', $product?->sku) }}" class="form-control"></div>
                    <div class="col-12"><label class="form-label">Short Description</label><textarea name="short_description" rows="2" class="form-control">{{ old('short_description', $product?->short_description) }}</textarea></div>
                    <div class="col-12"><label class="form-label">Full Description</label><textarea name="description" rows="5" class="form-control">{{ old('description', $product?->description) }}</textarea></div>
                </div>
            </div>

            <div class="admin-card p-4 mb-4">
                <h5 class="font-display mb-3" style="font-size:21px;">Categories & Classification</h5>
                <div class="row g-3">
                    <div class="col-md-6"><label class="form-label">Category *</label>
                        <select name="category_id" required class="form-select"><option value="">Select category</option>
                        @foreach($categories as $c)
                            <option value="{{ $c->id }}" {{ old('category_id', $product?->category_id) == $c->id ? 'selected' : '' }}>{{ $c->name }}</option>
                            @foreach($c->children as $child)
                                <option value="{{ $child->id }}" {{ old('category_id', $product?->category_id) == $child->id ? 'selected' : '' }}>&nbsp;&nbsp;↳ {{ $child->name }}</option>
                            @endforeach
                        @endforeach
                        </select>
                    </div>
                    <div class="col-md-6"><label class="form-label">Brand</label>
                        <select name="brand_id" class="form-select"><option value="">None</option>
                        @foreach($brands as $b)<option value="{{ $b->id }}" {{ old('brand_id', $product?->brand_id) == $b->id ? 'selected' : '' }}>{{ $b->name }}</option>@endforeach
                        </select>
                    </div>
                    <div class="col-md-4"><label class="form-label">Collection / Gender *</label>
                        <select name="gender" required class="form-select">
                        @foreach(['men','women','kids','all'] as $g)<option value="{{ $g }}" {{ old('gender', $product?->gender ?? 'all') === $g ? 'selected' : '' }}>{{ ucfirst($g) }}</option>@endforeach
                        </select>
                    </div>
                    <div class="col-md-4"><label class="form-label">Material</label><input name="material" value="{{ old('material', $product?->material) }}" class="form-control"></div>
                    <div class="col-md-4"><label class="form-label">Fabric Type</label><input name="fabric_type" value="{{ old('fabric_type', $product?->fabric_type) }}" class="form-control"></div>
                    <div class="col-md-4"><label class="form-label">Pattern</label><input name="pattern" value="{{ old('pattern', $product?->pattern) }}" class="form-control"></div>
                    <div class="col-md-4"><label class="form-label">Fit Type</label><input name="fit_type" value="{{ old('fit_type', $product?->fit_type) }}" class="form-control"></div>
                </div>
            </div>

            <div class="admin-card p-4 mb-4">
                <h5 class="font-display mb-3" style="font-size:21px;">Variations & Inventory Matrix</h5>
                <p class="small text-muted-aa">Select available sizes and colors. Every combination becomes an independent SKU with its own stock and optional price adjustment (+/- ৳).</p>
                <div class="row g-4 mb-4">
                    <div class="col-md-6"><div class="filter-title">Sizes</div>
                        <div class="d-flex flex-wrap gap-2">
                        @foreach($sizeValues as $v)
                            <label class="border border-line px-3 py-2 small" style="cursor:pointer;">
                                <input type="checkbox" class="form-check-input me-1 variant-toggle" name="size_ids[]" value="{{ $v->id }}" {{ in_array($v->id, $selectedSizes) ? 'checked' : '' }}> {{ $v->label ?: $v->value }}
                            </label>
                        @endforeach
                        </div>
                    </div>
                    <div class="col-md-6"><div class="filter-title">Colors</div>
                        <div class="d-flex flex-wrap gap-2">
                        @foreach($colorValues as $v)
                            <label class="border border-line px-3 py-2 small" style="cursor:pointer;">
                                <input type="checkbox" class="form-check-input me-1 variant-toggle" name="color_ids[]" value="{{ $v->id }}" {{ in_array($v->id, $selectedColors) ? 'checked' : '' }}>
                                @if($v->hex_code)<span class="color-dot d-inline-block align-middle me-1" style="background:{{ $v->hex_code }};"></span>@endif
                                {{ $v->label ?: $v->value }}
                            </label>
                        @endforeach
                        </div>
                    </div>
                </div>
                <div class="table-responsive"><table class="table table-aa" id="variantMatrix">
                    <thead><tr><th>Size</th><th>Color</th><th>SKU</th><th style="width:140px;">Stock Qty *</th><th style="width:150px;">Price Adjust (৳)</th></tr></thead>
                    <tbody></tbody>
                </table></div>
                @if($extraAttributes->count())
                <hr><div class="filter-title">Additional Attributes</div>
                <div class="row g-3">
                    @foreach($extraAttributes as $attr)
                    <div class="col-md-4"><label class="form-label">{{ $attr->name }}</label>
                        <select name="extra_attribute_values[{{ $attr->id }}]" class="form-select"><option value="">None</option>
                        @foreach($attr->values as $v)<option value="{{ $v->id }}" {{ old("extra_attribute_values.{$attr->id}", $product?->attributeValues->firstWhere('pivot.attribute_id', $attr->id)?->id) == $v->id ? 'selected' : '' }}>{{ $v->label ?: $v->value }}</option>@endforeach
                        </select>
                    </div>
                    @endforeach
                </div>
                @endif
            </div>

            <div class="admin-card p-4 mb-4">
                <h5 class="font-display mb-3" style="font-size:21px;">Product Images</h5>
                @if($product && $product->images->count())
                    <div class="d-flex flex-wrap gap-3 mb-3">
                    @foreach($product->images as $img)
                        <div class="text-center">
                            <img src="{{ asset($img->image_path) }}" alt="" style="width:90px;height:112px;object-fit:cover;background:var(--aa-cream);">
                            <div class="mt-1 small">@if($img->is_primary)<span class="badge bg-dark">Primary</span>@endif</div>
                            <button type="button" class="btn btn-link btn-sm text-danger p-0 remove-img-btn" data-id="{{ $img->id }}">Remove</button>
                        </div>
                    @endforeach
                    </div>
                @endif
                <label class="form-label">Upload Images (JPG, PNG, WEBP · max 3 MB each)</label>
                <input type="file" name="images[]" multiple accept="image/*" class="form-control">
            </div>
        </div>

        <div class="col-lg-4">
            <div class="admin-card p-4 mb-4">
                <h5 class="font-display mb-3" style="font-size:21px;">Pricing</h5>
                <div class="mb-3"><label class="form-label">Regular Price (৳) *</label><input type="number" step="0.01" min="0" name="regular_price" required value="{{ old('regular_price', $product?->regular_price) }}" class="form-control"></div>
                <div class="mb-3"><label class="form-label">Sale Price (৳)</label><input type="number" step="0.01" min="0" name="sale_price" value="{{ old('sale_price', $product?->sale_price) }}" class="form-control"></div>
                <div class="mb-3"><label class="form-label">Cost Price (৳)</label><input type="number" step="0.01" min="0" name="cost_price" value="{{ old('cost_price', $product?->cost_price) }}" class="form-control"></div>
            </div>
            <div class="admin-card p-4 mb-4">
                <h5 class="font-display mb-3" style="font-size:21px;">Publishing</h5>
                <div class="mb-3"><label class="form-label">Status *</label>
                    <select name="status" required class="form-select">
                    @foreach(['active','draft','archived'] as $s)<option value="{{ $s }}" {{ old('status', $product?->status ?? 'active') === $s ? 'selected' : '' }}>{{ ucfirst($s) }}</option>@endforeach
                    </select>
                </div>
                @foreach(['is_featured' => 'Featured', 'is_new_arrival' => 'New Arrival', 'is_best_seller' => 'Best Seller'] as $field => $label)
                <div class="form-check mb-2"><input class="form-check-input" type="checkbox" name="{{ $field }}" value="1" {{ old($field, $product?->$field) ? 'checked' : '' }}><label class="form-check-label small">{{ $label }}</label></div>
                @endforeach
            </div>
            <div class="admin-card p-4">
                <h5 class="font-display mb-3" style="font-size:21px;">SEO</h5>
                <div class="mb-3"><label class="form-label">Meta Title</label><input name="meta_title" value="{{ old('meta_title', $product?->meta_title) }}" class="form-control"></div>
                <div class="mb-3"><label class="form-label">Meta Description</label><textarea name="meta_description" rows="3" class="form-control">{{ old('meta_description', $product?->meta_description) }}</textarea></div>
                <button class="btn btn-aa w-100">{{ $product ? 'Update Product' : 'Create Product' }}</button>
            </div>
        </div>
    </div>
</form>
@endsection
@push('scripts')
<script>
const sizeOptions = @json($sizeValues->map(fn($v) => ['id' => $v->id, 'label' => $v->label ?: $v->value]));
const colorOptions = @json($colorValues->map(fn($v) => ['id' => $v->id, 'label' => $v->label ?: $v->value]));
const existingVariants = @json($variantMap->map(fn($v) => ['stock_quantity' => $v->stock_quantity, 'price_adjustment' => $v->price_adjustment]));
const oldStock = @json(old('variant_stock', []));
const oldAdj = @json(old('variant_price_adjustment', []));

function renderMatrix() {
    const sizes = [...document.querySelectorAll('input[name="size_ids[]"]:checked')].map(el => Number(el.value));
    const colors = [...document.querySelectorAll('input[name="color_ids[]"]:checked')].map(el => Number(el.value));
    const sRows = sizes.length ? sizes : [0];
    const cRows = colors.length ? colors : [0];
    const sizeLabel = id => sizeOptions.find(x => x.id === id)?.label || 'One Size';
    const colorLabel = id => colorOptions.find(x => x.id === id)?.label || 'Standard';
    let html = '';
    sRows.forEach(sid => cRows.forEach(cid => {
        const key = sid + '_' + cid;
        const ex = existingVariants[key] || { stock_quantity: 0, price_adjustment: 0 };
        const stock = oldStock[key] !== undefined ? oldStock[key] : ex.stock_quantity;
        const adj = oldAdj[key] !== undefined ? oldAdj[key] : ex.price_adjustment;
        html += `<tr>
            <td>${sizeLabel(sid)}<input type="hidden" name="_matrix_size[]" value="${sid}"></td>
            <td>${colorLabel(cid)}<input type="hidden" name="_matrix_color[]" value="${cid}"></td>
            <td><code class="small">${sid}-${cid}</code></td>
            <td><input type="number" min="0" name="variant_stock[${key}]" value="${stock}" class="form-control form-control-sm" required></td>
            <td><input type="number" step="0.01" name="variant_price_adjustment[${key}]" value="${adj}" class="form-control form-control-sm"></td>
        </tr>`;
    }));
    document.querySelector('#variantMatrix tbody').innerHTML = html;
}
document.querySelectorAll('.variant-toggle').forEach(el => el.addEventListener('change', renderMatrix));
document.querySelectorAll('.remove-img-btn').forEach(btn => btn.addEventListener('click', () => {
    document.getElementById('removeImageInput').value = btn.dataset.id;
    document.getElementById('productForm').submit();
}));
renderMatrix();
</script>
@endpush
