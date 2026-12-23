<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class Category extends Model
{
    use SoftDeletes;
    protected $fillable = ['parent_id', 'name', 'slug', 'description', 'image', 'gender', 'sort_order', 'is_active'];
    protected function casts(): array { return ['is_active' => 'boolean']; }

    protected static function booted(): void
    {
        static::saving(function (Category $c) {
            if (empty($c->slug)) $c->slug = aa_unique_slug(self::class, $c->name);
        });
    }

    public function parent(): BelongsTo { return $this->belongsTo(Category::class, 'parent_id'); }
    public function children(): HasMany { return $this->hasMany(Category::class, 'parent_id')->orderBy('sort_order'); }
    public function products(): HasMany { return $this->hasMany(Product::class, 'category_id'); }
    public function scopeActive($q) { return $q->where('is_active', true); }
    public function scopeParents($q) { return $q->whereNull('parent_id'); }
}
