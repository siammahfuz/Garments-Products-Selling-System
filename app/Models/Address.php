<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Address extends Model
{
    protected $fillable = [
        'user_id', 'label', 'full_name', 'phone', 'address_line_1', 'address_line_2',
        'city', 'district', 'postal_code', 'country', 'is_default_shipping', 'is_default_billing',
    ];
    protected function casts(): array { return ['is_default_shipping' => 'boolean', 'is_default_billing' => 'boolean']; }
    public function user(): BelongsTo { return $this->belongsTo(User::class); }
}
