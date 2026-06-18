<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Menu extends Model
{
    protected $fillable = [
        'category_id', 'name', 'description', 'base_price', 'photo_url', 
        'is_active', 'discount_percentage', 'discount_start_time', 'discount_end_time'
    ];

    protected $appends = ['dynamic_price', 'is_discount_active'];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function recipe()
    {
        return $this->hasOne(Recipe::class);
    }

    public function getDynamicPriceAttribute()
    {
        if ($this->isDiscountActive()) {
            return $this->base_price - ($this->base_price * ($this->discount_percentage / 100));
        }

        return $this->base_price;
    }

    public function getIsDiscountActiveAttribute()
    {
        return $this->isDiscountActive();
    }

    private function isDiscountActive()
    {
        if ($this->discount_percentage > 0 && $this->discount_start_time && $this->discount_end_time) {
            $now = Carbon::now();
            $startTime = Carbon::createFromTimeString($this->discount_start_time);
            $endTime = Carbon::createFromTimeString($this->discount_end_time);

            if ($endTime->lessThan($startTime)) {
                return $now->greaterThanOrEqualTo($startTime) || $now->lessThanOrEqualTo($endTime);
            }

            return $now->between($startTime, $endTime);
        }

        return false;
    }
}
