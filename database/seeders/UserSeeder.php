<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $accounts = [
            [
                'name' => 'Administrator Inventori',
                'email' => 'admin@inventori.test',
                'role' => User::ROLE_ADMIN,
            ],
            [
                'name' => 'Manajer Operasional',
                'email' => 'manajer@inventori.test',
                'role' => User::ROLE_MANAJER,
            ],
            [
                'name' => 'Staff Pemohon 1',
                'email' => 'staff@inventori.test',
                'role' => User::ROLE_STAFF,
            ],
            [
                'name' => 'Staff Pemohon 2',
                'email' => 'staff2@inventori.test',
                'role' => User::ROLE_STAFF,
            ],
        ];

        foreach ($accounts as $account) {
            User::updateOrCreate(
                ['email' => $account['email']],
                [
                    'name' => $account['name'],
                    'role' => $account['role'],
                    'password' => Hash::make('password'),
                    'email_verified_at' => now(),
                ],
            );
        }
    }
}
