<?php

namespace Database\Factories;

use App\Models\Product;
use App\Models\ProductType;
use App\Models\Warehouse;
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
        return [
            'price' => fake()->randomFloat(2, 5, 40),
            'description' => fake()->sentence(),
            'dateBoughtIn' => fake()->dateTime(),
            'expiryDate' => fake()->dateTimeBetween('+1 month', '+1 year'),
            'productTypeId' => ProductType::factory(),
            'wareHouseId' => Warehouse::factory(),
        ];
    }
}
