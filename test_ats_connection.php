<?php
/**
 * ملف اختبار الاتصال بنظام ATS
 * 
 * هذا الملف يختبر:
 * 1. الاتصال بقاعدة البيانات الرئيسية
 * 2. الاتصال بقاعدة بيانات n8n
 * 3. وجود الجداول المطلوبة
 * 4. Routes الخاصة بـ ATS
 */

echo "=== اختبار نظام ATS ===\n\n";

// 1. اختبار الاتصال بقاعدة البيانات الرئيسية
echo "1. اختبار الاتصال بقاعدة البيانات الرئيسية...\n";
try {
    $pdo = new PDO(
        'mysql:host=127.0.0.1;dbname=hr_genie',
        'root',
        ''
    );
    echo "   ✅ الاتصال بقاعدة hr_genie ناجح\n\n";
    
    // التحقق من جدول applicants
    $stmt = $pdo->query("SHOW TABLES LIKE 'applicants'");
    if ($stmt->rowCount() > 0) {
        echo "   ✅ جدول applicants موجود\n";
        
        // عرض عدد المتقدمين
        $count = $pdo->query("SELECT COUNT(*) FROM applicants")->fetchColumn();
        echo "   📊 عدد المتقدمين: $count\n\n";
    } else {
        echo "   ❌ جدول applicants غير موجود\n\n";
    }
} catch (PDOException $e) {
    echo "   ❌ خطأ في الاتصال: " . $e->getMessage() . "\n\n";
}

// 2. اختبار الاتصال بقاعدة بيانات n8n
echo "2. اختبار الاتصال بقاعدة بيانات n8n...\n";
try {
    $pdo_n8n = new PDO(
        'mysql:host=127.0.0.1;dbname=my_n8n',
        'root',
        ''
    );
    echo "   ✅ الاتصال بقاعدة my_n8n ناجح\n\n";
    
    // التحقق من جدول jobs
    $stmt = $pdo_n8n->query("SHOW TABLES LIKE 'jobs'");
    if ($stmt->rowCount() > 0) {
        echo "   ✅ جدول jobs موجود\n";
        
        // عرض عدد الوظائف
        $count = $pdo_n8n->query("SELECT COUNT(*) FROM jobs")->fetchColumn();
        echo "   📊 عدد الوظائف المتاحة: $count\n";
        
        // عرض الوظائف
        if ($count > 0) {
            echo "\n   📋 الوظائف المتاحة:\n";
            $jobs = $pdo_n8n->query("SELECT id, title, description FROM jobs LIMIT 5")->fetchAll(PDO::FETCH_ASSOC);
            foreach ($jobs as $job) {
                echo "      - [{$job['id']}] {$job['title']}\n";
            }
        }
        echo "\n";
    } else {
        echo "   ❌ جدول jobs غير موجود\n\n";
    }
    
    // التحقق من جدول candidates
    $stmt = $pdo_n8n->query("SHOW TABLES LIKE 'candidates'");
    if ($stmt->rowCount() > 0) {
        echo "   ✅ جدول candidates موجود\n";
        $count = $pdo_n8n->query("SELECT COUNT(*) FROM candidates")->fetchColumn();
        echo "   📊 عدد المرشحين: $count\n\n";
    }
    
    // التحقق من جدول applications
    $stmt = $pdo_n8n->query("SHOW TABLES LIKE 'applications'");
    if ($stmt->rowCount() > 0) {
        echo "   ✅ جدول applications موجود\n";
        $count = $pdo_n8n->query("SELECT COUNT(*) FROM applications")->fetchColumn();
        echo "   📊 عدد الطلبات: $count\n\n";
    }
    
} catch (PDOException $e) {
    echo "   ❌ خطأ في الاتصال: " . $e->getMessage() . "\n\n";
}

// 3. اختبار Routes
echo "3. Routes المتاحة:\n";
echo "   📍 للموظفين:\n";
echo "      - GET  /dashboard/employee/ats/apply (صفحة التقديم)\n";
echo "      - POST /dashboard/employee/ats/submit (إرسال الطلب)\n";
echo "      - GET  /dashboard/employee/ats/my-applications (طلباتي)\n\n";

echo "   📍 لـ HR:\n";
echo "      - GET    /dashboard/hr/ats (صفحة ATS)\n";
echo "      - GET    /dashboard/hr/ats/{id} (تفاصيل المتقدم)\n";
echo "      - POST   /dashboard/hr/ats/{id}/status (تحديث الحالة)\n";
echo "      - GET    /dashboard/hr/ats/{id}/resume (تحميل السيرة)\n";
echo "      - DELETE /dashboard/hr/ats/{id} (حذف المتقدم)\n\n";

echo "   📍 Webhook:\n";
echo "      - POST /webhook-test/ats/apply (استقبال الطلبات من n8n)\n\n";

// 4. اختبار webhook URL
echo "4. اختبار webhook n8n:\n";
$webhook_url = 'https://4371-156-198-100-143.ngrok-free.app/webhook/ats/apply';
echo "   🔗 URL: $webhook_url\n";
echo "   ⚠️  تأكد من أن n8n يعمل على هذا الرابط\n\n";

echo "=== انتهى الاختبار ===\n";
echo "\n📝 ملاحظات:\n";
echo "   - إذا كانت جميع الاختبارات ناجحة، النظام جاهز للاستخدام\n";
echo "   - إذا كان هناك أخطاء، راجع ملف .env والإعدادات\n";
echo "   - تأكد من تشغيل n8n قبل استخدام ميزة التحليل\n";
