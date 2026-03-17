<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class Product extends Model
{
    use HasFactory;

    protected $primaryKey = 'productId';

    protected $fillable = [
        'price',
        'description',
        'image',
        'dateBoughtIn',
        'expiryDate',
        'productTypeId',
        'wareHouseId',
    ];

    public function getImageUrlAttribute(): ?string
    {
        $image = (string) ($this->attributes['image'] ?? '');

        if ($image === '') {
            return null;
        }

        if (Str::startsWith($image, ['http://', 'https://', 'data:'])) {
            return $image;
        }

        if (Str::startsWith($image, ['/'])) {
            return asset(ltrim($image, '/'));
        }

        return Storage::url($image);
    }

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
