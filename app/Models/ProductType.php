<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Relations\HasOne;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ProductType extends Model
{


    use HasFactory;

    protected $primaryKey = 'productTypeId';

    protected $fillable = [
        'name',
        'description',
        'image',
    ];


    public function products(): HasMany
    {
        return $this->hasMany(Product::class, 'productTypeId');
    }

    public function latestProduct(): HasOne
    {
        return $this->hasOne(\App\Models\Product::class, 'productTypeId', 'productTypeId')
            ->latestOfMany('productId');
    }


}
