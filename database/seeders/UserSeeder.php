<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create a creator account
        User::create([
            'name' => 'John Creator',
            'email' => 'creator@example.com',
            'password' => Hash::make('password123'),
            'role' => 'creator',
        ]);

        // Create a customer account
        User::create([
            'name' => 'Jane Customer',
            'email' => 'customer@example.com',
            'password' => Hash::make('password123'),
            'role' => 'customer',
        ]);
    }
}
