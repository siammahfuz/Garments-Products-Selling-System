<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class BlogPost extends Model
{
    protected $fillable = ['title', 'slug', 'category', 'excerpt', 'content', 'image_path', 'status', 'published_at'];
    protected function casts(): array { return ['published_at' => 'datetime']; }
    protected static function booted(): void
    {
        static::saving(function (BlogPost $b) { if (empty($b->slug)) $b->slug = aa_unique_slug(self::class, $b->title); });
    }
}
