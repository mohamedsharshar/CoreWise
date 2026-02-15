# نشر سريع على Railway 🚀

## خطوات سريعة (5 دقائق)

### 1. رفع على GitHub
```bash
git add .
git commit -m "Ready for Railway deployment"
git push origin main
```

### 2. إنشاء مشروع على Railway
1. اذهب إلى https://railway.app
2. اضغط "Start a New Project"
3. اختر "Deploy from GitHub repo"
4. اختر المشروع

### 3. إضافة MySQL Database
1. في المشروع، اضغط "+ New"
2. اختر "Database" → "Add MySQL"

### 4. ضبط Environment Variables

انسخ والصق في Variables:

```env
APP_NAME="HR Genie Demo"
APP_ENV=production
APP_DEBUG=false
APP_LOCALE=ar
APP_FALLBACK_LOCALE=en

# سيتم ملؤها تلقائيًا من MySQL
DB_CONNECTION=mysql
DB_HOST=${{MYSQL.MYSQL_HOST}}
DB_PORT=${{MYSQL.MYSQL_PORT}}
DB_DATABASE=${{MYSQL.MYSQL_DATABASE}}
DB_USERNAME=${{MYSQL.MYSQL_USER}}
DB_PASSWORD=${{MYSQL.MYSQL_PASSWORD}}

SESSION_DRIVER=database
SESSION_LIFETIME=120
CACHE_STORE=database
QUEUE_CONNECTION=database

BCRYPT_ROUNDS=12
LOG_LEVEL=error
```

### 5. توليد APP_KEY
في Railway Terminal:
```bash
php artisan key:generate --show
```
انسخ الناتج وأضفه في Variables:
```env
APP_KEY=base64:xxxxxxxxxxxxx
```

### 6. تحديث APP_URL
بعد ما Railway يدي domain:
```env
APP_URL=https://your-app-name.up.railway.app
```

### 7. إنشاء بيانات تجريبية
في Railway Terminal:
```bash
php artisan demo:setup
```

## تسجيل الدخول

بعد النشر، استخدم:

**HR Manager:**
- Email: `hr@demo.com`
- Password: `password123`

**موظف:**
- Email: `ahmed@demo.com`
- Password: `password123`

## أوامر مفيدة

```bash
# مسح الـ cache
php artisan cache:clear

# إعادة تشغيل migrations
php artisan migrate:fresh --force

# إنشاء بيانات جديدة
php artisan demo:setup --fresh
```

## التكلفة
- ✅ $5 مجانًا شهريًا
- ✅ كافي لـ demo وتجربة
- ✅ حوالي 500 ساعة تشغيل

## مشاكل شائعة

### "500 Error"
```bash
php artisan config:clear
php artisan cache:clear
```

### "Database connection failed"
تأكد من متغيرات MySQL في Variables

### "Storage not found"
```bash
php artisan storage:link
```

---

**للتفاصيل الكاملة**: اقرأ `RAILWAY_DEPLOYMENT.md`
