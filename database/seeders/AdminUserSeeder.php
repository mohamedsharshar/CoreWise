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
            $this->command->warn('No company found. Admin user will be created without a company.');
        }

        $adminUser = User::firstOrCreate(
            ['email' => 'admin@corewise.com'],
            [
                'name' => 'Admin Manager',
                'username' => 'admin_manager',
                'password' => Hash::make('password'),
                'company_id' => $company?->id,
                'role' => 'admin',
                'email_verified_at' => now(),
            ]
        );

        $adminUser->forceFill([
            'role' => 'admin',
            'company_id' => $adminUser->company_id ?: $company?->id,
            'email_verified_at' => $adminUser->email_verified_at ?: now(),
        ])->save();

        if (! $adminUser->hasRole('admin')) {
            $adminUser->assignRole('admin');
        }

        $this->command->info('Admin user created successfully!');
        $this->command->info('   Email: admin@corewise.com');
        $this->command->info('   Password: password');
    }
}
