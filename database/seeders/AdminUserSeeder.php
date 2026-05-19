<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    public function run()
    {
        User::create([
            'name' => 'Admin Cafe',
            'email' => 'admin@cafedelight.com',
            'password' => Hash::make('password123'),
            'is_admin' => 1,
        ]);
        
        User::create([
            'name' => 'User Biasa',
            'email' => 'user@cafedelight.com',
            'password' => Hash::make('password123'),
            'is_admin' => 0,
        ]);
    }
}