<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Remove any existing staff accounts to avoid duplicates
        $emails = ['11111111@t.ubaguio.edu', '99999999@t.ubaguio.edu'];
        User::whereIn('email', $emails)->delete();

        // Admin
        User::create([
            'name' => 'Admin User',
            'email' => '11111111@t.ubaguio.edu',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'email_verified_at' => now(),
            'is_verified' => true,
            'contact_number' => '09123456789',
            'department' => 'IT Department',
        ]);

        // Manager
        User::create([
            'name' => 'Manager User',
            'email' => '99999999@t.ubaguio.edu',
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
