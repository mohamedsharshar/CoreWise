<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->command->info('Starting base data seeding...');
        $this->command->newLine();

        $this->command->info('1. Creating companies...');
        $this->call(CompanySeeder::class);
        $this->command->newLine();

        $this->command->info('2. Creating roles and permissions...');
        $this->call(RolePermissionSeeder::class);
        $this->command->newLine();

        $this->command->info('3. Creating admin user...');
        $this->call(AdminUserSeeder::class);
        $this->command->newLine();

        $this->command->info('4. Creating HR user...');
        $this->call(HrUserSeeder::class);
        $this->command->newLine();

        $this->command->info('5. Creating tax rules...');
        $this->call(CountryTaxRulesSeeder::class);
        $this->command->newLine();

        $this->command->info('6. Creating payroll demo data...');
        $this->call(PayrollDemoDataSeeder::class);
        $this->command->newLine();

        $this->command->info('7. Creating document folders...');
        $this->call(DocumentFolderSeeder::class);
        $this->command->newLine();

        $this->command->info('8. Creating N8n jobs...');
        $this->call(N8nJobSeeder::class);
        $this->command->newLine();

        $this->command->info('9. Creating applicants...');
        $this->call(ApplicantSeeder::class);
        $this->command->newLine();

        $this->command->info('10. Creating comprehensive dummy data...');
        $this->call(DummyDataSeeder::class);
        $this->command->newLine();

        $this->command->info('Base data seeded successfully!');
        $this->command->newLine();
        $this->command->info('Login accounts:');
        $this->command->info('   Admin: admin@corewise.com / password');
        $this->command->info('   HR: hr@corewise.com / password');
        $this->command->info('   ATS Test: hr@test.com / password');
    }
}
