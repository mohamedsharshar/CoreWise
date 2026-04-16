<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CountryTaxRulesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $countries = [
            // مصر - Egypt
            [
                'country_code' => 'EG',
                'country_name' => 'مصر - Egypt',
                'tax_threshold' => 15000, // الحد الأدنى المعفى سنوياً
                'tax_brackets' => json_encode([
                    ['from' => 0, 'to' => 15000, 'rate' => 0], // معفى
                    ['from' => 15001, 'to' => 30000, 'rate' => 2.5],
                    ['from' => 30001, 'to' => 45000, 'rate' => 10],
                    ['from' => 45001, 'to' => 60000, 'rate' => 15],
                    ['from' => 60001, 'to' => 200000, 'rate' => 20],
                    ['from' => 200001, 'to' => 400000, 'rate' => 22.5],
                    ['from' => 400001, 'to' => null, 'rate' => 25], // أكثر من 400,000
                ]),
                'social_insurance_employee' => 14, // 14% من الموظف
                'social_insurance_employer' => 18.75, // 18.75% من صاحب العمل
                'has_wps' => false,
                'has_gosi' => false,
                'notes' => 'قانون الضرائب المصري 2023 - يتم خصم 14% تأمينات من الموظف و 18.75% من صاحب العمل. الحد الأقصى للأجر التأميني 10,900 جنيه شهرياً.',
            ],

            // السعودية - Saudi Arabia
            [
                'country_code' => 'SA',
                'country_name' => 'السعودية - Saudi Arabia',
                'tax_threshold' => 0, // لا يوجد ضريبة دخل للسعوديين
                'tax_brackets' => json_encode([
                    ['from' => 0, 'to' => null, 'rate' => 0], // معفى
                ]),
                'social_insurance_employee' => 10, // 10% GOSI للسعوديين
                'social_insurance_employer' => 12, // 12% GOSI من صاحب العمل
                'has_wps' => true, // نظام حماية الأجور
                'has_gosi' => true, // التأمينات الاجتماعية
                'notes' => 'نظام GOSI - 10% من الموظف السعودي + 12% من صاحب العمل. يدعم WPS (نظام حماية الأجور). الوافدون معفيون من GOSI.',
            ],

            // الإمارات - UAE
            [
                'country_code' => 'AE',
                'country_name' => 'الإمارات - UAE',
                'tax_threshold' => 0, // لا يوجد ضريبة دخل
                'tax_brackets' => json_encode([
                    ['from' => 0, 'to' => null, 'rate' => 0], // معفى
                ]),
                'social_insurance_employee' => 5, // 5% للمواطنين فقط
                'social_insurance_employer' => 12.5, // 12.5% للمواطنين فقط
                'has_wps' => true, // نظام حماية الأجور
                'has_gosi' => false,
                'notes' => 'لا يوجد ضريبة دخل في الإمارات. التأمينات الاجتماعية للمواطنين فقط (5% موظف + 12.5% صاحب عمل). يدعم WPS.',
            ],

            // الكويت - Kuwait
            [
                'country_code' => 'KW',
                'country_name' => 'الكويت - Kuwait',
                'tax_threshold' => 0,
                'tax_brackets' => json_encode([
                    ['from' => 0, 'to' => null, 'rate' => 0],
                ]),
                'social_insurance_employee' => 10.5, // 10.5% للكويتيين
                'social_insurance_employer' => 11.5, // 11.5% للكويتيين
                'has_wps' => false,
                'has_gosi' => false,
                'notes' => 'لا يوجد ضريبة دخل. التأمينات الاجتماعية للكويتيين فقط (10.5% موظف + 11.5% صاحب عمل).',
            ],

            // قطر - Qatar
            [
                'country_code' => 'QA',
                'country_name' => 'قطر - Qatar',
                'tax_threshold' => 0,
                'tax_brackets' => json_encode([
                    ['from' => 0, 'to' => null, 'rate' => 0],
                ]),
                'social_insurance_employee' => 5, // 5% للقطريين
                'social_insurance_employer' => 10, // 10% للقطريين
                'has_wps' => true,
                'has_gosi' => false,
                'notes' => 'لا يوجد ضريبة دخل. التأمينات الاجتماعية للقطريين فقط (5% موظف + 10% صاحب عمل). يدعم WPS.',
            ],

            // البحرين - Bahrain
            [
                'country_code' => 'BH',
                'country_name' => 'البحرين - Bahrain',
                'tax_threshold' => 0,
                'tax_brackets' => json_encode([
                    ['from' => 0, 'to' => null, 'rate' => 0],
                ]),
                'social_insurance_employee' => 7, // 7% للبحرينيين
                'social_insurance_employer' => 12, // 12% للبحرينيين
                'has_wps' => false,
                'has_gosi' => false,
                'notes' => 'لا يوجد ضريبة دخل. التأمينات الاجتماعية للبحرينيين فقط (7% موظف + 12% صاحب عمل).',
            ],

            // عُمان - Oman
            [
                'country_code' => 'OM',
                'country_name' => 'عُمان - Oman',
                'tax_threshold' => 0,
                'tax_brackets' => json_encode([
                    ['from' => 0, 'to' => null, 'rate' => 0],
                ]),
                'social_insurance_employee' => 7, // 7% للعمانيين
                'social_insurance_employer' => 11.5, // 11.5% للعمانيين
                'has_wps' => false,
                'has_gosi' => false,
                'notes' => 'لا يوجد ضريبة دخل. التأمينات الاجتماعية للعمانيين فقط (7% موظف + 11.5% صاحب عمل).',
            ],
        ];

        foreach ($countries as $country) {
            DB::table('country_tax_rules')->updateOrInsert(
                ['country_code' => $country['country_code']],
                array_merge($country, [
                    'updated_at' => now(),
                ])
            );
        }
    }
}
