<?php

use App\Livewire\Shop\Index as ShopIndex;
use App\Models\Product;
use App\Models\ProductType;
use App\Models\User;
use App\Models\UserProduct;
use App\Models\WareHouse;
use Livewire\Livewire;

test('can still add from another farmer when selected product stock is gone', function () {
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

    $warehouse = WareHouse::query()->create([
        'name' => 'Partner Warehouse',
        'location' => 'W-2',
    ]);

    $type = ProductType::query()->create([
        'name' => 'Apples',
    ]);

    $productA = Product::query()->create([
        'price' => 3.2,
        'description' => 'Apples A',
        'productTypeId' => $type->productTypeId,
        'wareHouseId' => $warehouse->wareHouseId,
    ]);

    $productB = Product::query()->create([
        'price' => 3.4,
        'description' => 'Apples B',
        'productTypeId' => $type->productTypeId,
        'wareHouseId' => $warehouse->wareHouseId,
    ]);

    // Farmer A stock is gone for selected product.
    // Farmer B still has stock for same product type in same warehouse.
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
        ->set('selectedProductId', $productA->productId);

    $component
        ->set('quantities.'.$productA->productId.'-'.$farmerB->userId, 1)
        ->call('addToCart', $farmerB->userId)
        ->assertHasNoErrors()
        ->assertSet('cart.'.$warehouse->wareHouseId.'-'.$type->productTypeId.'-'.$farmerB->userId.'.quantity', 1);
});
