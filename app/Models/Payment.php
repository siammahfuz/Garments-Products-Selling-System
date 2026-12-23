<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Payment extends Model
{
    protected $fillable = [
        'order_id', 'method', 'status', 'amount', 'transaction_reference', 'instructions',
        'sender_number', 'verified_by', 'verified_at',
    ];
    protected function casts(): array { return ['amount' => 'decimal:2', 'verified_at' => 'datetime']; }
    public function order(): BelongsTo { return $this->belongsTo(Order::class); }
    public function verifier(): BelongsTo { return $this->belongsTo(User::class, 'verified_by'); }
    public function transactions(): HasMany { return $this->hasMany(PaymentTransaction::class); }
}
