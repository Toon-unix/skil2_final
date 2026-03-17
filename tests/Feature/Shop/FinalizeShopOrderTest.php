<?php

use App\Actions\Shop\FinalizeShopOrder;
use App\Models\Product;
use App\Models\ProductType;
use App\Models\User;
use App\Models\UserProduct;
use App\Models\Warehouse;
use Illuminate\Validation\ValidationException;

test('finalize shop order supports same product type from different farmers', function () {
    $buyer = User::factory()->create([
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
        'name' => 'Main Warehouse',
        'location' => 'A1',
    ]);

    $type = ProductType::query()->create([
        'name' => 'Tomatoes',
    ]);

    $productA = Product::query()->create([
        'price' => 4.50,
        'description' => 'Tomato batch A',
        'productTypeId' => $type->productTypeId,
        'wareHouseId' => $warehouse->wareHouseId,
        'dateBoughtIn' => now()->addDay(),
    ]);

    $productB = Product::query()->create([
        'price' => 5.00,
        'description' => 'Tomato batch B',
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

    $cart = [
        $warehouse->wareHouseId.'-'.$type->productTypeId.'-'.$farmerA->userId => [
            'farmerId' => $farmerA->userId,
            'productId' => $productA->productId,
            'productTypeId' => $type->productTypeId,
            'wareHouseId' => $warehouse->wareHouseId,
            'quantity' => 2,
        ],
        $warehouse->wareHouseId.'-'.$type->productTypeId.'-'.$farmerB->userId => [
            'farmerId' => $farmerB->userId,
            'productId' => $productB->productId,
            'productTypeId' => $type->productTypeId,
            'wareHouseId' => $warehouse->wareHouseId,
            'quantity' => 1,
        ],
    ];

    app(FinalizeShopOrder::class)->execute($buyer, $cart);

    expect(UserProduct::query()
        ->where('userId', $farmerA->userId)
        ->where('isPurchase', false)
        ->count())->toBe(1);

    expect(UserProduct::query()
        ->where('userId', $farmerB->userId)
        ->where('isPurchase', false)
        ->count())->toBe(1);

    expect(UserProduct::query()
        ->where('userId', $buyer->userId)
        ->where('isPurchase', true)
        ->count())->toBe(3);
});

test('finalize shop order fails when stock is insufficient', function () {
    $buyer = User::factory()->create([
        'isAdmin' => false,
        'isFarmer' => false,
    ]);

    $farmer = User::factory()->create([
        'isAdmin' => false,
        'isFarmer' => true,
    ]);

    $warehouse = Warehouse::query()->create([
        'name' => 'Overflow Warehouse',
        'location' => 'B2',
    ]);

    $type = ProductType::query()->create([
        'name' => 'Peppers',
    ]);

    $product = Product::query()->create([
        'price' => 3.00,
        'description' => 'Pepper batch',
        'productTypeId' => $type->productTypeId,
        'wareHouseId' => $warehouse->wareHouseId,
    ]);

    UserProduct::query()->create([
        'userId' => $farmer->userId,
        'productId' => $product->productId,
        'isPurchase' => false,
        'purchaseDate' => null,
    ]);

    $cart = [
        $warehouse->wareHouseId.'-'.$type->productTypeId.'-'.$farmer->userId => [
            'farmerId' => $farmer->userId,
            'productId' => $product->productId,
            'productTypeId' => $type->productTypeId,
            'wareHouseId' => $warehouse->wareHouseId,
            'quantity' => 2,
        ],
    ];

    expect(fn () => app(FinalizeShopOrder::class)->execute($buyer, $cart))
        ->toThrow(ValidationException::class);
});
