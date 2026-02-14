<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Company;

class CreateCompany extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'company:create';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Create a new company with join code';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('🏢 إنشاء شركة جديدة');
        $this->info('━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━');

        $name = $this->ask('اسم الشركة (بالعربية)');
        $nameEn = $this->ask('اسم الشركة (بالإنجليزية)', null);
        $email = $this->ask('البريد الإلكتروني', null);
        $phone = $this->ask('رقم الهاتف', null);
        $website = $this->ask('الموقع الإلكتروني', null);
        $address = $this->ask('العنوان', null);
        $industry = $this->ask('المجال/الصناعة', null);

        // Generate join code
        $joinCode = Company::generateJoinCode();

        // Confirm
        $this->info('');
        $this->info('📋 معاينة البيانات:');
        $this->info('━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━');
        $this->table(
            ['الحقل', 'القيمة'],
            [
                ['اسم الشركة', $name],
                ['الاسم بالإنجليزية', $nameEn ?: '-'],
                ['البريد الإلكتروني', $email ?: '-'],
                ['الهاتف', $phone ?: '-'],
                ['الموقع', $website ?: '-'],
                ['العنوان', $address ?: '-'],
                ['المجال', $industry ?: '-'],
                ['كود الانضمام', $joinCode],
            ]
        );

        if (!$this->confirm('هل تريد إنشاء الشركة؟', true)) {
            $this->warn('❌ تم إلغاء العملية');
            return 1;
        }

        // Create company
        $company = Company::create([
            'name' => $name,
            'name_en' => $nameEn,
            'join_code' => $joinCode,
            'email' => $email,
            'phone' => $phone,
            'website' => $website,
            'address' => $address,
            'industry' => $industry,
            'employee_count' => 0,
            'is_active' => true,
        ]);

        $this->info('');
        $this->info('✅ تم إنشاء الشركة بنجاح!');
        $this->info('━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━');
        $this->info('🆔 معرف الشركة: ' . $company->id);
        $this->info('🏢 اسم الشركة: ' . $company->name);
        $this->info('🔑 كود الانضمام: ' . $company->join_code);
        $this->info('');
        $this->info('💡 يمكن للموظفين الآن التسجيل باستخدام كود الانضمام: ' . $company->join_code);

        return 0;
    }
}
