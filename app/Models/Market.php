<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Market extends Model
{
    protected $primaryKey = 'market_id';

    protected $fillable = ['market_name', 'location'];

    public function prices()
    {
        return $this->hasMany(Price::class, 'market_id', 'market_id');

    }         
}
