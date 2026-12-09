<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PaymentOrderItem extends Model
{
    protected $fillable = ['payment_order_id', 'tagihan_id', 'amount'];

    public function tagihan()
    {
        return $this->belongsTo(Tagihan::class);
    }
}
