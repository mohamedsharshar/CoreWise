# 🚀 Railway Deployment Guide - HR Genie

## خطوات النشر على Railway

### 1️⃣ إنشاء حساب على Railway
- اذهب إلى: https://railway.app
- سجل دخول باستخدام GitHub

### 2️⃣ إنشاء مشروع جديد
1. اضغط على "New Project"
2. اختر "Deploy from GitHub repo"
3. اختر repository الخاص بك
4. Railway سيبدأ في الـ build تلقائياً

### 3️⃣ إضافة قاعدة بيانات MySQL
1. في نفس المشروع، اضغط على "+ New"
2. اختر "Database" → "Add MySQL"
3. Railway سيضيف MySQL تلقائياً ويربطها بالتطبيق

### 4️⃣ إضافة المتغيرات البيئية (Environment Variables)

اذهب إلى Settings → Variables وأضف:

#### المتغيرات الأساسية:
```bash
APP_NAME=HR Genie
APP_ENV=production
APP_DEBUG=false
APP_KEY=base64:YOUR_KEY_HERE
```

#### لتوليد APP_KEY محلياً:
```bash
php artisan key:generate --show
```

#### إعدادات Reverb (للدردشة):
```bash
BROADCAST_CONNECTION=reverb

REVERB_APP_ID=hr-genie
REVERB_APP_KEY=your-random-key
REVERB_APP_SECRET=your-random-secret
REVERB_SCHEME=https
REVERB_PORT=443

REVERB_SERVER_HOST=0.0.0.0
REVERB_SERVER_PORT=8080
```

#### لتوليد Reverb Keys:
```bash
# في terminal محلي
php artisan reverb:install
# سيظهر لك APP_KEY و SECRET
```

#### إعدادات الأمان:
```bash
SESSION_DRIVER=database
SESSION_SECURE_COOKIE=true
SESSION_HTTP_ONLY=true
SESSION_SAME_SITE=lax
```

### 5️⃣ تحديث APP_URL و REVERB_HOST

بعد ما Railway يديك الـ domain:
1. انسخ الـ URL (مثال: `your-app.up.railway.app`)
2. حدث المتغيرات:
```bash
APP_URL=https://your-app.up.railway.app
REVERB_HOST=your-app.up.railway.app
SANCTUM_STATEFUL_DOMAINS=your-app.up.railway.app
SESSION_DOMAIN=.your-app.up.railway.app
```

### 6️⃣ إعادة Deploy
- بعد إضافة المتغيرات، اضغط على "Redeploy"
- أو اعمل push جديد على GitHub

### 7️⃣ التحقق من التشغيل

#### تحقق من الموقع:
```
https://your-app.up.railway.app
```

#### تحقق من Reverb (WebSocket):
```
https://your-app.up.railway.app:443
```

### 8️⃣ مراقبة الـ Logs
- في Railway Dashboard → Deployments → View Logs
- تابع أي أخطاء في:
  - Build logs
  - Deploy logs
  - Application logs

---

## 🔧 استكشاف الأخطاء

### مشكلة: Database Connection Failed
**الحل:**
- تأكد من إضافة MySQL plugin
- تأكد من أن Railway ربط المتغيرات تلقائياً
- راجع Variables: `MYSQLHOST`, `MYSQLPORT`, إلخ

### مشكلة: 500 Error
**الحل:**
```bash
# في Variables أضف:
APP_DEBUG=true
LOG_LEVEL=debug
```
- راجع الـ logs
- بعد حل المشكلة، ارجع `APP_DEBUG=false`

### مشكلة: الدردشة لا تعمل
**الحل:**
- تأكد من `BROADCAST_CONNECTION=reverb`
- تأكد من إعدادات Reverb صحيحة
- تأكد من `REVERB_HOST` يطابق domain الفعلي
- راجع logs: `php artisan reverb:start`

### مشكلة: Session/Login لا يعمل
**الحل:**
```bash
SESSION_DOMAIN=.your-app.up.railway.app
SANCTUM_STATEFUL_DOMAINS=your-app.up.railway.app
SESSION_SECURE_COOKIE=true
```

---

## 📝 ملاحظات مهمة

1. **قاعدة البيانات**: Railway MySQL مجاني لحد 500MB
2. **الدردشة**: Reverb يعمل على نفس الـ container
3. **SSL**: Railway يوفر SSL مجاني تلقائياً
4. **Custom Domain**: يمكنك ربط domain خاص من Settings
5. **Backups**: فعّل automatic backups من MySQL settings

---

## 🎯 الخطوات السريعة (TL;DR)

```bash
# 1. Push الكود على GitHub
git add .
git commit -m "Prepare for Railway deployment"
git push

# 2. في Railway:
- New Project → Deploy from GitHub
- Add MySQL Database
- Add Environment Variables (من .env.railway)
- Update APP_URL و REVERB_HOST
- Redeploy

# 3. Done! 🎉
```

---

## 📞 الدعم

إذا واجهت أي مشكلة:
1. راجع Railway Logs
2. راجع Laravel Logs: `storage/logs/laravel.log`
3. تأكد من جميع المتغيرات البيئية صحيحة
