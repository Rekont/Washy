<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Akun Admin
        User::create([
            'name' => 'Admin Laundry',
            'email' => 'admin@gmail.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        // 2. Akun Pelanggan VIP (Punya 1000 Poin untuk Tes Voucher)
        User::create([
            'name' => 'Budi VIP',
            'email' => 'budi@gmail.com',
            'password' => Hash::make('password'),
            'role' => 'customer',
            'is_member' => true,
            'points' => 1000, 
        ]);

        // 3. Akun Pelanggan Biasa
        User::create([
            'name' => 'Siti Regular',
            'email' => 'siti@gmail.com',
            'password' => Hash::make('password'),
            'role' => 'customer',
            'is_member' => false,
            'points' => 0,
        ]);
    }
}