<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    /**
     * Crea el administrador con los datos del .env
     */
    public function run(): void
    {
        User::create([
            'name'     => env('ADMIN_NAME'),
            'email'    => env('ADMIN_EMAIL'),
            'password' => Hash::make(env('ADMIN_PASSWORD')),
            'role'     => 'admin',
        ]);
    }
}