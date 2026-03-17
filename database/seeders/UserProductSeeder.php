<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\User;
use App\Models\UserProduct;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;

class UserProductSeeder extends Seeder
{
    public function run(): void
    {
        $farmers = User::where('isFarmer', true)->get();
        $nonFarmers = User::where('isFarmer', false)->get();
        $products = Product::all();

        if ($farmers->isEmpty() || $nonFarmers->isEmpty() || $products->isEmpty()) {
            $this->command->info('Missing farmers, non-farmers, or products. Seeder aborted.');
            return;
        }

        // 1️⃣ Assign 1 farmer to each product (not purchased)
        foreach ($products as $product) {
            UserProduct::create([
                'userId' => $farmers->random()->userId,
                'productId' => $product->productId, // use correct PK
                'isPurchase' => 0,
                'purchaseDate' => null,
            ]);
        }

        // 2️⃣ Assign 2–3 non-farmers to a random subset of products (purchased)
        $numProductsToPurchase = 5;
        $productsToPurchase = $products->shuffle()->take($numProductsToPurchase);

        foreach ($productsToPurchase as $product) {
            $users = $nonFarmers->shuffle()->take(1);

            foreach ($users as $user) {
                UserProduct::create([
                    'userId' => $user->userId,
                    'productId' => $product->productId, // correct PK
                    'isPurchase' => 1,
                    'purchaseDate' => Carbon::now(),
                ]);
            }
        }
    }
}
