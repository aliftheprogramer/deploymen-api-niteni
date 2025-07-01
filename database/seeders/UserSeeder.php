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
        // PERBAIKAN: Menggunakan perintah TRUNCATE yang kompatibel dengan PostgreSQL
        // untuk mengosongkan tabel dan semua tabel yang bergantung padanya.
        DB::statement('TRUNCATE TABLE users RESTART IDENTITY CASCADE');

        User::create([
            'name' => 'Mitra Tani Sejahtera', 'email' => 'partner@poktani.com', 'phone_number' => '081100000001',
            'password' => Hash::make('password'), 'role' => User::ROLE_PARTNER, 'address' => 'Jl. Kemitraan No. 1, Jakarta',
        ]);
        User::create([
            'name' => 'Budi Koordinator', 'email' => 'admin@poktani.com', 'phone_number' => '081100000002',
            'password' => Hash::make('password'), 'role' => User::ROLE_ADMIN, 'address' => 'Jl. Koordinasi No. 2, Bandung',
        ]);
        User::create([
            'name' => 'Asep Petani', 'email' => 'farmer@poktani.com', 'phone_number' => '081100000003',
            'password' => Hash::make('password'), 'role' => User::ROLE_FARMER, 'address' => 'Desa Sukatani, Blok A No. 3, Subang',
        ]);
        User::create([
            'name' => 'Dewi Lestari', 'email' => 'dewi.lestari@example.com', 'phone_number' => '081322334455',
            'password' => Hash::make('password'), 'role' => User::ROLE_FARMER, 'address' => 'Dusun Mekar, Desa Maju, Garut',
        ]);
        User::create([
            'name' => 'Agus Subagja', 'phone_number' => '087788990011', 'password' => Hash::make('password'),
            'role' => User::ROLE_FARMER, 'address' => 'Kampung Sawah, Desa Indah, Cianjur',
        ]);
    }
}