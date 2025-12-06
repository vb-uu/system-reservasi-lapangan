<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        \App\Models\User::create([
            'name' => 'Admin',
            'email' => 'admin@example.com',
            'password' => bcrypt('password'),
            'is_admin' => true,
        ]);
        \App\Models\User::create([
            'name' => 'User Satu',
            'email' => 'user1@example.com',
            'password' => bcrypt('password'),
            'is_admin' => false,
        ]);
        \App\Models\User::create([
            'name' => 'User Dua',
            'email' => 'user2@example.com',
            'password' => bcrypt('password'),
            'is_admin' => false,
        ]);

        $this->call(FieldSeeder::class);
    }
}
