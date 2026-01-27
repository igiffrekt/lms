<?php

namespace Database\Seeders;

use App\Models\UserGroup;
use Illuminate\Database\Seeder;

/**
 * UserGroupSeeder
 *
 * Seeds the 7 predefined user groups (FEL-01 to FEL-07) required by the system.
 * This seeder is idempotent - can be run multiple times without creating duplicates.
 */
class UserGroupSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $userGroups = [
            [
                'name' => 'Edző',
                'slug' => 'edzo',
                'description' => 'Képzett sportedzők csoportja',
                'is_free' => false,
                'requires_payment' => false,
                'is_active' => true,
                'sort_order' => 1,
            ],
            [
                'name' => 'Játékvezetők',
                'slug' => 'jatekvezetok',
                'description' => 'Játékvezetői tevékenységet végzők csoportja',
                'is_free' => false,
                'requires_payment' => false,
                'is_active' => true,
                'sort_order' => 2,
            ],
            [
                'name' => 'Játékvezetők-ellenőr',
                'slug' => 'jatekvezetok-ellenor',
                'description' => 'Játékvezetői ellenőrök csoportja',
                'is_free' => false,
                'requires_payment' => false,
                'is_active' => true,
                'sort_order' => 3,
            ],
            [
                'name' => 'Versenybírók',
                'slug' => 'versenybirok',
                'description' => 'Versenybirói tevékenységet végzők csoportja',
                'is_free' => false,
                'requires_payment' => false,
                'is_active' => true,
                'sort_order' => 4,
            ],
            [
                'name' => 'Belső sportszakember',
                'slug' => 'belso-sportszakember',
                'description' => 'Belső sportszakemberek csoportja (FEL-05)',
                'is_free' => true,
                'requires_payment' => false,
                'is_active' => true,
                'sort_order' => 5,
            ],
            [
                'name' => 'Külső sportszakember',
                'slug' => 'kulso-sportszakember',
                'description' => 'Külső sportszakemberek csoportja (FEL-06)',
                'is_free' => false,
                'requires_payment' => true,
                'is_active' => true,
                'sort_order' => 6,
            ],
            [
                'name' => 'Admin',
                'slug' => 'admin',
                'description' => 'Rendszeradminisztrátorok csoportja (FEL-07)',
                'is_free' => true,
                'requires_payment' => false,
                'is_active' => true,
                'sort_order' => 7,
            ],
        ];

        foreach ($userGroups as $group) {
            UserGroup::updateOrCreate(
                ['slug' => $group['slug']], // Key to check for existing record
                $group // Data to create or update
            );
        }

        $this->command->info('User groups seeded successfully.');
    }
}
