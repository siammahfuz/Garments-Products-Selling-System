<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Attribute;
use App\Models\AttributeValue;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductAttribute;
use App\Models\ProductImage;
use App\Models\ProductVariant;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    private function formData(): array
    {
        return [
            'categories' => Category::active()->parents()->with('children')->orderBy('sort_order')->get(),
            'brands' => Brand::active()->orderBy('name')->get(),
            'sizeValues' => AttributeValue::whereHas('attribute', fn ($a) => $a->where('type', 'size'))->where('is_active', true)->orderBy('sort_order')->get(),
            'colorValues' => AttributeValue::whereHas('attribute', fn ($a) => $a->where('type', 'color'))->where('is_active', true)->orderBy('sort_order')->get(),
            'extraAttributes' => Attribute::whereNotIn('type', ['size', 'color'])->where('is_active', true)->with('values')->get(),
        ];
    }

    public function index(Request $request): View
    {
        $q = Product::with(['category', 'images'])->latest();
        if ($request->filled('q')) {
            $s = $request->q;
            $q->where(fn ($sub) => $sub->where('name', 'like', "%{$s}%")->orWhere('sku', 'like', "%{$s}%"));
        }
        if ($request->filled('status')) $q->where('status', $request->status);
        if ($request->filled('category')) $q->where('category_id', $request->category);
        $products = $q->paginate(15)->withQueryString();
        $categories = Category::parents()->get();
        return view('admin.products.index', compact('products', 'categories'));
    }

    public function create(): View
    {
        return view('admin.products.form', array_merge($this->formData(), ['product' => null]));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validateProduct($request);
        return DB::transaction(function () use ($request, $data) {
            $data['created_by'] = auth()->id();
            $data['status'] = $data['status'] ?? 'active';
            $product = Product::create($data);
            $this->handleImages($request, $product);
            $this->syncAttributesAndVariants($request, $product, true);
            aa_log('product_created', 'Created product ' . $product->name, Product::class, $product->id);
            return redirect()->route('admin.products.index')->with('success', 'Product created successfully.');
        });
    }

    public function edit(Product $product): View
    {
        $product->load(['images', 'variants', 'attributeValues']);
        $selectedSizes = $product->variants->pluck('size_value_id')->filter()->unique()->all();
        $selectedColors = $product->variants->pluck('color_value_id')->filter()->unique()->all();
        return view('admin.products.form', array_merge($this->formData(),
            compact('product', 'selectedSizes', 'selectedColors')));
    }

    public function update(Request $request, Product $product): RedirectResponse
    {
        $data = $this->validateProduct($request, $product->id);
        return DB::transaction(function () use ($request, $product, $data) {
            $product->update($data);
            $this->handleImages($request, $product);
            if ($request->has('size_ids') || $request->has('color_ids')) {
                $this->syncAttributesAndVariants($request, $product, false);
            }
            aa_log('product_updated', 'Updated product ' . $product->name, Product::class, $product->id);
            return redirect()->route('admin.products.index')->with('success', 'Product updated successfully.');
        });
    }

    public function destroy(Product $product): RedirectResponse
    {
        $product->delete();
        aa_log('product_deleted', 'Deleted product ' . $product->name, Product::class, $product->id);
        return back()->with('success', 'Product moved to archive.');
    }

    private function validateProduct(Request $request, ?int $productId = null): array
    {
        return $request->validate([
            'name' => 'required|string|max:191',
            'sku' => 'nullable|string|max:100|unique:products,sku,' . $productId,
            'short_description' => 'nullable|string|max:500',
            'description' => 'nullable|string',
            'category_id' => 'required|exists:categories,id',
            'subcategory_id' => 'nullable|exists:categories,id',
            'brand_id' => 'nullable|exists:brands,id',
            'regular_price' => 'required|numeric|min:0',
            'sale_price' => 'nullable|numeric|min:0|lt:regular_price',
            'cost_price' => 'nullable|numeric|min:0',
            'status' => 'required|in:active,draft,archived',
            'is_featured' => 'sometimes|boolean', 'is_new_arrival' => 'sometimes|boolean', 'is_best_seller' => 'sometimes|boolean',
            'gender' => 'required|in:men,women,kids,all',
            'material' => 'nullable|string|max:100', 'fabric_type' => 'nullable|string|max:100',
            'pattern' => 'nullable|string|max:100', 'fit_type' => 'nullable|string|max:100',
            'meta_title' => 'nullable|string|max:191', 'meta_description' => 'nullable|string|max:500',
            'size_ids' => 'nullable|array', 'size_ids.*' => 'integer|exists:attribute_values,id',
            'color_ids' => 'nullable|array', 'color_ids.*' => 'integer|exists:attribute_values,id',
            'extra_attribute_values' => 'nullable|array',
            'variant_stock' => 'nullable|array',
            'variant_price_adjustment' => 'nullable|array',
            'images.*' => 'nullable|image|mimes:jpg,jpeg,png,webp,gif|max:3072',
        ]);
    }

    private function handleImages(Request $request, Product $product): void
    {
        if ($request->hasFile('images')) {
            $dir = public_path('uploads/products');
            if (!is_dir($dir)) mkdir($dir, 0775, true);
            $isFirst = $product->images()->count() === 0;
            foreach ($request->file('images') as $file) {
                $name = 'prod-' . $product->id . '-' . Str::random(10) . '.' . $file->getClientOriginalExtension();
                $file->move($dir, $name);
                ProductImage::create([
                    'product_id' => $product->id, 'image_path' => '/uploads/products/' . $name,
                    'alt_text' => $product->name, 'is_primary' => $isFirst,
                    'sort_order' => $product->images()->count(),
                ]);
                $isFirst = false;
            }
        }
        if ($request->filled('remove_image')) {
            $img = $product->images()->find($request->remove_image);
            if ($img) {
                $path = public_path(ltrim($img->image_path, '/'));
                if (is_file($path) && !str_contains($img->image_path, '/images/')) @unlink($path);
                $img->delete();
                if (!$product->images()->where('is_primary', true)->exists()) {
                    $product->images()->first()?->update(['is_primary' => true]);
                }
            }
        }
    }

    private function syncAttributesAndVariants(Request $request, Product $product, bool $create): void
    {
        $sizeIds = array_filter((array) $request->input('size_ids', []));
        $colorIds = array_filter((array) $request->input('color_ids', []));
        $sizeAttr = Attribute::where('type', 'size')->first();
        $colorAttr = Attribute::where('type', 'color')->first();

        ProductAttribute::where('product_id', $product->id)->delete();
        foreach ($sizeIds as $id) ProductAttribute::create(['product_id' => $product->id, 'attribute_id' => $sizeAttr?->id, 'attribute_value_id' => $id]);
        foreach ($colorIds as $id) ProductAttribute::create(['product_id' => $product->id, 'attribute_id' => $colorAttr?->id, 'attribute_value_id' => $id]);
        foreach ((array) $request->input('extra_attribute_values', []) as $attrId => $valId) {
            if ($valId) ProductAttribute::create(['product_id' => $product->id, 'attribute_id' => $attrId, 'attribute_value_id' => $valId]);
        }

        $stockMap = (array) $request->input('variant_stock', []);
        $adjMap = (array) $request->input('variant_price_adjustment', []);
        $existing = $product->variants()->get()->keyBy(fn ($v) => $v->size_value_id . '_' . $v->color_value_id);
        $sizeRows = $sizeIds ?: [null];
        $colorRows = $colorIds ?: [null];

        foreach ($sizeRows as $sid) {
            foreach ($colorRows as $cid) {
                $key = ($sid ?? '0') . '_' . ($cid ?? '0');
                $sizeCode = $sid ? (AttributeValue::find($sid)?->value ?? 'OS') : 'OS';
                $colorRaw = $cid ? (AttributeValue::find($cid)?->value ?? 'STD') : 'STD';
                $colorCode = strtoupper(substr(preg_replace('/[^A-Z0-9]/i', '', $colorRaw), 0, 6)) ?: 'STD';
                $baseSku = $product->sku . '-' . $sizeCode . '-' . $colorCode;
                $sku = $baseSku;
                $suffix = 2;
                while (ProductVariant::where('sku', $sku)
                    ->when($existing->has($key), fn ($q) => $q->where('id', '!=', $existing->get($key)->id))
                    ->exists()) {
                    $sku = $baseSku . '-' . $suffix++;
                }
                $values = [
                    'size_value_id' => $sid ?: null, 'color_value_id' => $cid ?: null,
                    'stock_quantity' => (int) ($stockMap[$key] ?? 0),
                    'price_adjustment' => (float) ($adjMap[$key] ?? 0),
                    'is_active' => true,
                ];
                if ($existing->has($key)) {
                    $existing->get($key)->update($values);
                } else {
                    ProductVariant::create(array_merge($values, ['product_id' => $product->id, 'sku' => $sku]));
                }
                unset($existing[$key]);
            }
        }
        // Deactivate removed combinations
        foreach ($existing as $old) $old->update(['is_active' => false]);
    }
}
