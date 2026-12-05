<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Brand extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'country',
        'website',
        'description',
    ];

    /**
     * 1-n: A brand has many motorcycles.
     */
    public function motorcycles()
    {
        return $this->hasMany(Motorcycle::class);
    }
}
