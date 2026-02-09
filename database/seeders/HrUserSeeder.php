<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class HrUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create HR User
        $hrUser = User::create([
            'name' => 'HR Manager',
            'username' => 'hr_manager',
            'email' => 'hr@hrgenie.com',
            'password' => Hash::make('password'),
            'role' => 'hr',
            'email_verified_at' => now(),
        ]);

        // Assign HR role
        $hrUser->assignRole('hr');

        $this->command->info('✅ HR User created successfully!');
        $this->command->info('Email: hr@hrgenie.com');
        $this->command->info('Username: hr_manager');
        $this->command->info('Password: password');
    }
}
