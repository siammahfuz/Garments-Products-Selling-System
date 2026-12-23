<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class AttributeValue extends Model
{
    protected $fillable = ['attribute_id', 'value', 'label', 'hex_code', 'sort_order', 'is_active'];
    protected function casts(): array { return ['is_active' => 'boolean']; }
    public function attribute(): BelongsTo { return $this->belongsTo(Attribute::class); }
    public function sizeVariants(): HasMany { return $this->hasMany(ProductVariant::class, 'size_value_id'); }
    public function colorVariants(): HasMany { return $this->hasMany(ProductVariant::class, 'color_value_id'); }
    public function getDisplayLabelAttribute(): string { return $this->label ?: $this->value; }
}
