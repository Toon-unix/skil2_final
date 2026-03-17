<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\UserProduct;
use Illuminate\Database\Seeder;

class UserProductSeeder extends Seeder
{
    public function run(): void
    {
        $farmers = User::where('isFarmer', true)->get();

        if ($farmers->isEmpty()) {
            $this->command->info('No users with isFarmer = true found. UserProducts not created.');

            return;
        }

        UserProduct::factory(80)->make()->each(function ($product) use ($farmers) {
            $product->userId = $farmers->random()->userId; // assign a valid farmer
            $product->isPurchase = 0;
            $product->purchaseDate = null;
            $product->save();
        });
    }
}
