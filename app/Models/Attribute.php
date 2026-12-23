<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Attribute extends Model
{
    protected $fillable = ['name', 'slug', 'type', 'is_filterable', 'is_active'];
    protected function casts(): array { return ['is_filterable' => 'boolean', 'is_active' => 'boolean']; }
    protected static function booted(): void
    {
        static::saving(function (Attribute $a) { if (empty($a->slug)) $a->slug = aa_unique_slug(self::class, $a->name); });
    }
    public function values(): HasMany { return $this->hasMany(AttributeValue::class)->orderBy('sort_order'); }
}
