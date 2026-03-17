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
            'userNameTelegram' => '@admin_farmpoint',
        ]);

        // Seller / Farmer user
        User::create([
            'userName' => 'Seller',
            'email' => null,
            'password' => null,
            'isAdmin' => false,
            'isFarmer' => true,
            'phoneNumber' => '0123456788',
            'userNameTelegram' => '@seller_farmpoint',
        ]);

        User::create([
            'userName' => 'User',
            'email' => 'user@example.com',
            'password' => bcrypt('password'),
            'isAdmin' => false,
            'isFarmer' => false,
            'phoneNumber' => '0123456788',
            'userNameTelegram' => null,
        ]);

        // Normal users (not admin and not seller)
        User::factory(2)->create([
            'isAdmin' => false,
            'isFarmer' => false,
        ]);

        // Random farmers
        User::factory(2)->create([
            'email' => null,
            'password' => null,
            'isAdmin' => false,
            'isFarmer' => true,
            'phoneNumber' => null,
        ]);
    }
}
