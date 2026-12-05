<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OrderItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_id',
        'motorcycle_id',
        'quantity',
        'unit_price',
        'discount_percent',
        'subtotal',
        'frame_number',
        'engine_number',
    ];

    protected $casts = [
        'quantity' => 'integer',
        'unit_price' => 'decimal:0',
        'discount_percent' => 'integer',
        'subtotal' => 'decimal:0',
    ];

    /**
     * n-1: Many order items belong to one order.
     */
    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    /**
     * n-1: Many order items reference one motorcycle model.
     */
    public function motorcycle()
    {
        return $this->belongsTo(Motorcycle::class);
    }
}
