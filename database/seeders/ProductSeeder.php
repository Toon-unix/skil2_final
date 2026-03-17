<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\ProductType;
use App\Models\WareHouse;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        Product::query()->delete();

        $productTypeIds = ProductType::query()->pluck('productTypeId')->all();
        $warehouseIds = WareHouse::query()->pluck('wareHouseId')->all();

        if (empty($productTypeIds) || empty($warehouseIds)) {
            $this->command->info('Missing product types or warehouses. Product seeding skipped.');
            return;
        }

        for ($i = 1; $i <= 10; $i++) {
            Product::create([
                'price' => random_int(5, 40),
                'description' => 'Seeded product #' . $i,
                'dateBoughtIn' => now()->subDays($i),
                'expiryDate' => now()->addDays(30 + ($i * 5)),
                'productTypeId' => $productTypeIds[array_rand($productTypeIds)],
                'wareHouseId' => $warehouseIds[array_rand($warehouseIds)],
            ]);
        }
    }
}
