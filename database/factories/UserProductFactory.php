<?php

namespace Database\Factories;

use App\Models\Product;
use App\Models\User;
use App\Models\UserProduct;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<UserProduct>
 */
class UserProductFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $faker = \Faker\Factory::create();

        return [
            'purchaseDate' => $faker->date(),
            'isPurchase' => $faker->boolean(),
            'userId' => User::factory(),
            'productId' => Product::factory(),
        ];
    }
}
