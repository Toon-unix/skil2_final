<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\ProductType;

class ProductTypeSeeder extends Seeder
{
    public function run(): void
    {
        $produce = [
            'Wheat',
            'Cucumber',
            'Tomato',
            'Corn',
            'Carrot',
            'Potato',
            'Lettuce',
            'Spinach',
            'Onion',
            'Pepper',
        ];

        foreach ($produce as $item) {
            ProductType::create([
                'name' => $item,
            ]);
        }
    }
}
