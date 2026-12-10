<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Seed at least 1 admin account and 2 peserta accounts.
     */
    public function run(): void
    {
        $accounts = [
            [
                'name' => 'Admin Pengelola',
                'email' => 'admin@limbah.test',
                'role' => User::ROLE_ADMIN,
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
            ],
            [
                'name' => 'Peserta Satu',
                'email' => 'peserta@limbah.test',
                'role' => User::ROLE_PESERTA,
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
            ],
            [
                'name' => 'Peserta Dua',
                'email' => 'peserta2@limbah.test',
                'role' => User::ROLE_PESERTA,
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
            ],
        ];

        foreach ($accounts as $account) {
            User::updateOrCreate(
                ['email' => $account['email']],
                $account
            );
        }
    }
}
