<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            UserSeeder::class,
            ProductTypeSeeder::class,
            WarehouseSeeder::class,
            ProductSeeder::class,
            FarmSeeder::class,
            UserProductSeeder::class,
        ]);
    }
}
