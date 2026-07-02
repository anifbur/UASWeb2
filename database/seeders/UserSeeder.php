<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Admin utama
        User::create([
            'name'      => 'Administrator',
            'email'     => 'admin@inventaris.com',
            'password'  => Hash::make('password'),
            'role'      => 'admin',
            'phone'     => '081234567890',
            'address'   => 'Jl. Pusat No. 1, Jakarta',
            'is_active' => true,
        ]);

        // Petugas 1
        User::create([
            'name'      => 'Budi Santoso',
            'email'     => 'budi@inventaris.com',
            'password'  => Hash::make('password'),
            'role'      => 'petugas',
            'phone'     => '082345678901',
            'address'   => 'Jl. Merdeka No. 5, Bandung',
            'is_active' => true,
        ]);

        // Petugas 2
        User::create([
            'name'      => 'Sari Dewi',
            'email'     => 'sari@inventaris.com',
            'password'  => Hash::make('password'),
            'role'      => 'petugas',
            'phone'     => '083456789012',
            'address'   => 'Jl. Sudirman No. 10, Surabaya',
            'is_active' => true,
        ]);

        // Petugas nonaktif (contoh)
        User::create([
            'name'      => 'Andi Wijaya',
            'email'     => 'andi@inventaris.com',
            'password'  => Hash::make('password'),
            'role'      => 'petugas',
            'phone'     => '084567890123',
            'is_active' => false,
        ]);
    }
}