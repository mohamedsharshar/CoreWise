# دليل رفع المشروع على Laravel Cloud

## الخطوات المطلوبة:

### 1. Build Assets قبل الرفع
```bash
npm run build
```

### 2. تأكد من ملف .env على Laravel Cloud
يجب أن يحتوي على:
```env
# Application
APP_ENV=production
APP_DEBUG=false
APP_URL=https://hr-genie.free.laravel.cloud

# Reverb (WebSocket)
BROADCAST_CONNECTION=reverb
REVERB_APP_ID=10001
REVERB_APP_KEY=GmUm17OQuaa23y8ZaVWq
REVERB_APP_SECRET=HGGmVFNXeGSCQEb63JcT
REVERB_HOST=ws-a19c9887-f1c2-4487-9595-39fcdf48bd1f-reverb.laravel.cloud
REVERB_PORT=443
REVERB_SCHEME=https

# Vite Variables (مهمة جداً!)
VITE_APP_NAME="${APP_NAME}"
VITE_REVERB_APP_KEY="${REVERB_APP_KEY}"
VITE_REVERB_HOST="${REVERB_HOST}"
VITE_REVERB_PORT="${REVERB_PORT}"
VITE_REVERB_SCHEME="${REVERB_SCHEME}"
```

### 3. على Laravel Cloud Dashboard:
1. اذهب إلى **Resources** → **WebSockets**
2. اضغط **Attach WebSocket Resource**
3. انسخ القيم الجديدة لـ `REVERB_*` وضعها في Environment Variables
4. تأكد من إضافة `VITE_*` variables أيضاً

### 4. بعد الرفع:
```bash
# على Laravel Cloud CLI
php artisan config:clear
php artisan cache:clear
php artisan view:clear
```

### 5. تأكد من:
- ✅ ملف `public/build/manifest.json` موجود
- ✅ ملفات `public/build/assets/*` موجودة
- ✅ Reverb WebSocket Resource متصل
- ✅ Environment Variables صحيحة

## المشاكل الشائعة:

### مشكلة: "Not used in any environments"
**الحل:** لازم تعمل `npm run build` قبل الرفع

### مشكلة: WebSocket connection failed
**الحل:** تأكد من:
1. Reverb Resource متصل على Laravel Cloud
2. `VITE_REVERB_*` variables موجودة في Environment
3. `REVERB_SCHEME=https` و `REVERB_PORT=443`

### مشكلة: Assets مش شغالة
**الحل:** 
```bash
npm run build
git add public/build -f
git commit -m "Add build assets"
git push
```

## للتطوير المحلي:

### Terminal 1:
```bash
php artisan serve
```

### Terminal 2:
```bash
php artisan reverb:start
```

### Terminal 3 (اختياري - للتطوير):
```bash
npm run dev
```

---

## ملاحظات مهمة:

1. **لا ترفع ملف `.env`** - استخدم Laravel Cloud Environment Variables
2. **Build Assets قبل كل Deploy** - `npm run build`
3. **تأكد من VITE variables** - لازم تكون موجودة في Production
4. **Reverb يحتاج Resource منفصل** على Laravel Cloud
