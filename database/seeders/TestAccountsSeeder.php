<?php

namespace Database\Seeders;

use App\Models\Module1\Customer;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class TestAccountsSeeder extends Seeder
{
    public function run(): void
    {
        $accounts = [
            [
                'username'      => 'admin',
                'email'         => 'admin@ktm.com',
                'password_hash' => Hash::make('password123'),
                'role'          => 'admin',
                'status'        => 'active',
            ],
            [
                'username'      => 'vendor01',
                'email'         => 'vendor@ktm.com',
                'password_hash' => Hash::make('password123'),
                'role'          => 'vendor',
                'status'        => 'active',
            ],
            [
                'username'      => 'reviewer01',
                'email'         => 'reviewer@ktm.com',
                'password_hash' => Hash::make('password123'),
                'role'          => 'reviewer',
                'status'        => 'active',
            ],
            [
                'username'      => 'finance01',
                'email'         => 'finance@ktm.com',
                'password_hash' => Hash::make('password123'),
                'role'          => 'finance',
                'status'        => 'active',
            ],
            [
                'username'      => 'management01',
                'email'         => 'management@ktm.com',
                'password_hash' => Hash::make('password123'),
                'role'          => 'management',
                'status'        => 'active',
            ],
        ];

        foreach ($accounts as $account) {
            Customer::updateOrCreate(
                ['email' => $account['email']],
                $account
            );
        }

        $this->command->info('Test accounts seeded: admin, vendor01, reviewer01, finance01, management01');
    }
}
