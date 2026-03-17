<?php

namespace Database\Seeders;

use App\Models\ProductType;
use Illuminate\Database\Seeder;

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

        $imagePath = [
            'https://t3.ftcdn.net/jpg/06/15/58/00/360_F_615580094_pnLjKlDbEWinIV6fGsx2HfXYpcS5HjrH.jpg',
            'https://img.freepik.com/premium-photo/cucumber-vegetable-isolated-white-background_42033-135.jpg',
            'https://t3.ftcdn.net/jpg/04/07/93/00/360_F_407930079_cUaIKu2X9rTstokJ1ohsIgkYsimvZnp1.jpg',
            'https://media.istockphoto.com/id/841408966/photo/corn-on-the-cob-kernels-peeled-isolated-on-white-background.jpg?s=612x612&w=0&k=20&c=v76mGkmlRYhLo98AMVQbpCpYwDc-1OGv7pI96aHc8zA=',
            'https://t3.ftcdn.net/jpg/02/99/43/48/360_F_299434842_UF1e0k44KUpkdtAEu0XbbPVnTHFuRwAm.jpg',
            'https://img.freepik.com/premium-photo/fresh-potatoes-isolated-white-background_33736-2512.jpg?w=360',
            'https://img.freepik.com/premium-photo/green-oak-lettuce-white-background_403166-1772.jpg',
            'https://t3.ftcdn.net/jpg/02/32/37/90/360_F_232379006_tKm2eDwZJ2RQ8bq6AGlAjPa6FZy1GmN0.jpg',
            'https://upload.wikimedia.org/wikipedia/commons/4/4d/Onion_white_background.jpg',
            'https://img.freepik.com/premium-photo/yellow-red-green-fresh-bell-pepper-white-background_36860-138.jpg',
        ];

        $count = 0;
        foreach ($produce as $item) {
            ProductType::create([
                'name' => $item,
                'image' => $imagePath[$count],
            ]);
            $count++;
        }
    }
}
