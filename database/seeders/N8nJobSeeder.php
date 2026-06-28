<?php

namespace Database\Seeders;

use App\Models\N8nJob;
use Illuminate\Database\Seeder;

class N8nJobSeeder extends Seeder
{
    public function run(): void
    {
        $jobs = [
            [
                'title' => 'Business Analyst',
                'description' => 'نبحث عن محلل أعمال ذو خبرة للانضمام إلى فريقنا. المسؤوليات تشمل تحليل متطلبات العمل وتطوير الحلول.',
                'requirements' => 'خبرة 3 سنوات في تحليل الأعمال',
            ],
            [
                'title' => 'Software Engineer',
                'description' => 'مطلوب مهندس برمجيات للعمل على تطوير تطبيقات الويب باستخدام أحدث التقنيات.',
                'requirements' => 'خبرة في Laravel و Vue.js',
            ],
            [
                'title' => 'Marketing Manager',
                'description' => 'نبحث عن مدير تسويق لقيادة استراتيجيات التسويق الرقمي وتطوير العلامة التجارية.',
                'requirements' => 'خبرة 5 سنوات في التسويق الرقمي',
            ],
        ];

        foreach ($jobs as $job) {
            N8nJob::create([
                'title' => ['en' => $job['title'], 'ar' => $job['title']],
                'description' => ['en' => $job['description'], 'ar' => $job['description']],
                'requirements' => $job['requirements']
            ]);
        }

        $this->command->info('Created '.count($jobs).' test jobs.');
    }
}
