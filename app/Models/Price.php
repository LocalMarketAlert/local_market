<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Price extends Model
{
    protected $primaryKey = 'price_id';

    protected $fillable = [
        'date',
        'market_id',
        'commodity_id',
        'user_id',
        'price_type',
        'currency',
        'price',
        'usd_price',
        'status'
    ];

    public function market()
    {
        return $this->belongsTo(Market::class, 'market_id', 'market_id');
    }

    public function commodity()
    {
        return $this->belongsTo(Commodity::class, 'commodity_id', 'commodity_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }
}
