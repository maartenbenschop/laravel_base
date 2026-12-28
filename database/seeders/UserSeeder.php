<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeder.
     */
    public function run(): void
    {
        // Create Admin User
        User::create([
            'name' => 'Admin User',
            'email' => 'admin@example.com',
            'password' => Hash::make('password'),
            'two_factor_email_code' => '123456',
            'two_factor_email_expires_at' => now()->addHour(),
        ])->assignRole('admin');

        // Create Manager User
        User::create([
            'name' => 'Manager User',
            'email' => 'manager@example.com',
            'password' => Hash::make('password'),
            'two_factor_email_code' => '123456',
            'two_factor_email_expires_at' => now()->addHour(),
        ])->assignRole('manager');

        // Create Standard Users
        for ($i = 1; $i <= 3; $i++) {
            User::create([
                'name' => "Standard User $i",
                'email' => "user$i@example.com",
                'password' => Hash::make('password'),
                'two_factor_email_code' => '123456',
                'two_factor_email_expires_at' => now()->addHour(),
            ])->assignRole('user');
        }

        $this->command->info('Users seeded successfully!');
    }
}
