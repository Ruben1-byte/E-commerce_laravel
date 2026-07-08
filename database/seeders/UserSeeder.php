<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Kolom 'password' otomatis di-hash oleh cast 'hashed' pada model User,
        // sehingga cukup diisi teks biasa di sini.
        User::updateOrCreate(
            ['email' => 'admin@techvault.test'],
            [
                'name' => 'Administrator TechVault',
                'password' => 'password',
                'role' => 'admin',
                'email_verified_at' => now(),
            ]
        );

        $customers = [
            ['name' => 'Budi Santoso', 'email' => 'customer@techvault.test'],
            ['name' => 'Siti Rahmawati', 'email' => 'siti@techvault.test'],
            ['name' => 'Andi Wijaya', 'email' => 'andi@techvault.test'],
        ];

        foreach ($customers as $customer) {
            User::updateOrCreate(
                ['email' => $customer['email']],
                [
                    'name' => $customer['name'],
                    'password' => 'password',
                    'role' => 'customer',
                    'email_verified_at' => now(),
                ]
            );
        }
    }
}