<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name'              => 'Admin',
            'email'             => 'admin@app.com',
            'password'          => bcrypt('password'),
            'role'              => 'admin',
            'email_verified_at' => now(),
        ]);

        User::create([
            'name'              => 'Manager',
            'email'             => 'manager@app.com',
            'password'          => bcrypt('password'),
            'role'              => 'manager',
            'email_verified_at' => now(),
        ]);

        User::create([
            'name'              => 'User',
            'email'             => 'user@app.com',
            'password'          => bcrypt('password'),
            'role'              => 'user',
            'email_verified_at' => now(),
        ]);
    }
}