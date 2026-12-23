<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ShippingZone extends Model
{
    protected $fillable = ['name', 'type', 'districts', 'estimated_days_min', 'estimated_days_max', 'is_active'];
    protected function casts(): array { return ['districts' => 'array', 'is_active' => 'boolean']; }
    public function rates(): HasMany { return $this->hasMany(ShippingRate::class); }
    public function orders(): HasMany { return $this->hasMany(Order::class, 'shipping_zone_id'); }
}
