<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Akun penjual / pemilik toko (admin)
        User::create([
            'name'     => 'Syakhira Admin',
            'email'    => 'admin@kyracharm.com',
            'password' => 'password',
            'role'     => 'admin',
            'no_hp'    => '085861040874',
        ]);

        // Akun pembeli toko (user biasa)
        User::create([
            'name'     => 'Pelanggan Kyra',
            'email'    => 'pembeli@kyracharm.com',
            'password' => 'password',
            'role'     => 'user',
        ]);
    }
}
