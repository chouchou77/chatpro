<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $admins = [
            [
                'fullname' => 'khalfaoui chiheb eddine',
                'email' => 'khalfaoui@example.com',
                'password' => Hash::make('password123'),
                'role_id' => 2, // admin role
                'status' => 'active',
            ],
            [
                'fullname' => 'cheriet med elhadi',
                'email' => 'cheriet@example.com',
                'password' => Hash::make('password123'),
                'role_id' => 2,
                'status' => 'active',
            ],
            [
                'fullname' => 'bouanani mouad',
                'email' => 'bouanani@example.com',
                'password' => Hash::make('password123'),
                'role_id' => 2,
                'status' => 'active',
            ],
            [
                'fullname' => 'meksen yahya',
                'email' => 'meksen@example.com',
                'password' => Hash::make('password123'),
                'role_id' => 2,
                'status' => 'active',
            ],
        ];

        foreach ($admins as $admin) {
            User::firstOrCreate(
                ['email' => $admin['email']],
                $admin
            );
        }
    }
}
