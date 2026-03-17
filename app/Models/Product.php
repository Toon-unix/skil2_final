<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Product extends Model
{
    use HasFactory;

    protected $primaryKey = 'productId';

    protected $fillable = [
        'price',
        'description',
        'dateBoughtIn',
        'expiryDate',
        'productTypeId',
        'wareHouseId',
    ];

    public function productType(): BelongsTo
    {
        return $this->belongsTo(ProductType::class, 'productTypeId');
    }

    public function warehouse(): BelongsTo
    {
        return $this->belongsTo(Warehouse::class, 'wareHouseId');
    }

    public function userProducts(): HasMany
    {
        return $this->hasMany(UserProduct::class, 'productId');
    }
}
