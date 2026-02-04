<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create default admin if not exists
        User::firstOrCreate(
            ['email' => 'admin@smkn2.sch.id'],
            [
                'name' => 'Administrator',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'type' => 'guru',
                'is_approved' => true,
                'approved_at' => now(),
                'email_verified_at' => now(),
            ]
        );

        // Create sample guru (pending approval)
        User::firstOrCreate(
            ['email' => 'guru@smkn2.sch.id'],
            [
                'name' => 'Guru BK',
                'password' => Hash::make('password'),
                'role' => 'users',
                'type' => 'guru',
                'is_approved' => false, // Pending approval
                'email_verified_at' => now(),
            ]
        );

        // Create sample siswa
        User::firstOrCreate(
            ['email' => 'siswa@smkn2.sch.id'],
            [
                'name' => 'Siswa Test',
                'password' => Hash::make('password'),
                'role' => 'users',
                'type' => 'anonim',
                'is_approved' => true,
                'approved_at' => now(),
                'email_verified_at' => now(),
            ]
        );

        $this->command->info('✅ Admin and sample users created successfully!');
        $this->command->info('📧 Admin: admin@smkn2.sch.id / password');
        $this->command->info('📧 Guru (Pending): guru@smkn2.sch.id / password');
        $this->command->info('📧 Siswa: siswa@smkn2.sch.id / password');
    }
}
