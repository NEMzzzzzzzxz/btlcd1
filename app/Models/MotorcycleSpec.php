<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MotorcycleSpec extends Model
{
    use HasFactory;

    protected $fillable = [
        'motorcycle_id',
        'engine_type',
        'horsepower',
        'torque',
        'transmission',
        'fuel_capacity',
        'weight_kg',
        'brake_system',
        'seat_height_mm',
    ];

    /**
     * 1-1 (inverse): Technical spec belongs to exactly one motorcycle.
     */
    public function motorcycle()
    {
        return $this->belongsTo(Motorcycle::class);
    }
}
