<?php

namespace App\Console\Commands;

use App\Models\Company;
use App\Models\User;
use App\Models\AttendanceSetting;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class SetupDemoData extends Command
{
    protected $signature = 'demo:setup {--fresh : Drop all data and start fresh}';
    protected $description = 'Setup demo data for testing';

    public function handle()
    {
        if ($this->option('fresh')) {
            if (!$this->confirm('This will delete all existing data. Are you sure?')) {
                $this->info('Operation cancelled.');
                return Command::SUCCESS;
            }
            
            $this->info('Clearing existing data...');
            \DB::statement('SET FOREIGN_KEY_CHECKS=0;');
            User::truncate();
            Company::truncate();
            \DB::table('model_has_roles')->truncate();
            \DB::statement('SET FOREIGN_KEY_CHECKS=1;');
        }

        $this->info('Creating demo company...');
        $company = Company::firstOrCreate(
            ['email' => 'demo@hrgenie.com'],
            [
                'name' => 'HR Genie Demo Company',
                'phone' => '+20 123 456 7890',
                'address' => 'Cairo, Egypt',
                'website' => 'https://hrgenie-demo.railway.app',
            ]
        );

        $this->info('Creating roles...');
        $hrRole = Role::firstOrCreate(['name' => 'hr', 'guard_name' => 'web']);
        $employeeRole = Role::firstOrCreate(['name' => 'employee', 'guard_name' => 'web']);

        $this->info('Creating HR admin user...');
        $hrUser = User::firstOrCreate(
            ['email' => 'hr@demo.com'],
            [
                'name' => 'HR Manager',
                'password' => Hash::make('password123'),
                'company_id' => $company->id,
                'phone' => '+20 100 000 0001',
                'hire_date' => now()->subYears(2),
                'department' => 'Human Resources',
                'position' => 'HR Manager',
            ]
        );
        $hrUser->assignRole($hrRole);

        $this->info('Creating employee users...');
        $employees = [
            [
                'name' => 'أحمد محمد',
                'email' => 'ahmed@demo.com',
                'department' => 'Development',
                'position' => 'Senior Developer',
            ],
            [
                'name' => 'فاطمة علي',
                'email' => 'fatma@demo.com',
                'department' => 'Design',
                'position' => 'UI/UX Designer',
            ],
            [
                'name' => 'محمود حسن',
                'email' => 'mahmoud@demo.com',
                'department' => 'Development',
                'position' => 'Frontend Developer',
            ],
            [
                'name' => 'سارة أحمد',
                'email' => 'sara@demo.com',
                'department' => 'Marketing',
                'position' => 'Marketing Specialist',
            ],
        ];

        foreach ($employees as $index => $employeeData) {
            $employee = User::firstOrCreate(
                ['email' => $employeeData['email']],
                [
                    'name' => $employeeData['name'],
                    'password' => Hash::make('password123'),
                    'company_id' => $company->id,
                    'phone' => '+20 100 000 000' . ($index + 2),
                    'hire_date' => now()->subMonths(rand(6, 24)),
                    'department' => $employeeData['department'],
                    'position' => $employeeData['position'],
                ]
            );
            $employee->assignRole($employeeRole);
        }

        $this->info('Setting up attendance settings...');
        $settings = [
            ['key' => 'work_start_time', 'value' => '09:00', 'type' => 'time', 'description' => 'Default work start time'],
            ['key' => 'work_end_time', 'value' => '17:00', 'type' => 'time', 'description' => 'Default work end time'],
            ['key' => 'late_threshold_minutes', 'value' => '15', 'type' => 'integer', 'description' => 'Minutes after start time to mark as late'],
            ['key' => 'half_day_hours', 'value' => '4', 'type' => 'integer', 'description' => 'Minimum hours for half day'],
            ['key' => 'full_day_hours', 'value' => '8', 'type' => 'integer', 'description' => 'Minimum hours for full day'],
            ['key' => 'inactivity_threshold_minutes', 'value' => '30', 'type' => 'integer', 'description' => 'Minutes to add after last activity for auto check-out'],
        ];

        foreach ($settings as $setting) {
            AttendanceSetting::firstOrCreate(
                ['key' => $setting['key']],
                $setting
            );
        }

        $this->newLine();
        $this->info('✓ Demo data setup completed successfully!');
        $this->newLine();
        $this->table(
            ['Role', 'Email', 'Password'],
            [
                ['HR Manager', 'hr@demo.com', 'password123'],
                ['Employee', 'ahmed@demo.com', 'password123'],
                ['Employee', 'fatma@demo.com', 'password123'],
                ['Employee', 'mahmoud@demo.com', 'password123'],
                ['Employee', 'sara@demo.com', 'password123'],
            ]
        );
        $this->newLine();
        $this->info('You can now login with any of the above credentials.');

        return Command::SUCCESS;
    }
}
