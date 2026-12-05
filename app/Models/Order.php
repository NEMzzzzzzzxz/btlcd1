<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_code',
        'customer_id',
        'user_id',
        'order_date',
        'total_amount',
        'discount_amount',
        'final_amount',
        'payment_method',
        'status',
        'notes',
    ];

    protected $casts = [
        'order_date' => 'datetime',
        'total_amount' => 'decimal:0',
        'discount_amount' => 'decimal:0',
        'final_amount' => 'decimal:0',
    ];

    /**
     * n-1: Many orders belong to one customer.
     */
    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    /**
     * n-1: Many orders are handled by one staff user.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * 1-n: An order has many order items.
     */
    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

    /**
     * 1-1: An order has one warranty certificate.
     */
    public function warranty()
    {
        return $this->hasOne(Warranty::class);
    }

    public static function statusLabels(): array
    {
        return [
            'pending' => 'Chờ xác nhận',
            'confirmed' => 'Đã xác nhận',
            'completed' => 'Hoàn thành',
            'cancelled' => 'Đã hủy',
        ];
    }

    public static function paymentMethodLabels(): array
    {
        return [
            'cash' => 'Tiền mặt',
            'bank_transfer' => 'Chuyển khoản ngân hàng',
            'installment' => 'Trả góp 0%',
        ];
    }
}
