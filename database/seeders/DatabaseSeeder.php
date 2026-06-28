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

        $this->command->info('11. Creating tasks...');
        $this->call(TaskSeeder::class);
        $this->command->newLine();

        $this->command->info('12. Creating notifications...');
        $this->call(NotificationSeeder::class);
        $this->command->newLine();

        $this->command->info('13. Creating assets...');
        $this->call(AssetSeeder::class);
        $this->command->newLine();

        $this->command->info('14. Creating onboarding templates and assignments...');
        $this->call(OnboardingSeeder::class);
        $this->command->newLine();

        $this->command->info('15. Creating financial transactions and overtime...');
        $this->call(FinancialTransactionSeeder::class);
        $this->command->newLine();

        $this->command->info('16. Creating disciplinary actions and HR letters...');
        $this->call(DisciplinaryAndLetterSeeder::class);
        $this->command->newLine();

        $this->command->info('17. Creating documents...');
        $this->call(DocumentSeeder::class);
        $this->command->newLine();

        $this->command->info('18. Creating chat messages...');
        $this->call(ChatSeeder::class);
        $this->command->newLine();

        $this->command->info('19. Creating ATS data...');
        $this->call(AtsSeeder::class);
        $this->command->newLine();

        $this->command->info('Base data seeded successfully!');
        $this->command->newLine();
        $this->command->info('Login accounts:');
        $this->command->info('   Admin: admin@corewise.com / password');
        $this->command->info('   HR: hr@corewise.com / password');
        $this->command->info('   ATS Test: hr@test.com / password');
    }
}
