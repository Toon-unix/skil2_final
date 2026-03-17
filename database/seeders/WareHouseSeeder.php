<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\WareHouse;

class WareHouseSeeder extends Seeder
{
    public function run(): void
    {
        WareHouse::create([
            'name' => 'Main Warehouse Kigali',
            'description' => 'Primary storage facility',
            'location' => 'Kigali',
        ]);

        WareHouse::create([
            'name' => 'Secondary Warehouse Nairobi',
            'description' => 'Secondary storage facility',
            'location' => 'Nairobi',
        ]);
    }
}
