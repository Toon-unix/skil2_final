<?php

use App\Livewire\Shop\Index as ShopIndex;
use App\Models\Product;
use App\Models\ProductType;
use App\Models\User;
use App\Models\UserProduct;
use App\Models\Warehouse;
use Livewire\Livewire;

test('client can add same product type from different farmers', function () {
    $client = User::factory()->create([
        'isAdmin' => false,
        'isFarmer' => false,
    ]);

    $farmerA = User::factory()->create([
        'isAdmin' => false,
        'isFarmer' => true,
    ]);

    $farmerB = User::factory()->create([
        'isAdmin' => false,
        'isFarmer' => true,
    ]);

    $warehouse = Warehouse::query()->create([
        'name' => 'Central',
        'location' => 'Zone C',
    ]);

    $type = ProductType::query()->create([
        'name' => 'Carrots',
    ]);

    $productA = Product::query()->create([
        'price' => 2.5,
        'description' => 'Carrots A',
        'productTypeId' => $type->productTypeId,
        'wareHouseId' => $warehouse->wareHouseId,
        'dateBoughtIn' => now()->addDay(),
    ]);

    $productB = Product::query()->create([
        'price' => 2.7,
        'description' => 'Carrots B',
        'productTypeId' => $type->productTypeId,
        'wareHouseId' => $warehouse->wareHouseId,
        'dateBoughtIn' => now()->addDays(2),
    ]);

    foreach (range(1, 3) as $_) {
        UserProduct::query()->create([
            'userId' => $farmerA->userId,
            'productId' => $productA->productId,
            'isPurchase' => false,
            'purchaseDate' => null,
        ]);
    }

    foreach (range(1, 2) as $_) {
        UserProduct::query()->create([
            'userId' => $farmerB->userId,
            'productId' => $productB->productId,
            'isPurchase' => false,
            'purchaseDate' => null,
        ]);
    }

    $component = Livewire::actingAs($client)
        ->test(ShopIndex::class)
        ->call('selectWarehouse', $warehouse->wareHouseId)
        ->call('selectProduct', $productA->productId);

    $component
        ->set('quantities.'.$productA->productId.'-'.$farmerA->userId, 2)
        ->call('addToCart', $farmerA->userId)
        ->assertHasNoErrors();

    $component
        ->set('quantities.'.$productA->productId.'-'.$farmerB->userId, 1)
        ->call('addToCart', $farmerB->userId)
        ->assertHasNoErrors()
        ->assertSet('cart.'.$warehouse->wareHouseId.'-'.$type->productTypeId.'-'.$farmerA->userId.'.quantity', 2)
        ->assertSet('cart.'.$warehouse->wareHouseId.'-'.$type->productTypeId.'-'.$farmerB->userId.'.quantity', 1);
});
