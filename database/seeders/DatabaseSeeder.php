<?php

namespace Database\Seeders;

use App\Models\User;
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
        $this->command->info('🌱 بدء عملية إضافة البيانات الأساسية...');
        $this->command->newLine();

        // 1. Create Companies
        $this->command->info('1️⃣ إنشاء الشركات...');
        $this->call(CompanySeeder::class);
        $this->command->newLine();

        // 2. Create Roles and Permissions
        $this->command->info('2️⃣ إنشاء الأدوار والصلاحيات...');
        $this->call(RolePermissionSeeder::class);
        $this->command->newLine();

        // 3. Create HR User
        $this->command->info('3️⃣ إنشاء مستخدم HR...');
        $this->call(HrUserSeeder::class);
        $this->command->newLine();

        // 4. Create Tax Rules
        $this->command->info('4️⃣ إنشاء قواعد الضرائب...');
        $this->call(CountryTaxRulesSeeder::class);
        $this->command->newLine();

        // 5. Create Document Folders
        $this->command->info('5️⃣ إنشاء مجلدات المستندات...');
        $this->call(DocumentFolderSeeder::class);
        $this->command->newLine();

        // 6. Create N8n Jobs
        $this->command->info('6️⃣ إنشاء الوظائف...');
        $this->call(N8nJobSeeder::class);
        $this->command->newLine();

        // 7. Create Applicants
        $this->command->info('7️⃣ إنشاء المتقدمين...');
        $this->call(ApplicantSeeder::class);
        $this->command->newLine();

        $this->command->info('✅ تم إضافة جميع البيانات الأساسية بنجاح!');
        $this->command->newLine();
        $this->command->info('📧 بيانات تسجيل الدخول:');
        $this->command->info('   HR: hr@hrgenie.com / password');
        $this->command->info('   ATS Test: hr@test.com / password');
    }
}
