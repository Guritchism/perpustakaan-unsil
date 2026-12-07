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
        // Seed default admin user for Filament
        if (!User::where('email', 'admin@unsil.ac.id')->exists()) {
            User::factory()->create([
                'name' => 'Admin Perpustakaan',
                'email' => 'admin@unsil.ac.id',
                'username' => 'admin',
                'role' => \App\Enums\UserRole::ADMINISTRATOR->value,
                'password' => bcrypt('password'), // default password
            ]);
        }

        $this->call([
            WebsiteSettingSeeder::class,
            HeroSeeder::class,
            QuickServiceSeeder::class,
            BookCategorySeeder::class,
            BookRecommendationSeeder::class,
            NewsSeeder::class,
            EventCategorySeeder::class,
            EventSeeder::class,
            TerasUnsilSeeder::class,
            FacilitySeeder::class,
            FeaturedActionSeeder::class,
        ]);
    }
}
