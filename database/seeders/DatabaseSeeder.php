<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;


class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Buat Akun Admin
        User::create([
            'name' => 'Admin Aceng',
            'email' => 'admin@gmail.com',
            'password' => Hash::make('password123'),
            'role' => 'admin',
            'no_telp' => '081234567890',
        ]);

        // 2. Buat Akun Teknisi
        User::create([
            'name' => 'Teknisi Fatur',
            'email' => 'teknisi1@gmail.com',
            'password' => Hash::make('password123'),
            'role' => 'teknisi',
            'no_telp' => '081298765432',
        ]);
    

        // 2. Buat Akun Teknisi
        User::create([
            'name' => 'Teknisi Rizal',
            'email' => 'teknisi2@gmail.com',
            'password' => Hash::make('password123'),
            'role' => 'teknisi',
            'no_telp' => '081298765432',
        ]);
    }
}