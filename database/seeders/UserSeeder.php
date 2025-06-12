<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Kosongkan tabel sebelum mengisi untuk menghindari duplikasi saat seeding ulang
        DB::table('users')->truncate();

        // --- Buat User Default untuk Setiap Peran ---

        // User dengan peran Partner
        User::create([
            'name' => 'Mitra Tani Sejahtera',
            'email' => 'partner@poktani.com',
            'phone_number' => '081211110001',
            'password' => Hash::make('password'),
            'role' => User::ROLE_PARTNER,
            'address' => 'Jl. Kemitraan No. 1, Jakarta',
            'email_verified_at' => now(),
        ]);

        // User dengan peran Admin (Koordinator)
        User::create([
            'name' => 'Budi Koordinator',
            'email' => 'admin@poktani.com',
            'phone_number' => '081211110002',
            'password' => Hash::make('password'),
            'role' => User::ROLE_ADMIN,
            'address' => 'Jl. Koordinasi No. 2, Bandung',
            'email_verified_at' => now(),
        ]);

        // User dengan peran Farmer (Petani)
        User::create([
            'name' => 'Asep Petani',
            'email' => 'farmer@poktani.com',
            'phone_number' => '081211110003',
            'password' => Hash::make('password'),
            'role' => User::ROLE_FARMER,
            'address' => 'Desa Sukatani, Blok A No. 3, Subang',
            'email_verified_at' => now(),
        ]);
        
        // --- Buat Beberapa User Farmer Tambahan ---
        User::create([
            'name' => 'Dewi Lestari',
            'email' => 'dewi.lestari@example.com',
            'phone_number' => '081322334455',
            'password' => Hash::make('password'),
            'role' => User::ROLE_FARMER,
            'address' => 'Dusun Mekar, Desa Maju, Garut',
            'email_verified_at' => now(),
        ]);
        
        User::create([
            'name' => 'Agus Subagja',
            'phone_number' => '087788990011',
            'password' => Hash::make('password'),
            'role' => User::ROLE_FARMER,
            'address' => 'Kampung Sawah, Desa Indah, Cianjur',
            'email_verified_at' => now(),
        ]);
    }
}
