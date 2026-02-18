<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'Admin',
            'email' => 'admin@cabai.id',
            'password' => Hash::make('admin123'),
            'role' => 'ADMIN',
            'status' => 'ACTIVE',
        ]);
        
        User::create([
            'name' => 'Petani Demo',
            'email' => 'petani@cabai.id',
            'password' => Hash::make('petani123'),
            'role' => 'USER',
            'status' => 'ACTIVE',
        ]);
    }
}
