<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Commodity extends Model
{
    protected $primaryKey = 'commodity_id';

    protected $fillable = [
        'commodity_name',
        'unit',
        'category_id'
    ];

    public function category()
    {
        return $this->belongsTo(Category::class, 'category_id', 'category_id');
    }

    public function prices()
    {
        return $this->hasMany(Price::class, 'commodity_id', 'commodity_id');
    }
}
