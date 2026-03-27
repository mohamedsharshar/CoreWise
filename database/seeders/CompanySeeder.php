<?php

namespace Database\Seeders;

use App\Models\Company;
use Illuminate\Database\Seeder;

class CompanySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Company::updateOrCreate(
            ['join_code' => 'DEMO2024'],
            [
                'name' => 'شركة HR Genie للتكنولوجيا',
                'name_en' => 'HR Genie Technology Company',
                'email' => 'info@hrgenie.com',
                'phone' => '+20123456789',
                'website' => 'https://hrgenie.com',
                'address' => 'القاهرة، مصر',
                'industry' => 'تكنولوجيا المعلومات',
                'employee_count' => 0,
                'is_active' => true,
            ]
        );

        Company::updateOrCreate(
            ['join_code' => 'SUCCESS1'],
            [
                'name' => 'شركة النجاح للتجارة',
                'name_en' => 'Success Trading Company',
                'email' => 'info@success.com',
                'phone' => '+20111222333',
                'website' => 'https://success.com',
                'address' => 'الإسكندرية، مصر',
                'industry' => 'التجارة',
                'employee_count' => 0,
                'is_active' => true,
            ]
        );

        $this->command->info('✅ تم إنشاء الشركات التجريبية بنجاح!');
        $this->command->info('📌 كود الانضمام للشركة الأولى: DEMO2024');
        $this->command->info('📌 كود الانضمام للشركة الثانية: SUCCESS1');
    }
}
