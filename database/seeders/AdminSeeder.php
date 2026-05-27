<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::create([
            'nama' => 'Administrator',        // Username
            'email' => 'admin@aurarevra.com', // Email
            'password' => Hash::make('aurarevra123'), // Password di-hash otomatis
            'role' => 'admin',                // Role sebagai admin
        ]);
    }
}