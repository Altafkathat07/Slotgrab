<?php

namespace Database\Seeders;

use App\Models\User;
use Hash;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DemoUsersSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {

        User::create([
            'name' => 'Admin',
            'email' => 'admin@gmail.com',
            'password' => Hash::make('12345678'),
            'role' => 'admin',
        ]);
        User::create([
            'name' => 'Normal User',
            'email' => 'customer@example.com',
            'password' => Hash::make('password123'),
            'role' => 'customer',
            'status' => 'approved',
        ]);

        // ✅ Business User (Pending)
        User::create([
            'name' => 'Demo Business',
            'email' => 'business@example.com',
            'password' => Hash::make('password123'),
            'role' => 'business',
            'status' => 'pending',
        ]);
    }
}
