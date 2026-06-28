<?php

namespace Database\Seeders;

use App\Models\Company;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $company = Company::first();

        if (! $company) {
            $this->command->warn('No company found. Users will be created without a company.');
        }

        // 1. Super Admin (System Owner)
        $superAdminUser = User::firstOrCreate(
            ['email' => 'superadmin@corewise.com'],
            [
                'name' => 'System Super Admin',
                'username' => 'superadmin',
                'password' => Hash::make('password'),
                'company_id' => null, // Super admin typically manages the system, not tied to one tenant
                'role' => 'super-admin',
                'email_verified_at' => now(),
            ]
        );

        if (! $superAdminUser->hasRole('super-admin')) {
            $superAdminUser->assignRole('super-admin');
        }

        // 2. Admin (Company Owner)
        $adminUser = User::firstOrCreate(
            ['email' => 'admin@corewise.com'],
            [
                'name' => 'Company Admin',
                'username' => 'admin_manager',
                'password' => Hash::make('password'),
                'company_id' => $company?->id,
                'role' => 'admin',
                'email_verified_at' => now(),
            ]
        );

        if (! $adminUser->hasRole('admin')) {
            $adminUser->assignRole('admin');
        }

        $this->command->info('✅ Admin accounts created successfully!');
        $this->command->info('   Super Admin: superadmin@corewise.com');
        $this->command->info('   Company Admin: admin@corewise.com');
        $this->command->info('   Password: password');
    }
}
