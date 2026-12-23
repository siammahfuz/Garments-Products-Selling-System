<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class Product extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'name', 'slug', 'sku', 'short_description', 'description', 'category_id', 'subcategory_id',
        'brand_id', 'regular_price', 'sale_price', 'cost_price', 'status', 'is_featured',
        'is_new_arrival', 'is_best_seller', 'gender', 'material', 'fabric_type', 'pattern',
        'fit_type', 'meta_title', 'meta_description', 'view_count', 'sold_count', 'created_by',
    ];
    protected function casts(): array
    {
        return [
            'regular_price' => 'decimal:2', 'sale_price' => 'decimal:2', 'cost_price' => 'decimal:2',
            'is_featured' => 'boolean', 'is_new_arrival' => 'boolean', 'is_best_seller' => 'boolean',
        ];
    }

    protected static function booted(): void
    {
        static::saving(function (Product $p) {
            if (empty($p->slug)) {
                $base = Str::slug($p->name);
                $slug = $base; $i = 2;
                while (static::withTrashed()->where('slug', $slug)->where('id', '!=', $p->id)->exists()) {
                    $slug = $base . '-' . $i++;
                }
                $p->slug = $slug;
            }
            if (empty($p->sku)) $p->sku = 'AA-' . strtoupper(Str::random(8));
        });
    }

    public function category(): BelongsTo { return $this->belongsTo(Category::class, 'category_id'); }
    public function subcategory(): BelongsTo { return $this->belongsTo(Category::class, 'subcategory_id'); }
    public function brand(): BelongsTo { return $this->belongsTo(Brand::class); }
    public function images(): HasMany { return $this->hasMany(ProductImage::class)->orderBy('sort_order'); }
    public function primaryImage(): HasMany { return $this->hasMany(ProductImage::class)->where('is_primary', true)->limit(1); }
    public function variants(): HasMany { return $this->hasMany(ProductVariant::class); }
    public function activeVariants(): HasMany { return $this->hasMany(ProductVariant::class)->where('is_active', true); }
    public function attributeValues(): BelongsToMany { return $this->belongsToMany(AttributeValue::class, 'product_attributes')->withPivot('attribute_id'); }
    public function reviews(): HasMany { return $this->hasMany(ProductReview::class); }
    public function approvedReviews(): HasMany { return $this->hasMany(ProductReview::class)->where('status', 'approved'); }

    public function getEffectivePriceAttribute(): float
    {
        return (float) ($this->sale_price && $this->sale_price < $this->regular_price ? $this->sale_price : $this->regular_price);
    }
    public function getHasDiscountAttribute(): bool
    {
        return $this->sale_price !== null && $this->sale_price < $this->regular_price;
    }
    public function getDiscountPercentAttribute(): int
    {
        return $this->has_discount ? (int) round((($this->regular_price - $this->sale_price) / $this->regular_price) * 100) : 0;
    }
    public function getTotalStockAttribute(): int
    {
        return (int) $this->activeVariants()->sum('stock_quantity');
    }
    public function getIsInStockAttribute(): bool
    {
        return $this->total_stock > 0;
    }
    public function getImageUrlAttribute(): string
    {
        $img = $this->relationLoaded('images')
            ? $this->images->firstWhere('is_primary') ?? $this->images->first()
            : $this->primaryImage()->first();
        return $img ? asset($img->image_path) : asset('images/placeholders/product-default.svg');
    }
    public function availableSizes(): array
    {
        $sizeAttr = Attribute::where('type', 'size')->first();
        if (!$sizeAttr) return [];
        return $this->activeVariants()->with('sizeValue')->get()
            ->pluck('sizeValue')->filter()->unique('id')->sortBy('sort_order')->values()->all();
    }
    public function availableColors(): array
    {
        $colorAttr = Attribute::where('type', 'color')->first();
        if (!$colorAttr) return [];
        return $this->activeVariants()->with('colorValue')->get()
            ->pluck('colorValue')->filter()->unique('id')->sortBy('sort_order')->values()->all();
    }
    public function scopeActive($q) { return $q->where('status', 'active'); }
}
