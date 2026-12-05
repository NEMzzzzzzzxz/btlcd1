<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Warranty extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_id',
        'warranty_code',
        'duration_months',
        'start_date',
        'end_date',
        'policy_notes',
        'status',
    ];

    protected $casts = [
        'duration_months' => 'integer',
        'start_date' => 'date',
        'end_date' => 'date',
    ];

    /**
     * 1-1 (inverse): A warranty certificate belongs to one order.
     */
    public function order()
    {
        return $this->belongsTo(Order::class);
    }
}
