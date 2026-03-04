<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create test user
        User::create([
            'name' => 'Admin User',
            'email' => 'test@example.com',
            'password' => Hash::make('password'),
        ]);

        // Create additional test users
        User::create([
            'name' => 'John Manager',
            'email' => 'john@example.com',
            'password' => Hash::make('password'),
        ]);

        User::create([
            'name' => 'Jane Employee',
            'email' => 'jane@example.com',
            'password' => Hash::make('password'),
        ]);

        // Call seeders in order
        $this->call([
            RoleSeeder::class,
        ]);
    }
}
