<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        // Admin account
        User::firstOrCreate(
            ['email' => 'admin@tokohp.com'],
            [
                'name' => 'Admin Toko HP',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '081234567890',
                'address' => 'Jl. Sudirman No. 1, Jakarta Pusat',
                'email_verified_at' => now(),
            ]
        );

        // Sample buyer accounts
        User::firstOrCreate(
            ['email' => 'buyer@tokohp.com'],
            [
                'name' => 'Budi Santoso',
                'password' => Hash::make('password'),
                'role' => 'buyer',
                'phone' => '082345678901',
                'address' => 'Jl. Gatot Subroto No. 10, Jakarta Selatan',
                'email_verified_at' => now(),
            ]
        );

        // Extra buyers via factory
        User::factory()->buyer()->count(5)->create();
    }
}
