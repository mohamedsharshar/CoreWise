<?php

namespace Database\Seeders;

use App\Models\DocumentFolder;
use Illuminate\Database\Seeder;

class DocumentFolderSeeder extends Seeder
{
    public function run(): void
    {
        $folders = [
            [
                'name' => 'Uncategorized Files',
                'name_ar' => 'ملفات غير مصنفة',
                'slug' => 'uncategorized-files',
                'description' => 'Files that are not categorized yet',
                'color' => '#FCD34D',
                'icon' => 'folder',
                'order' => 0,
                'is_system' => true,
            ],
            [
                'name' => 'Projects',
                'name_ar' => 'المشاريع',
                'slug' => 'projects',
                'description' => 'Project related documents',
                'color' => '#00838f',
                'icon' => 'folder-open',
                'order' => 1,
                'is_system' => false,
            ],
            [
                'name' => 'Performance Reviews',
                'name_ar' => 'تقييمات الأداء',
                'slug' => 'performance-reviews',
                'description' => 'Employee performance review documents',
                'color' => '#00838f',
                'icon' => 'folder-open',
                'order' => 2,
                'is_system' => false,
            ],
            [
                'name' => 'Interview Notes',
                'name_ar' => 'ملاحظات المقابلات',
                'slug' => 'interview-notes',
                'description' => 'Interview and recruitment documents',
                'color' => '#00838f',
                'icon' => 'folder-open',
                'order' => 3,
                'is_system' => false,
            ],
            [
                'name' => 'Salary Sheets',
                'name_ar' => 'كشوف الرواتب',
                'slug' => 'salary-sheets',
                'description' => 'Salary and payroll documents',
                'color' => '#00838f',
                'icon' => 'folder-open',
                'order' => 4,
                'is_system' => false,
            ],
            [
                'name' => 'Tax Documents',
                'name_ar' => 'المستندات الضريبية',
                'slug' => 'tax-documents',
                'description' => 'Tax related documents',
                'color' => '#00838f',
                'icon' => 'folder-open',
                'order' => 5,
                'is_system' => false,
            ],
            [
                'name' => 'HR Policies',
                'name_ar' => 'سياسات الموارد البشرية',
                'slug' => 'hr-policies',
                'description' => 'HR policies and procedures',
                'color' => '#00838f',
                'icon' => 'folder-open',
                'order' => 6,
                'is_system' => false,
            ],
            [
                'name' => 'Training Reports',
                'name_ar' => 'تقارير التدريب',
                'slug' => 'training-reports',
                'description' => 'Training and development documents',
                'color' => '#00838f',
                'icon' => 'folder-open',
                'order' => 7,
                'is_system' => false,
            ],
            [
                'name' => 'Employee Surveys',
                'name_ar' => 'استبيانات الموظفين',
                'slug' => 'employee-surveys',
                'description' => 'Employee feedback and surveys',
                'color' => '#00838f',
                'icon' => 'folder-open',
                'order' => 8,
                'is_system' => false,
            ],
            [
                'name' => 'Templates and Forms',
                'name_ar' => 'النماذج والقوالب',
                'slug' => 'templates-and-forms',
                'description' => 'Document templates and forms',
                'color' => '#00838f',
                'icon' => 'folder-open',
                'order' => 9,
                'is_system' => false,
            ],
        ];

        foreach ($folders as $folder) {
            DocumentFolder::updateOrCreate(
                ['slug' => $folder['slug']],
                [
                    'name' => ['en' => $folder['name'], 'ar' => $folder['name_ar']],
                    'description' => ['en' => $folder['description'], 'ar' => $folder['description']],
                    'color' => $folder['color'],
                    'icon' => $folder['icon'],
                    'order' => $folder['order'],
                    'is_system' => $folder['is_system'],
                ]
            );
        }
    }
}
