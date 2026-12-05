<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Motorcycle extends Model
{
    use HasFactory;

    protected $fillable = [
        'brand_id',
        'category_id',
        'name',
        'slug',
        'model_code',
        'engine_cc',
        'color',
        'year',
        'price',
        'stock',
        'image_url',
        'description',
        'is_featured',
        'status',
    ];

    protected $casts = [
        'is_featured' => 'boolean',
        'price' => 'decimal:0',
        'engine_cc' => 'integer',
        'year' => 'integer',
        'stock' => 'integer',
    ];

    /**
     * n-1: Many motorcycles belong to one brand.
     */
    public function brand()
    {
        return $this->belongsTo(Brand::class);
    }

    /**
     * n-1: Many motorcycles belong to one category.
     */
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    /**
     * 1-1: One motorcycle has one technical specification record.
     */
    public function spec()
    {
        return $this->hasOne(MotorcycleSpec::class);
    }

    /**
     * n-n: Motorcycles can participate in many promotions and vice versa.
     */
    public function promotions()
    {
        return $this->belongsToMany(Promotion::class, 'motorcycle_promotion')
            ->withPivot('note')
            ->withTimestamps();
    }

    /**
     * 1-n: A motorcycle appears in many order items.
     */
    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }

    /**
     * Get currently active and date-valid promotions for this motorcycle.
     */
    public function activePromotions()
    {
        $today = Carbon::today()->toDateString();

        return $this->promotions
            ->where('is_active', true)
            ->filter(function ($promo) use ($today) {
                return $promo->start_date->toDateString() <= $today
                    && $promo->end_date->toDateString() >= $today;
            });
    }

    /**
     * Highest valid discount percentage currently applicable.
     */
    public function getBestDiscountPercentAttribute(): int
    {
        $max = $this->activePromotions()->max('discount_percent');

        return (int) ($max ?? 0);
    }

    /**
     * Final selling price after applying the best active discount.
     */
    public function getDiscountedPriceAttribute(): float
    {
        $discount = $this->best_discount_percent;
        if ($discount <= 0) {
            return (float) $this->price;
        }

        return round((float) $this->price * (100 - $discount) / 100);
    }
}
