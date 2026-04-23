<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Buat admin
        User::create([
            'name' => 'Admin SIMANTAN',
            'email' => 'admin@simantan.id',
            'password' => bcrypt('admin123'),
            'phone' => '081234567890',
            'role' => 'admin',
            'alamat' => 'Kantor Gapoktan Fadhilah',
        ]);

        // Buat petani contoh
        User::create([
            'name' => 'Budi Santoso',
            'email' => 'budi@email.com',
            'password' => bcrypt('petani123'),
            'phone' => '081234567891',
            'role' => 'petani',
            'alamat' => 'Desa Randusari RT 01 RW 01',
        ]);
    }
}