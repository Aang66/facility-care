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
        // Seed locations first
        $this->call(LocationSeeder::class);

        // Create default admin
        User::create([
            'name' => 'Administrator',
            'email' => 'admin@facilitycare.test',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        // Create default petugas
        User::create([
            'name' => 'Petugas Maintenance',
            'email' => 'petugas@facilitycare.test',
            'password' => Hash::make('password'),
            'role' => 'petugas',
        ]);

        // Create default user
        User::create([
            'name' => 'User Biasa',
            'email' => 'user@facilitycare.test',
            'password' => Hash::make('password'),
            'role' => 'user',
        ]);
    }
}
