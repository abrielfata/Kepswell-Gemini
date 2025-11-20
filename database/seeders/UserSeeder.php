<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Manager
        User::create([
            'name' => 'Manager Utama',
            'email' => 'manager@kepswell.com',
            'password' => Hash::make('password'),
            'role' => 'MANAGER',
        ]);

        // 3 Host
        User::create([
            'name' => 'Host Alice',
            'email' => 'alice@kepswell.com',
            'password' => Hash::make('password'),
            'role' => 'HOST',
        ]);

        User::create([
            'name' => 'Host Bob',
            'email' => 'bob@kepswell.com',
            'password' => Hash::make('password'),
            'role' => 'HOST',
        ]);

        User::create([
            'name' => 'Host Charlie',
            'email' => 'charlie@kepswell.com',
            'password' => Hash::make('password'),
            'role' => 'HOST',
        ]);
    }
}