<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    { 
        //creamos un usuario administrador por defecto
        User::create([
            'name' => 'Administrador Sistema',
            'email' => 'admin@admin.com',
            'password' => Hash::make('admin'),
            'is_admin' => true,
            'phone' => '1234567890',
            'professional_url' => 'https://www.linkedin.com/in/testuser',
            'photo_path' => 'https://okdiario.com/img/2021/07/09/asi-se-reproducen-las-tortugas-terrestres-y-marinas.jpg',
        ]);
    }
}
