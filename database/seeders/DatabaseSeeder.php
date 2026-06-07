<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        $this->call(RoleAndUserSeeder::class);
        $this->call(TourSeeder::class);
        $this->call(ReviewSeeder::class);
        $this->call(FaqSeeder::class);
        $this->call(ContactSeeder::class);
        $this->call(HeroSliderSeeder::class);
    }
}
