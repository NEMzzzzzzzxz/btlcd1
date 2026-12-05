<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Customer extends Model
{
    use HasFactory;

    protected $fillable = [
        'full_name',
        'phone',
        'email',
        'id_card',
        'address',
        'notes',
    ];

    /**
     * 1-n: A customer can place many orders.
     */
    public function orders()
    {
        return $this->hasMany(Order::class);
    }
}
