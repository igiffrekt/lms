<?php

namespace Database\Seeders;

use App\Models\LicenseType;
use Illuminate\Database\Seeder;

/**
 * LicenseTypeSeeder
 *
 * Seeds common license types for the license-credit system.
 * This seeder is idempotent - can be run multiple times without creating duplicates.
 */
class LicenseTypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $licenseTypes = [
            [
                'name' => 'Edző licenc',
                'slug' => 'edzo-licenc',
                'description' => 'Alapvető edzői tevékenységhez szükséges licenc',
                'credit_points_required' => 20,
                'renewal_period_months' => 12,
                'is_active' => true,
                'sort_order' => 1,
            ],
            [
                'name' => 'Kapusedző licenc',
                'slug' => 'kapusedzo-licenc',
                'description' => 'Kapusok képzéséhez szükséges speciális licenc',
                'credit_points_required' => 15,
                'renewal_period_months' => 12,
                'is_active' => true,
                'sort_order' => 2,
            ],
            [
                'name' => 'Játékvezetői licenc',
                'slug' => 'jatekvezetoi-licenc',
                'description' => 'Játékvezetői tevékenységhez szükséges licenc',
                'credit_points_required' => 25,
                'renewal_period_months' => 12,
                'is_active' => true,
                'sort_order' => 3,
            ],
            [
                'name' => 'Versenybirói licenc',
                'slug' => 'versenybiroi-licenc',
                'description' => 'Versenybirói tevékenységhez szükséges licenc',
                'credit_points_required' => 15,
                'renewal_period_months' => 12,
                'is_active' => true,
                'sort_order' => 4,
            ],
        ];

        foreach ($licenseTypes as $type) {
            LicenseType::updateOrCreate(
                ['slug' => $type['slug']], // Key to check for existing record
                $type // Data to create or update
            );
        }

        $this->command->info('License types seeded successfully.');
    }
}
