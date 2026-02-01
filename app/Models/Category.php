<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    protected $primaryKey = 'category_id';

    protected $fillable = ['category_name'];

    public function commodities()
    {
        return $this->hasMany(Commodity::class, 'category_id', 'category_id');
    }
}
