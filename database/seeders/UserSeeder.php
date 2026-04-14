<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'Admin',
            'email' => 'adminKasir@gmail.com',
            'password' => Hash::make('adminkasir123'),
            'role' => 'admin'
        ]);

        User::create([
            'name' => 'Kasir',
            'email' => 'kasirStaff@gmail.com',
            'password' => Hash::make('staffkasir321'),
            'role' => 'kasir'
        ]);
    }
}