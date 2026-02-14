<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Company;

class CompanySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create a demo company
        Company::create([
            'name' => 'شركة HR Genie للتكنولوجيا',
            'name_en' => 'HR Genie Technology Company',
            'join_code' => 'DEMO2024',
            'email' => 'info@hrgenie.com',
            'phone' => '+20123456789',
            'website' => 'https://hrgenie.com',
            'address' => 'القاهرة، مصر',
            'industry' => 'تكنولوجيا المعلومات',
            'employee_count' => 0,
            'is_active' => true,
        ]);

        // Create another test company
        Company::create([
            'name' => 'شركة النجاح للتجارة',
            'name_en' => 'Success Trading Company',
            'join_code' => 'SUCCESS1',
            'email' => 'info@success.com',
            'phone' => '+20111222333',
            'website' => 'https://success.com',
            'address' => 'الإسكندرية، مصر',
            'industry' => 'التجارة',
            'employee_count' => 0,
            'is_active' => true,
        ]);

        $this->command->info('✅ تم إنشاء الشركات التجريبية بنجاح!');
        $this->command->info('📌 كود الانضمام للشركة الأولى: DEMO2024');
        $this->command->info('📌 كود الانضمام للشركة الثانية: SUCCESS1');
    }
}
