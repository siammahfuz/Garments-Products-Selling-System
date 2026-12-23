<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RefundRecord extends Model
{
    protected $fillable = ['order_id', 'return_request_id', 'amount', 'method', 'status', 'reference', 'processed_by', 'notes'];
    protected function casts(): array { return ['amount' => 'decimal:2']; }
    public function order(): BelongsTo { return $this->belongsTo(Order::class); }
    public function returnRequest(): BelongsTo { return $this->belongsTo(ReturnRequest::class); }
}
