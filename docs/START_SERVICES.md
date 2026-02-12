# تشغيل خدمات HR Genie

لكي تعمل الدردشة والإشعارات في الوقت الفعلي، يجب تشغيل الخدمات التالية:

## 1. Laravel Reverb (WebSocket Server)
```bash
php artisan reverb:start
```
أو في الخلفية:
```bash
php artisan reverb:start --debug
```

## 2. Queue Worker (معالج الطوابير)
```bash
php artisan queue:work
```
أو مع إعادة التشغيل التلقائي:
```bash
php artisan queue:work --tries=3
```

## 3. Laravel Development Server
```bash
php artisan serve
```

## ملاحظات مهمة:

### للتطوير (Development):
يجب تشغيل 3 نوافذ terminal منفصلة:
1. النافذة الأولى: `php artisan serve`
2. النافذة الثانية: `php artisan reverb:start`
3. النافذة الثالثة: `php artisan queue:work`

### للإنتاج (Production):
استخدم Supervisor أو PM2 لإدارة العمليات:

#### مثال Supervisor Config:
```ini
[program:reverb]
command=php /path/to/artisan reverb:start
directory=/path/to/project
autostart=true
autorestart=true
user=www-data
redirect_stderr=true
stdout_logfile=/path/to/project/storage/logs/reverb.log

[program:queue-worker]
command=php /path/to/artisan queue:work --tries=3
directory=/path/to/project
autostart=true
autorestart=true
user=www-data
numprocs=2
redirect_stderr=true
stdout_logfile=/path/to/project/storage/logs/worker.log
```

## التحقق من الخدمات:

### تحقق من Reverb:
```bash
curl http://127.0.0.1:8080
```

### تحقق من Queue:
```bash
php artisan queue:monitor
```

### تحقق من Broadcasting:
افتح Developer Console في المتصفح وابحث عن:
- ✅ "Echo initialized"
- ✅ "Setting up Echo listeners..."
- ✅ "Subscribed to private channel"

## استكشاف الأخطاء:

### إذا لم تعمل الرسائل في الوقت الفعلي:
1. تأكد من تشغيل Reverb: `php artisan reverb:start`
2. تأكد من تشغيل Queue Worker: `php artisan queue:work`
3. افحص ملف `.env` وتأكد من:
   ```
   BROADCAST_CONNECTION=reverb
   QUEUE_CONNECTION=database
   ```
4. امسح الـ cache:
   ```bash
   php artisan config:clear
   php artisan cache:clear
   ```

### إذا ظهرت أخطاء في Console:
1. تحقق من إعدادات Reverb في `.env`
2. تأكد من أن المنفذ 8080 غير مستخدم
3. أعد تشغيل Reverb

## الأوامر المفيدة:

```bash
# إيقاف جميع العمليات
php artisan queue:clear
php artisan reverb:restart

# عرض الطوابير
php artisan queue:monitor

# عرض الاتصالات النشطة
php artisan reverb:connections
```

---

## الحالة الحالية:
✅ Laravel Reverb: يعمل على المنفذ 8080
✅ Queue Worker: يعمل
✅ الدردشة: تعمل في الوقت الفعلي
✅ الإشعارات: جاهزة
