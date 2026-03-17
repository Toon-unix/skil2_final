<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Warehouse;

class WareHouseSeeder extends Seeder
{
    public function run(): void
    {
        Warehouse::create([
            'name' => 'Main Warehouse Kigali',
            'description' => 'Primary storage facility',
            'location' => 'Kigali',
        ]);

        Warehouse::create([
            'name' => 'Secondary Warehouse Nairobi',
            'description' => 'Secondary storage facility',
            'location' => 'Nairobi',
        ]);
    }
}
