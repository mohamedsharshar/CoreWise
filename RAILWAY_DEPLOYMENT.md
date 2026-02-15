# نشر المشروع على Railway.app

## المتطلبات
- حساب على [Railway.app](https://railway.app)
- حساب GitHub
- المشروع موجود على GitHub

## خطوات النشر

### 1. تجهيز المشروع

تأكد من وجود الملفات التالية:
- ✅ `railway.json` - إعدادات Railway
- ✅ `Procfile` - أمر التشغيل
- ✅ `nixpacks.toml` - إعدادات البناء
- ✅ `.env.example` - مثال للمتغيرات

### 2. رفع المشروع على GitHub

```bash
git add .
git commit -m "Prepare for Railway deployment"
git push origin main
```

### 3. إنشاء مشروع على Railway

1. اذهب إلى [railway.app](https://railway.app)
2. اضغط "Start a New Project"
3. اختر "Deploy from GitHub repo"
4. اختر المشروع من القائمة
5. Railway هيبدأ يعمل deploy تلقائيًا

### 4. إضافة قاعدة البيانات

1. في لوحة التحكم، اضغط "+ New"
2. اختر "Database" → "Add MySQL"
3. Railway هيعمل database تلقائيًا

### 5. ضبط المتغيرات (Environment Variables)

في إعدادات المشروع، أضف المتغيرات التالية:

#### متغيرات أساسية
```env
APP_NAME="HR Genie Demo"
APP_ENV=production
APP_KEY=base64:YOUR_KEY_HERE
APP_DEBUG=false
APP_URL=https://your-app.up.railway.app

APP_LOCALE=ar
APP_FALLBACK_LOCALE=en

BCRYPT_ROUNDS=12
LOG_LEVEL=error
```

#### قاعدة البيانات (تلقائية من Railway)
```env
DB_CONNECTION=mysql
DB_HOST=${{MYSQL.MYSQL_HOST}}
DB_PORT=${{MYSQL.MYSQL_PORT}}
DB_DATABASE=${{MYSQL.MYSQL_DATABASE}}
DB_USERNAME=${{MYSQL.MYSQL_USER}}
DB_PASSWORD=${{MYSQL.MYSQL_PASSWORD}}
```

#### الجلسات والأمان
```env
SESSION_DRIVER=database
SESSION_LIFETIME=120
SESSION_ENCRYPT=true
SESSION_SECURE_COOKIE=true

CACHE_STORE=database
QUEUE_CONNECTION=database
```

#### البريد الإلكتروني (اختياري)
```env
MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=your-email@gmail.com
MAIL_PASSWORD=your-app-password
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=noreply@yourdomain.com
MAIL_FROM_NAME="HR Genie"
```

### 6. توليد APP_KEY

في Terminal على Railway:
```bash
php artisan key:generate --show
```

انسخ المفتاح وضعه في `APP_KEY`

### 7. تشغيل الـ Migrations

Railway هيشغلها تلقائيًا، لكن لو محتاج تشغلها يدويًا:
```bash
php artisan migrate --force
```

### 8. إنشاء مستخدم تجريبي

```bash
php artisan tinker
```

ثم:
```php
$company = \App\Models\Company::create([
    'name' => 'Demo Company',
    'email' => 'demo@company.com',
    'phone' => '01234567890',
    'address' => 'Cairo, Egypt'
]);

$user = \App\Models\User::create([
    'name' => 'Admin Demo',
    'email' => 'admin@demo.com',
    'password' => bcrypt('password123'),
    'company_id' => $company->id,
    'phone' => '01234567890',
    'hire_date' => now()
]);

// إضافة صلاحيات HR
$user->assignRole('hr');
```

## الأوامر المفيدة

### عرض الـ Logs
في Railway Dashboard → Deployments → View Logs

### تشغيل أوامر Artisan
في Railway Dashboard → Settings → Terminal

```bash
# مسح الـ cache
php artisan cache:clear
php artisan config:clear
php artisan route:clear
php artisan view:clear

# تشغيل migrations
php artisan migrate --force

# تشغيل seeders
php artisan db:seed --force

# عرض الـ routes
php artisan route:list
```

## التكلفة

Railway يوفر:
- ✅ **$5 مجانًا شهريًا** (حوالي 500 ساعة تشغيل)
- ✅ **Database مجاني** (حتى 1GB)
- ✅ **Auto-deploy** من GitHub
- ✅ **SSL مجاني**

## نصائح مهمة

### 1. تحسين الأداء
```bash
# في production، استخدم cache
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

### 2. الأمان
- ✅ تأكد من `APP_DEBUG=false`
- ✅ استخدم `SESSION_SECURE_COOKIE=true`
- ✅ غير `APP_KEY` لمفتاح جديد
- ✅ استخدم كلمات مرور قوية

### 3. النسخ الاحتياطي
Railway بيعمل backup تلقائي للـ database، لكن يفضل:
```bash
# تصدير database
php artisan db:backup
```

### 4. المراقبة
- راقب استهلاك الـ credits من Dashboard
- فعّل الإشعارات للأخطاء
- راجع الـ logs بانتظام

## استكشاف الأخطاء

### مشكلة: "500 Internal Server Error"
```bash
# تحقق من الـ logs
railway logs

# امسح الـ cache
php artisan cache:clear
php artisan config:clear
```

### مشكلة: "Database connection failed"
- تأكد من متغيرات قاعدة البيانات
- تحقق من أن MySQL service شغال

### مشكلة: "Storage link not found"
```bash
php artisan storage:link
```

### مشكلة: "Permission denied"
```bash
chmod -R 775 storage bootstrap/cache
```

## الترقية للخطة المدفوعة

إذا احتجت موارد أكثر:
- **Hobby Plan**: $5/شهر - موارد أكثر
- **Pro Plan**: $20/شهر - موارد غير محدودة

## روابط مفيدة

- [Railway Documentation](https://docs.railway.app)
- [Laravel Deployment Guide](https://laravel.com/docs/deployment)
- [Railway Discord](https://discord.gg/railway)

## ملاحظات للـ Demo

- استخدم بيانات تجريبية فقط
- لا تضع بيانات حقيقية أو حساسة
- راقب استهلاك الـ credits
- يمكنك إيقاف المشروع مؤقتًا لتوفير الـ credits

## الخطوات التالية

بعد النشر الناجح:
1. ✅ اختبر كل المميزات
2. ✅ أنشئ بيانات تجريبية
3. ✅ شارك الرابط مع الفريق
4. ✅ اجمع الملاحظات والتحسينات
5. ✅ استمر في التطوير

---

**ملحوظة**: Railway مناسب جدًا للـ demo والتطوير، لكن للـ production الحقيقي، يفضل استخدام:
- AWS / DigitalOcean / Linode
- مع CDN (Cloudflare)
- مع Backup منتظم
- مع Monitoring (Sentry, New Relic)
