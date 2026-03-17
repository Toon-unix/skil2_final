<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::truncate();

        // Admin user
        User::create([
            'userName' => 'Admin',
            'email' => 'admin@example.com',
            'password' => bcrypt('password'),
            'isAdmin' => true,
            'isFarmer' => false,
            'phoneNumber' => '0123456789',
            'email_verified_at' => now(),
        ]);

        // Seller / Farmer user
        User::create([
            'userName' => 'Seller',
            'email' => 'seller@example.com',
            'password' => bcrypt('password'),
            'isAdmin' => false,
            'isFarmer' => true,
            'phoneNumber' => '0123456788',
            'email_verified_at' => now(),
        ]);

        // Normal users (not admin and not seller)
        User::factory(15)->create([
            'isAdmin' => false,
            'isFarmer' => false,
        ]);

        // Random farmers
        User::factory(5)->create([
            'isAdmin' => false,
            'isFarmer' => true,
        ]);
    }
}
