<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

/**
 * Seeder for creating test users for UAT testing.
 *
 * Run with: php artisan db:seed --class=TestUsersSeeder
 *
 * Created users:
 * - Admin: admin@mksz.hu / Admin123!
 * - Student: diak@mksz.hu / Diak123!
 */
class TestUsersSeeder extends Seeder
{
    public function run(): void
    {
        // Create Admin user
        User::updateOrCreate(
            ['email' => 'admin@mksz.hu'],
            [
                'name' => 'MKSZ Admin',
                'password' => Hash::make('Admin123!'),
                'role' => 'admin',
                'email_verified_at' => now(),
                'status' => 1,
            ]
        );
        $this->command->info('✓ Admin user created: admin@mksz.hu / Admin123!');

        // Create Student user
        User::updateOrCreate(
            ['email' => 'diak@mksz.hu'],
            [
                'name' => 'Teszt Diák',
                'password' => Hash::make('Diak123!'),
                'role' => 'student',
                'email_verified_at' => now(),
                'status' => 1,
            ]
        );
        $this->command->info('✓ Student user created: diak@mksz.hu / Diak123!');

        // Create Instructor user (for course creation testing)
        User::updateOrCreate(
            ['email' => 'oktato@mksz.hu'],
            [
                'name' => 'Teszt Oktató',
                'password' => Hash::make('Oktato123!'),
                'role' => 'instructor',
                'email_verified_at' => now(),
                'status' => 1,
            ]
        );
        $this->command->info('✓ Instructor user created: oktato@mksz.hu / Oktato123!');

        $this->command->newLine();
        $this->command->info('=== TESZT FELHASZNÁLÓK ===');
        $this->command->table(
            ['Típus', 'Email', 'Jelszó'],
            [
                ['Admin', 'admin@mksz.hu', 'Admin123!'],
                ['Diák', 'diak@mksz.hu', 'Diak123!'],
                ['Oktató', 'oktato@mksz.hu', 'Oktato123!'],
            ]
        );
    }
}
