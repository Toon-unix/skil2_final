<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Farm;
use App\Models\User;

class FarmSeeder extends Seeder
{
    public function run(): void
    {
        $farmers = User::where('isFarmer', true)->get();

        if ($farmers->isEmpty()) {
            $this->command->info('No users with isFarmer = true found. Farms not created.');
            return;
        }

        Farm::query()->delete();

        for ($i = 1; $i <= 15; $i++) {
            Farm::create([
                'name' => 'Farm ' . $i,
                'description' => 'Seeded farm #' . $i,
                'userId' => $farmers->random()->userId,
                'image' => '/storage/pictures/farm.jpg',
            ]);
        }
    }
}
