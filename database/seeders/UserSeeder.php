<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Create admin user
        User::create([
            'name' => 'Admin User',
            'email' => '12345678@s.ubaguio.edu',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'email_verified_at' => now(),
            'is_verified' => true,
            'contact_number' => '09123456789',
            'department' => 'IT Department',
        ]);

        // Create manager user
        User::create([
            'name' => 'Manager User',
            'email' => '87654321@t.ubaguio.edu',
            'password' => Hash::make('password'),
            'role' => 'manager',
            'email_verified_at' => now(),
            'is_verified' => true,
            'contact_number' => '09876543210',
            'department' => 'Physical Education Office',
        ]);

        // Note: Regular users don't need accounts - they can reserve equipment without logging in
        // Only admin and manager users are created here
    }
}
