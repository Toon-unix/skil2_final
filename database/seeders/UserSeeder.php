<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::query()->delete();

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

        User::create([
            'userName' => 'Buyer One',
            'email' => 'buyer1@example.com',
            'password' => bcrypt('password'),
            'isAdmin' => false,
            'isFarmer' => false,
            'phoneNumber' => '0123456701',
            'userNameTelegram' => null,
        ]);

        User::create([
            'userName' => 'Buyer Two',
            'email' => 'buyer2@example.com',
            'password' => bcrypt('password'),
            'isAdmin' => false,
            'isFarmer' => false,
            'phoneNumber' => '0123456702',
            'userNameTelegram' => null,
        ]);

        User::create([
            'userName' => 'Farmer One',
            'email' => null,
            'password' => null,
            'isAdmin' => false,
            'isFarmer' => true,
            'phoneNumber' => null,
            'userNameTelegram' => '@farmer_one',
        ]);

        User::create([
            'userName' => 'Farmer Two',
            'email' => null,
            'password' => null,
            'isAdmin' => false,
            'isFarmer' => true,
            'phoneNumber' => null,
            'userNameTelegram' => '@farmer_two',
        ]);
    }
}
