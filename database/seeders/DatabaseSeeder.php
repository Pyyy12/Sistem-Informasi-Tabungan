<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::create([
            'name' => 'Zulfan Lutfiansyah',
            'email' => 'zulfan@example.com',
            'password' => Hash::make('password123'),
        ]);
    }
}