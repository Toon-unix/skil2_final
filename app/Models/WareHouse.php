<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class WareHouse extends Model
{
    use HasFactory;

    protected $table = 'warehouses';

    protected $primaryKey = 'wareHouseId';

    protected $fillable = [
        'name',
        'description',
        'location',
    ];

    public function products(): HasMany
    {
        return $this->hasMany(Product::class, 'wareHouseId');
    }
}
