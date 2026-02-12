<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Notification;
use App\Models\User;

class NotificationSeeder extends Seeder
{
    public function run(): void
    {
        $users = User::all();

        foreach ($users as $user) {
            // Success notification
            Notification::create([
                'user_id' => $user->id,
                'type' => 'success',
                'title' => 'تم قبول طلب الإجازة',
                'message' => 'تم الموافقة على طلب إجازتك السنوية من 15 فبراير إلى 20 فبراير 2026',
                'icon' => 'fa-solid fa-check-circle',
                'link' => route('dashboard.attendance'),
                'is_read' => false,
            ]);

            // Info notification
            Notification::create([
                'user_id' => $user->id,
                'type' => 'info',
                'title' => 'اجتماع جديد',
                'message' => 'لديك اجتماع مع فريق التطوير غداً الساعة 10:00 صباحاً',
                'icon' => 'fa-solid fa-calendar',
                'link' => '#',
                'is_read' => false,
            ]);

            // Warning notification
            Notification::create([
                'user_id' => $user->id,
                'type' => 'warning',
                'title' => 'تذكير: تحديث الملف الشخصي',
                'message' => 'يرجى تحديث معلومات الاتصال الخاصة بك في ملفك الشخصي',
                'icon' => 'fa-solid fa-exclamation-triangle',
                'link' => route('profile.index'),
                'is_read' => true,
            ]);

            // Error notification
            Notification::create([
                'user_id' => $user->id,
                'type' => 'error',
                'title' => 'فشل رفع المستند',
                'message' => 'فشل رفع المستند "تقرير_يناير.pdf". يرجى المحاولة مرة أخرى',
                'icon' => 'fa-solid fa-times-circle',
                'link' => route('documents.index'),
                'is_read' => true,
            ]);

            // Info notification
            Notification::create([
                'user_id' => $user->id,
                'type' => 'info',
                'title' => 'رسالة جديدة',
                'message' => 'لديك رسالة جديدة من أحمد محمد في المحادثة',
                'icon' => 'fa-solid fa-envelope',
                'link' => route('dashboard.chat'),
                'is_read' => false,
            ]);
        }
    }
}
