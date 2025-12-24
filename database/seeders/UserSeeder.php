<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'it1@test.com'],
            [
                'name' => 'IT Support 1',
                'password' => Hash::make('password123'),
                'role' => 'it_support',
            ]
        );

        User::updateOrCreate(
            ['email' => 'it2@test.com'],
            [
                'name' => 'IT Support 2',
                'password' => Hash::make('password123'),
                'role' => 'it_support',
            ]
        );

        User::updateOrCreate(
            ['email' => 'employee1@test.com'],
            [
                'name' => 'Employee 1',
                'password' => Hash::make('password123'),
                'role' => 'employee',
            ]
        );

        User::updateOrCreate(
            ['email' => 'employee2@test.com'],
            [
                'name' => 'Employee 2',
                'password' => Hash::make('password123'),
                'role' => 'employee',
            ]
        );
    }
}
