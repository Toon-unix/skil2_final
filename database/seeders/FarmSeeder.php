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

        // Make 15 farms, assign a random farmer
        Farm::factory(15)->make()->each(function ($farm) use ($farmers) {
            $farm->userId = $farmers->random()->userId; // ✅ use userId from users table
            $farm->save();
        });
    }
}
