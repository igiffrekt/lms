<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // \App\Models\User::factory(10)->create();

        // \App\Models\User::factory()->create([
        //     'name' => 'Test User',
        //     'email' => 'test@example.com',
        // ]);

        // License-Credit Foundation: Seed predefined user groups and license types
        // Only run if tables are empty to avoid duplicates
        if (\App\Models\UserGroup::count() === 0) {
            $this->call(UserGroupSeeder::class);
        }

        if (\App\Models\LicenseType::count() === 0) {
            $this->call(LicenseTypeSeeder::class);
        }

        // Note: Demo courses can be seeded separately with:
        // php artisan db:seed --class=DemoCourseSeeder
    }
}
