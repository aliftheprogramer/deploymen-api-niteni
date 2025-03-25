<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run()
    {
        // Clear existing users 
        User::truncate();

        $users = [
            [
                'name' => 'Farmer John',
                'phone_number' => '081234567890',
                'role' => 'farmer',
                'password' => Hash::make('password123'),
            ],
            [
                'name' => 'Farmer Jane',
                'phone_number' => '082345678901',
                'role' => 'farmer',
                'password' => Hash::make('password123'),
            ],
            [
                'name' => 'Coordinator Budi',
                'phone_number' => '083456789012',
                'role' => 'coordinator',
                'password' => Hash::make('password123'),
            ],
            [
                'name' => 'Partner Agro Corp',
                'phone_number' => '084567890123',
                'role' => 'partner',
                'password' => Hash::make('password123'),
            ]
        ];

        foreach ($users as $user) {
            User::create($user);
        }
    }
}
