<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class Brand extends Model
{
    use SoftDeletes;
    protected $fillable = ['name', 'slug', 'description', 'logo', 'is_active'];
    protected function casts(): array { return ['is_active' => 'boolean']; }
    protected static function booted(): void
    {
        static::saving(function (Brand $b) { if (empty($b->slug)) $b->slug = aa_unique_slug(self::class, $b->name); });
    }
    public function products(): HasMany { return $this->hasMany(Product::class); }
    public function scopeActive($q) { return $q->where('is_active', true); }
}
