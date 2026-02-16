# ✅ Railway Deployment Checklist

## 📦 الملفات المجهزة

- ✅ `composer.json` - PHP 8.3
- ✅ `nixpacks.toml` - PHP 8.3 + Reverb support
- ✅ `Procfile` - Web + Reverb processes
- ✅ `railway.json` - Railway configuration
- ✅ `.env.railway` - Environment template
- ✅ `RAILWAY_CREDENTIALS.txt` - Generated keys (LOCAL ONLY)
- ✅ `RAILWAY_DEPLOYMENT.md` - Full guide
- ✅ `QUICK_START_RAILWAY.md` - Quick start

## 🚀 خطوات النشر (5 دقائق)

### 1. Railway Setup
- [ ] اذهب إلى https://railway.app
- [ ] سجل دخول بـ GitHub
- [ ] New Project → Deploy from GitHub
- [ ] اختر repository: HR-Genie

### 2. Add Database
- [ ] في المشروع: + New → Database → MySQL
- [ ] انتظر حتى يكتمل Setup

### 3. Environment Variables
- [ ] افتح `RAILWAY_CREDENTIALS.txt` (محلياً)
- [ ] اذهب إلى Railway → Settings → Variables
- [ ] انسخ والصق جميع المتغيرات
- [ ] Save

### 4. First Deploy
- [ ] انتظر حتى يكتمل Deploy الأول
- [ ] انسخ الـ URL من Railway (مثال: `your-app.up.railway.app`)

### 5. Update URLs
في Railway Variables، أضف/حدث:
- [ ] `APP_URL=https://your-app.up.railway.app`
- [ ] `REVERB_HOST=your-app.up.railway.app`
- [ ] `SANCTUM_STATEFUL_DOMAINS=your-app.up.railway.app`
- [ ] `SESSION_DOMAIN=.your-app.up.railway.app`

### 6. Redeploy
- [ ] اضغط على "Redeploy" في Railway
- [ ] انتظر حتى يكتمل

### 7. Test
- [ ] افتح الموقع: `https://your-app.up.railway.app`
- [ ] سجل حساب جديد
- [ ] جرب الدردشة (Chat)
- [ ] تأكد من تسجيل الدخول/الخروج

## 🔍 Verification

### الموقع يعمل؟
```
✅ https://your-app.up.railway.app
```

### الدردشة تعمل؟
- افتح صفحة Chat
- أرسل رسالة
- يجب أن تظهر فوراً (real-time)

### Logs نظيفة؟
- Railway Dashboard → Deployments → View Logs
- لا توجد أخطاء حمراء

## 🆘 استكشاف الأخطاء

### 500 Error
```bash
# في Railway Variables:
APP_DEBUG=true
LOG_LEVEL=debug
# Redeploy وراجع Logs
```

### Database Error
- تأكد من MySQL plugin مضاف
- تأكد من Railway ربط المتغيرات تلقائياً

### Chat لا يعمل
- تأكد من `BROADCAST_CONNECTION=reverb`
- تأكد من `REVERB_HOST` صحيح
- راجع Reverb logs في Railway

### Session/Login مشاكل
- تأكد من `SESSION_DOMAIN` و `SANCTUM_STATEFUL_DOMAINS`
- تأكد من `SESSION_SECURE_COOKIE=true`

## 📚 الملفات المرجعية

- **Quick Start**: `QUICK_START_RAILWAY.md`
- **Full Guide**: `RAILWAY_DEPLOYMENT.md`
- **Credentials**: `RAILWAY_CREDENTIALS.txt` (محلي فقط)

## 🎉 بعد النشر الناجح

- [ ] احذف `RAILWAY_CREDENTIALS.txt` من جهازك
- [ ] فعّل MySQL Backups في Railway
- [ ] راقب Usage في Railway Dashboard
- [ ] (اختياري) أضف Custom Domain

---

**ملاحظة**: Railway يوفر:
- ✅ SSL مجاني
- ✅ MySQL مجاني (500MB)
- ✅ Auto-deploy من GitHub
- ✅ Environment Variables آمنة
