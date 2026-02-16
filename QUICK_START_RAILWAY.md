# ⚡ Quick Start - Railway Deployment

## 🎯 الخطوات السريعة (5 دقائق)

### 1. Push الكود على GitHub
```bash
git add .
git commit -m "Ready for Railway deployment"
git push origin main
```

### 2. إنشاء مشروع على Railway
1. اذهب إلى: https://railway.app
2. سجل دخول بـ GitHub
3. New Project → Deploy from GitHub repo
4. اختر الـ repository

### 3. أضف MySQL Database
- في نفس المشروع: + New → Database → MySQL

### 4. أضف Environment Variables

انسخ والصق في Railway Variables:

```env
APP_NAME=HR Genie
APP_ENV=production
APP_DEBUG=false
APP_KEY=base64:GENERATE_THIS_LOCALLY

BROADCAST_CONNECTION=reverb

REVERB_APP_ID=hr-genie
REVERB_APP_KEY=GENERATE_THIS
REVERB_APP_SECRET=GENERATE_THIS
REVERB_SCHEME=https
REVERB_PORT=443
REVERB_SERVER_HOST=0.0.0.0
REVERB_SERVER_PORT=8080

SESSION_DRIVER=database
SESSION_SECURE_COOKIE=true
SESSION_HTTP_ONLY=true
SESSION_SAME_SITE=lax

CACHE_STORE=database
QUEUE_CONNECTION=database

LOG_CHANNEL=stack
LOG_LEVEL=error
```

### 5. توليد المفاتيح محلياً

```bash
# APP_KEY
php artisan key:generate --show

# Reverb Keys (استخدم أي random string generator)
# أو استخدم:
openssl rand -base64 32
```

### 6. بعد Deploy الأول

انسخ الـ URL من Railway (مثال: `your-app.up.railway.app`)

أضف/حدث المتغيرات:
```env
APP_URL=https://your-app.up.railway.app
REVERB_HOST=your-app.up.railway.app
SANCTUM_STATEFUL_DOMAINS=your-app.up.railway.app
SESSION_DOMAIN=.your-app.up.railway.app
```

### 7. Redeploy
اضغط على "Redeploy" في Railway

---

## ✅ تحقق من التشغيل

- الموقع: `https://your-app.up.railway.app`
- الدردشة: يجب أن تعمل تلقائياً
- Logs: راجعها من Railway Dashboard

---

## 🆘 مشاكل شائعة

**500 Error:**
- تأكد من `APP_KEY` موجود
- راجع الـ logs

**الدردشة لا تعمل:**
- تأكد من `BROADCAST_CONNECTION=reverb`
- تأكد من `REVERB_HOST` صحيح

**Login لا يعمل:**
- تأكد من `SESSION_DOMAIN` و `SANCTUM_STATEFUL_DOMAINS`

---

## 📚 للمزيد
راجع: `RAILWAY_DEPLOYMENT.md`
