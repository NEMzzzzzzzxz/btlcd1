<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Promotion extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'code',
        'discount_percent',
        'start_date',
        'end_date',
        'description',
        'is_active',
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'is_active' => 'boolean',
        'discount_percent' => 'integer',
    ];

    /**
     * n-n: A promotion applies to many motorcycles.
     */
    public function motorcycles()
    {
        return $this->belongsToMany(Motorcycle::class, 'motorcycle_promotion')
            ->withPivot('note')
            ->withTimestamps();
    }

    public function scopeCurrentlyValid($query)
    {
        $today = Carbon::today()->toDateString();

        return $query->where('is_active', true)
            ->whereDate('start_date', '<=', $today)
            ->whereDate('end_date', '>=', $today);
    }
}
