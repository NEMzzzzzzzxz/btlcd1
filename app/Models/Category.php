<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'icon',
        'description',
    ];

    /**
     * 1-n: A category has many motorcycles.
     */
    public function motorcycles()
    {
        return $this->hasMany(Motorcycle::class);
    }
}
