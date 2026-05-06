<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Role;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $roles = [
            [
                "id" => 1,
                "name" => "pending",
            ],
            [
                "id" => 2,
                "name" => "admin",
            ],
            [
                "id" => 3,
                "name" => "1year",
            ],
            [
                "id" => 4,
                "name" => "2years",
            ],
            [
                "id" => 5,
                "name" => "3years",
            ],
            [
                "id" => 6,
                "name" => "teacher",
            ],
            [
                "id" => 7,
                "name" => "graduated",
            ],
        ];
        foreach ($roles as $role) {
            Role::create($role);
        }
    }
}
