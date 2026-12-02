<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // Hanya membuat 1 akun Admin Utama
        User::updateOrCreate(
            ['email' => 'admin@gmail.com'], // Cek berdasarkan email ini
            [
                'name' => 'Admin',
                'email' =>'admin@gmail.com',
                'password' => Hash::make('admin12345'),
                 // Ganti 'password' dengan password yang Anda inginkan
            ]
        );
    }
}