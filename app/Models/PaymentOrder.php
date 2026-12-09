<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PaymentOrder extends Model
{
    protected $fillable = [
        'user_id', 'order_id', 'method', 'status', 'gross_amount',
        'snap_token', 'redirect_url', 'provider_transaction_id', 'paid_at',
    ];

    protected $casts = ['paid_at' => 'datetime'];

    public function items()
    {
        return $this->hasMany(PaymentOrderItem::class);
    }
}
