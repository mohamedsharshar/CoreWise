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
        $company = \App\Models\Company::first();
        
        if (!$company) {
            $this->command->warn('⚠️  لا توجد شركة. سيتم إنشاء المستخدم بدون شركة.');
        }

        $hrUser = User::firstOrCreate(
            ['email' => 'hr@hrgenie.com'],
            [
                'name' => 'HR Manager',
                'username' => 'hr_manager',
                'password' => Hash::make('password'),
                'company_id' => $company ? $company->id : null,
                'role' => 'hr',
                'email_verified_at' => now(),
            ]
        );

        // Assign HR role
        if (!$hrUser->hasRole('hr')) {
            $hrUser->assignRole('hr');
        }

        $this->command->info('✅ HR User created successfully!');
        $this->command->info('   Email: hr@hrgenie.com');
        $this->command->info('   Password: password');
    }
}
