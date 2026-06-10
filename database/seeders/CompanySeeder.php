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
            ['join_code' => 'COREWISE1'],
            [
                'name' => 'شركة Corewise للتكنولوجيا',
                'name_en' => 'Corewise Technology Company',
                'email' => 'info@corewise.com',
                'phone' => '+20123456789',
                'website' => 'https://corewise.com',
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
        $this->command->info('📌 كود الانضمام للشركة الأولى: COREWISE1');
        $this->command->info('📌 كود الانضمام للشركة الثانية: SUCCESS1');
    }
}
