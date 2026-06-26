<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Admin (Club Owner)
        User::create([
            'name' => 'Club Owner',
            'email' => 'admin@gmail.com', // Laravel me dynamic login validation ke liye unique text/email formats easy rehte hain
            'password' => Hash::make('1234'),
            'role' => 'admin'
        ]);

        // 2. Player 1
        User::create([
            'name' => 'Rahul Sharma',
            'email' => 'rahul@gmail.com',
            'password' => Hash::make('password'),
            'role' => 'player'
        ]);

        // 3. Player 2 (Aapka account)
        User::create([
            'name' => 'Het Yadav',
            'email' => 'het@gmail.com',
            'password' => Hash::make('het123'),
            'role' => 'player'
        ]);
    }
}