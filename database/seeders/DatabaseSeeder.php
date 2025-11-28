<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Create Admin User
        User::create([
            'name' => 'Admin User',
            'email' => 'admin@example.com',
            'role' => 'admin',
            'password' => Hash::make('123456789'),
        ]);

        // 2. Create Client User
        User::create([
            'name' => 'Client User',
            'email' => 'client@example.com',
            'role' => 'client',
            'password' => Hash::make('123456789'),
        ]);

        // 3. Call the Blog Seeder (This adds the posts)
        $this->call(BlogSeeder::class);
    }
}