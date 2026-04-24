<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PriceNotification extends Model
{
    protected $fillable = [
        'commodity_id',
        'old_price',
        'new_price',
        'message',
        'type'
    ];

    public function commodity()
    {
        return $this->belongsTo(Commodity::class, 'commodity_id', 'commodity_id');
    }
}
