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
        'min_price',
        'max_price',
        'image'
    ];

    public function category()
    {
        return $this->belongsTo(Category::class, 'category_id', 'category_id');
    }

    /**
     * Get the vendor (user) associated with the latest price record.
     */
    public function user()
    {
        return $this->hasOneThrough(
            User::class,
            Price::class,
            'commodity_id', // Foreign key on Price table
            'id',           // Foreign key on User table
            'commodity_id', // Local key on Commodity table
            'user_id'       // Local key on Price table
        )->latest('date');
    }

    public function prices()
    {
        $relation = $this->hasMany(Price::class, 'commodity_id', 'commodity_id');
        $user = \Illuminate\Support\Facades\Auth::user();
        if ($user && $user->type === 'admin') {
            return $relation;
        } elseif ($user && $user->type === 'vendor') {
            return $relation->where(function($q) use ($user) {
                $q->where('status', 'approved')->orWhere('user_id', $user->id);
            });
        }
        return $relation->where('status', 'approved');
    }

    /**
     * Get the current price for the product.
     * This retrieves the most recent record for a specific vendor_id and market_id.
     */
    public function currentPrice()
    {
        $relation = $this->hasOne(Price::class, 'commodity_id', 'commodity_id')->latestOfMany('date', 'max');
        $user = \Illuminate\Support\Facades\Auth::user();
        if ($user && $user->type === 'admin') {
            return $relation;
        } elseif ($user && $user->type === 'vendor') {
            return $relation->where(function($q) use ($user) {
                $q->where('status', 'approved')->orWhere('user_id', $user->id);
            });
        }
        return $relation->where('status', 'approved');
    }

    /**
     * Get all prices for historical tracking.
     */
    public function allPrices()
    {
        $relation = $this->hasMany(Price::class, 'commodity_id', 'commodity_id')->orderBy('date', 'desc');
        $user = \Illuminate\Support\Facades\Auth::user();
        if ($user && $user->type === 'admin') {
            return $relation;
        } elseif ($user && $user->type === 'vendor') {
            return $relation->where(function($q) use ($user) {
                $q->where('status', 'approved')->orWhere('user_id', $user->id);
            });
        }
        return $relation->where('status', 'approved');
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
