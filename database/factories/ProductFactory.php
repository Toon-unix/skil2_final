<?php

namespace Database\Factories;

use App\Models\Product;
use App\Models\ProductType;
use App\Models\WareHouse;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Product>
 */
class ProductFactory extends Factory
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
            'price' => $faker->randomFloat(2, 5, 40),
            'description' => $faker->sentence(),
            'dateBoughtIn' => $faker->dateTime(),
            'expiryDate' => $faker->dateTimeBetween('+1 month', '+1 year'),
            'productTypeId' => random_int(1,8),
            'wareHouseId' => random_int(1,2),
        ];
    }
}
