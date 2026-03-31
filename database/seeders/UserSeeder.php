<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Pastikan nama model User sesuai (App\Models\User)
        User::create([
            'Username' => 'admin',
            'Password' => Hash::make('admin123'),
            'Email' => 'admin@gmail.com',
            'NamaLengkap' => 'Administrator Perpustakaan',
            'Alamat' => 'Kantor Pusat',
            'role' => 'administrator'
        ]);
    }
}