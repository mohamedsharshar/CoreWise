<?php

namespace Database\Seeders;

use App\Models\Task;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class TaskSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get first user as manager/HR
        $manager = User::first();

        // Get all users for assignment
        $users = User::all();

        if ($users->isEmpty()) {
            $this->command->warn('No users found. Please create users first.');

            return;
        }

        $tasks = [
            // Frontend Tasks
            [
                'title' => 'تصميم واجهة صفحة تسجيل الدخول',
                'description' => 'تصميم واجهة مستخدم حديثة وجذابة لصفحة تسجيل الدخول باستخدام Tailwind CSS. يجب أن تكون responsive وتدعم الوضع الليلي.',
                'priority' => 'high',
                'status' => 'in_progress',
                'category' => 'frontend',
                'estimated_hours' => 8,
                'actual_hours' => 5,
                'progress' => 60,
                'due_date' => Carbon::now()->addDays(3),
                'tags' => ['UI/UX', 'Tailwind', 'Authentication'],
            ],
            [
                'title' => 'تطوير Dashboard للموظفين',
                'description' => 'إنشاء لوحة تحكم تفاعلية للموظفين تعرض الإحصائيات والمهام والإشعارات. استخدام Charts.js للرسوم البيانية.',
                'priority' => 'urgent',
                'status' => 'todo',
                'category' => 'frontend',
                'estimated_hours' => 16,
                'due_date' => Carbon::now()->addDays(5),
                'tags' => ['Dashboard', 'Charts', 'Vue.js'],
            ],
            [
                'title' => 'إصلاح مشكلة التنسيق في الموبايل',
                'description' => 'هناك مشكلة في عرض القائمة الجانبية على الشاشات الصغيرة. يجب إصلاح التنسيق وجعله responsive.',
                'priority' => 'medium',
                'status' => 'review',
                'category' => 'bug',
                'estimated_hours' => 3,
                'actual_hours' => 2.5,
                'progress' => 90,
                'due_date' => Carbon::now()->addDays(1),
                'tags' => ['Bug', 'Responsive', 'CSS'],
            ],

            // Backend Tasks
            [
                'title' => 'تطوير API للمهام',
                'description' => 'إنشاء RESTful API كامل لإدارة المهام (CRUD operations) مع التحقق من الصلاحيات والـ validation.',
                'priority' => 'high',
                'status' => 'in_progress',
                'category' => 'backend',
                'estimated_hours' => 12,
                'actual_hours' => 8,
                'progress' => 70,
                'due_date' => Carbon::now()->addDays(4),
                'tags' => ['API', 'Laravel', 'REST'],
            ],
            [
                'title' => 'تحسين أداء قاعدة البيانات',
                'description' => 'إضافة indexes وتحسين الـ queries البطيئة. تحليل الأداء باستخدام Laravel Debugbar.',
                'priority' => 'medium',
                'status' => 'todo',
                'category' => 'backend',
                'estimated_hours' => 6,
                'due_date' => Carbon::now()->addDays(7),
                'tags' => ['Performance', 'Database', 'Optimization'],
            ],
            [
                'title' => 'إضافة نظام الإشعارات',
                'description' => 'تطوير نظام إشعارات real-time باستخدام Laravel Broadcasting و Pusher. يجب دعم إشعارات البريد الإلكتروني أيضاً.',
                'priority' => 'high',
                'status' => 'todo',
                'category' => 'backend',
                'estimated_hours' => 10,
                'due_date' => Carbon::now()->addDays(6),
                'tags' => ['Notifications', 'Broadcasting', 'Pusher'],
            ],

            // Testing Tasks
            [
                'title' => 'كتابة Unit Tests للـ Authentication',
                'description' => 'كتابة اختبارات شاملة لجميع وظائف المصادقة (تسجيل دخول، تسجيل خروج، إعادة تعيين كلمة المرور).',
                'priority' => 'medium',
                'status' => 'todo',
                'category' => 'testing',
                'estimated_hours' => 5,
                'due_date' => Carbon::now()->addDays(5),
                'tags' => ['Testing', 'PHPUnit', 'Authentication'],
            ],

            // DevOps Tasks
            [
                'title' => 'إعداد CI/CD Pipeline',
                'description' => 'إعداد GitHub Actions للـ automated testing و deployment. يجب تشغيل الاختبارات تلقائياً عند كل push.',
                'priority' => 'low',
                'status' => 'todo',
                'category' => 'devops',
                'estimated_hours' => 8,
                'due_date' => Carbon::now()->addDays(10),
                'tags' => ['CI/CD', 'GitHub Actions', 'Automation'],
            ],

            // Documentation Tasks
            [
                'title' => 'توثيق API Documentation',
                'description' => 'كتابة توثيق شامل لجميع endpoints باستخدام Swagger/OpenAPI. يجب تضمين أمثلة وأكواد الأخطاء.',
                'priority' => 'medium',
                'status' => 'done',
                'category' => 'documentation',
                'estimated_hours' => 6,
                'actual_hours' => 7,
                'progress' => 100,
                'due_date' => Carbon::now()->subDays(2),
                'completed_at' => Carbon::now()->subDays(1),
                'tags' => ['Documentation', 'API', 'Swagger'],
            ],

            // Feature Tasks
            [
                'title' => 'إضافة ميزة التصدير إلى Excel',
                'description' => 'إضافة إمكانية تصدير البيانات (المهام، الحضور، التقارير) إلى ملفات Excel باستخدام Laravel Excel.',
                'priority' => 'low',
                'status' => 'todo',
                'category' => 'feature',
                'estimated_hours' => 4,
                'due_date' => Carbon::now()->addDays(8),
                'tags' => ['Feature', 'Export', 'Excel'],
            ],
        ];

        foreach ($tasks as $taskData) {
            // Assign to random user
            $assignedTo = $users->random();
            $status = $taskData['status'];
            $dueDate = $taskData['due_date'];
            $timerRunning = in_array($status, ['in_progress', 'review']);
            $timerStartedAt = $timerRunning ? Carbon::now()->subHours(2) : null;
            $completedAt = ($status === 'done') ? $taskData['completed_at'] ?? Carbon::now() : null;

            $faker = \Faker\Factory::create('ar_SA');
            Task::create(array_merge($taskData, [
                'title' => ['en' => 'Task ' . $taskData['title'], 'ar' => $taskData['title']],
                'description' => ['en' => 'Description for ' . $taskData['title'], 'ar' => $faker->paragraph()],
                'assigned_by' => $manager->id,
                'assigned_to' => $assignedTo->id,
                'due_date' => $dueDate,
                'status' => $status,
                'timer_running' => $timerRunning,
                'timer_started_at' => $timerStartedAt,
                'completed_at' => $completedAt,
            ]));
        }

        $this->command->info('✅ تم إنشاء '.count($tasks).' مهمة تجريبية بنجاح!');
    }
}
