<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Warehouse;

class WareHouseSeeder extends Seeder
{
    public function run(): void
    {
        Warehouse::factory(5)->create();
    }
}
