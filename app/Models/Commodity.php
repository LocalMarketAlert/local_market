<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Commodity extends Model
{
    protected $primaryKey = 'commodity_id';

    protected $fillable = [
        'commodity_name',
        'unit',
        'category_id',
        'image'
    ];

    public function category()
    {
        return $this->belongsTo(Category::class, 'category_id', 'category_id');
    }

    public function prices()
    {
        return $this->hasMany(Price::class, 'commodity_id', 'commodity_id');
    }

    public function priceAlert()
    {
        // One-to-One relationship for the current user's alert on this commodity
        return $this->hasOne(PriceAlert::class, 'commodity_id', 'commodity_id');
    }



    public function reviews()
    {
        return $this->hasMany(Review::class, 'commodity_id', 'commodity_id');
    }
}
