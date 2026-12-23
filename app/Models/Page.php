<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Page extends Model
{
    protected $fillable = ['title', 'slug', 'content', 'meta_title', 'meta_description', 'is_active'];
    protected function casts(): array { return ['is_active' => 'boolean']; }
    protected static function booted(): void
    {
        static::saving(function (Page $p) { if (empty($p->slug)) $p->slug = aa_unique_slug(self::class, $p->title); });
    }
}
