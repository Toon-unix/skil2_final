<?php

namespace Database\Factories;

use App\Models\Farm;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Farm>
 */
class FarmFactory extends Factory
{
    protected $model = Farm::class;

    public function definition(): array
    {
        return [
            'name' => fake()->company(), // realistic farm/company name
            'description' => fake()->sentence(),
            'image' => fake()->imageUrl(640, 480),
            // userId will be assigned in the seeder
        ];
    }
}
