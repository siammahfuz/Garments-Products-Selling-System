<?php

namespace App\Http\Controllers;

use App\Models\Attribute;
use App\Models\AttributeValue;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductReview;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class CatalogController extends Controller
{
    private function catalogQuery(Request $request, array $filters = [])
    {
        $q = Product::active()->with(['images', 'category', 'brand']);

        $search = trim((string) $request->input('q', $filters['q'] ?? ''));
        if ($search !== '') {
            $q->where(function ($sub) use ($search) {
                $sub->where('name', 'like', "%{$search}%")
                    ->orWhere('sku', 'like', "%{$search}%")
                    ->orWhere('short_description', 'like', "%{$search}%")
                    ->orWhereHas('category', fn ($c) => $c->where('name', 'like', "%{$search}%"))
                    ->orWhereHas('variants', fn ($v) => $v->where('sku', 'like', "%{$search}%"));
            });
        }

        $categorySlug = $request->input('category', $filters['category'] ?? null);
        if ($categorySlug) {
            $slugs = array_filter(explode(',', $categorySlug));
            $catIds = Category::whereIn('slug', $slugs)->pluck('id')->all();
            if ($catIds) $q->where(fn ($sub) => $sub->whereIn('category_id', $catIds)->orWhereIn('subcategory_id', $catIds));
        }
        $gender = $request->input('gender', $filters['gender'] ?? null);
        if ($gender) {
            $genders = array_filter(explode(',', $gender));
            $q->where(fn ($s) => $s->whereIn('gender', $genders)->orWhere('gender', 'all'));
        }
        if ($request->filled('brand')) {
            $q->whereHas('brand', fn ($b) => $b->whereIn('slug', array_filter(explode(',', $request->brand))));
        }
        if ($request->filled('size')) {
            $q->whereHas('activeVariants.sizeValue', fn ($v) => $v->whereIn('value', array_filter(explode(',', $request->size))));
        }
        if ($request->filled('color')) {
            $q->whereHas('activeVariants.colorValue', fn ($v) => $v->whereIn('value', array_filter(explode(',', $request->color))));
        }
        if ($request->filled('min_price')) $q->where('regular_price', '>=', (float) $request->min_price);
        if ($request->filled('max_price')) $q->where('regular_price', '<=', (float) $request->max_price);
        if ($request->input('availability') === 'in_stock') {
            $q->whereHas('activeVariants', fn ($v) => $v->where('stock_quantity', '>', 0));
        }
        if ($request->filled('preset') || isset($filters['preset'])) {
            $preset = $request->input('preset', $filters['preset'] ?? null);
            match ($preset) {
                'new' => $q->where('is_new_arrival', true),
                'best' => $q->where('is_best_seller', true),
                'featured' => $q->where('is_featured', true),
                default => null,
            };
        }

        $sort = $request->input('sort', 'newest');
        match ($sort) {
            'price_asc' => $q->orderByRaw('COALESCE(sale_price, regular_price) ASC'),
            'price_desc' => $q->orderByRaw('COALESCE(sale_price, regular_price) DESC'),
            'popular' => $q->orderByDesc('view_count'),
            'best_sellers' => $q->orderByDesc('sold_count'),
            default => $q->orderByDesc('created_at'),
        };

        return $q;
    }

    private function filterData(): array
    {
        return [
            'filterCategories' => Category::active()->orderBy('sort_order')->get(),
            'filterBrands' => Brand::active()->orderBy('name')->get(),
            'filterSizes' => AttributeValue::whereHas('attribute', fn ($a) => $a->where('type', 'size'))->where('is_active', true)->orderBy('sort_order')->get(),
            'filterColors' => AttributeValue::whereHas('attribute', fn ($a) => $a->where('type', 'color'))->where('is_active', true)->orderBy('sort_order')->get(),
            'attributes' => Attribute::where('is_filterable', true)->where('is_active', true)->with('values')->get(),
        ];
    }

    public function index(Request $request, ?string $preset = null): View
    {
        $products = $this->catalogQuery($request, ['preset' => $preset])->paginate(12)->withQueryString();
        $titles = ['new' => 'New Arrivals', 'best' => 'Best Sellers', 'featured' => 'Featured Products'];
        $title = $titles[$preset] ?? 'All Products';
        $breadcrumb = [['label' => 'Home', 'url' => route('home')], ['label' => $title]];
        return view('store.catalog', array_merge($this->filterData(), compact('products', 'title', 'breadcrumb')));
    }

    public function collection(Request $request, string $gender): View
    {
        $products = $this->catalogQuery($request, ['gender' => $gender])->paginate(12)->withQueryString();
        $title = ucfirst($gender) . "'s Collection";
        $breadcrumb = [['label' => 'Home', 'url' => route('home')], ['label' => 'Collections'], ['label' => $title]];
        return view('store.catalog', array_merge($this->filterData(), compact('products', 'title', 'breadcrumb')));
    }

    public function categories(): View
    {
        $categories = Category::active()->parents()->with(['children' => fn ($q) => $q->where('is_active', true)])->orderBy('sort_order')->get();
        $breadcrumb = [['label' => 'Home', 'url' => route('home')], ['label' => 'Categories']];
        return view('store.categories', compact('categories', 'breadcrumb'));
    }

    public function category(Request $request, Category $category): View
    {
        $products = $this->catalogQuery($request, ['category' => $category->slug])->paginate(12)->withQueryString();
        $title = $category->name;
        $breadcrumb = [['label' => 'Home', 'url' => route('home')], ['label' => 'Categories', 'url' => route('categories')], ['label' => $category->name]];
        return view('store.catalog', array_merge($this->filterData(), compact('products', 'title', 'breadcrumb')));
    }

    public function search(Request $request): View
    {
        $products = $this->catalogQuery($request)->paginate(12)->withQueryString();
        $title = 'Search' . ($request->filled('q') ? ': "' . $request->q . '"' : '');
        $breadcrumb = [['label' => 'Home', 'url' => route('home')], ['label' => 'Search']];
        return view('store.catalog', array_merge($this->filterData(), compact('products', 'title', 'breadcrumb')));
    }

    public function show(Product $product): View
    {
        if ($product->status !== 'active') abort(404);
        $product->increment('view_count');
        $product->load(['images', 'category', 'brand', 'activeVariants.sizeValue', 'activeVariants.colorValue']);

        $sizes = $product->availableSizes();
        $colors = $product->availableColors();
        $variantMap = [];
        foreach ($product->activeVariants as $v) {
            $variantMap[$v->size_value_id . '_' . $v->color_value_id] = [
                'id' => $v->id, 'sku' => $v->sku, 'stock' => $v->stock_quantity,
                'price' => (float) $product->effective_price + (float) $v->price_adjustment,
            ];
        }

        $reviews = $product->approvedReviews()->with('user')->latest()->paginate(5);
        $related = Product::active()->where('category_id', $product->category_id)
            ->where('id', '!=', $product->id)->with('images')->take(4)->get();
        $canReview = auth()->check() && ProductReview::where('product_id', $product->id)
            ->where('user_id', auth()->id())->where('status', 'approved')->doesntExist();
        $hasPurchased = auth()->check() && \App\Models\OrderItem::where('product_id', $product->id)
            ->whereHas('order', fn ($o) => $o->where('user_id', auth()->id())
                ->whereIn('status', ['confirmed', 'processing', 'packed', 'shipped', 'out_for_delivery', 'delivered']))->exists();
        $breadcrumb = [
            ['label' => 'Home', 'url' => route('home')],
            ['label' => $product->category->name, 'url' => route('category.show', $product->category->slug)],
            ['label' => $product->name],
        ];
        return view('store.product', compact('product', 'sizes', 'colors', 'variantMap', 'reviews', 'related', 'canReview', 'hasPurchased', 'breadcrumb'));
    }
}
