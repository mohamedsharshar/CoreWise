# دليل تشغيل HR Genie على Laravel Cloud

الدليل ده عملي وسريع لتجهيز المشروع على Laravel Cloud بعد نقلك من Railway.

## 1) ليه الأمر مش شغال في الصورة؟

الرسالة:
"You cannot run commands while the environment is hibernating"

ده معناه إن الـ Environment داخل وضع Hibernation، وLaravel Cloud بيوقف وقتها:

- Commands
- Queue workers
- Background processes
- Scheduler

### الحل السريع

1. افتح رابط الموقع مرة واحدة علشان يصحى الـ Environment.
2. أو من Dashboard اضغط Wake up environment.
3. بعد ما الحالة تبقى Running، شغل الأوامر عادي من تبويب Commands.

> ملاحظة: أول صحوة ممكن تاخد من 5 لـ 20 ثانية.

---

## 2) تجهيز الموارد المطلوبة (Resources)

من شاشة Environment Canvas:

1. Database: اربط Laravel MySQL (نفس الـ region).
2. WebSockets: اربط Laravel Cloud WebSockets (Reverb) لو محتاج الشات اللحظي.
3. Object Storage: اربطه لو عايز الملفات والمرفقات تفضل دايمًا.

## 3) متغيرات البيئة المهمة

استخدم الملف المرجعي:

- `.env.laravel-cloud.example`

أهم القيم:

- `APP_ENV=production`
- `APP_DEBUG=false`
- `DB_CONNECTION=mysql`
- `SESSION_DRIVER=database`
- `CACHE_STORE=database`
- `QUEUE_CONNECTION=database`
- `BROADCAST_CONNECTION=reverb`

### مهم جدًا

- متغيرات `DB_*` غالبًا Laravel Cloud بيحقنها تلقائي بعد ربط الداتابيز.
- متغيرات `REVERB_*` و `VITE_REVERB_*` بتتحط تلقائي بعد ربط WebSockets.

---

## 4) Build Commands (في Laravel Cloud)

حط دول في Deployments > Build commands:

```bash
composer install --no-dev --optimize-autoloader --no-interaction
npm ci
npm run build
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

## 5) Deploy Commands

حط دول في Deployments > Deploy commands:

```bash
php artisan migrate --force
```

ولو أول مرة وعايز بيانات تجريبية:

```bash
php artisan db:seed --force
```

> يفضل تستخدم `db:seed` مرة أولى فقط أو عند الحاجة.

---

## 6) تشغيل الـ Queue (ضروري)

من App cluster > Background processes:

1. New background process
2. نوعه Queue worker
3. Command:

```bash
php artisan queue:work --sleep=3 --tries=3 --timeout=120
```

بعدها Save + Deploy.

---

## 7) تشغيل الشات اللحظي (Reverb)

لو هتستخدم شات real-time:

1. اتأكد إن WebSockets resource متربط.
2. اتأكد إن `BROADCAST_CONNECTION=reverb`.
3. اعمل Redeploy.

مش محتاج تشغل `php artisan reverb:start` يدويًا لو بتستخدم WebSockets managed من Laravel Cloud.

---

## 8) التخزين والملفات (مهم)

في Laravel Cloud، filesystem المحلي مؤقت (ephemeral).

لو عندك مرفقات شات/مستندات:

1. اربط Object Storage.
2. خلي:

```env
FILESYSTEM_DISK=s3
```

بدون Object Storage الملفات ممكن تختفي بعد redeploy.

---

## 9) ترتيب التنفيذ المقترح دلوقتي

1. Wake up environment.
2. اربط Database + WebSockets (ولو تحتاج ملفات: Object Storage).
3. ظبط Environment Variables.
4. ظبط Build/Deploy commands.
5. اعمل Deploy.
6. أضف Queue worker.
7. اختبر:
   - Login/Register
   - إرسال رسالة شات
   - Job في الـ queue

---

## 10) Checklist سريعة

- [ ] الحالة مش Hibernating وقت التنفيذ
- [ ] الداتابيز متربطة ونفس الريجن
- [ ] `php artisan migrate --force` اشتغل بنجاح
- [ ] Queue worker شغال
- [ ] Reverb resource متربط (لو محتاج real-time)
- [ ] `APP_DEBUG=false`
- [ ] مفيش secrets حقيقية محفوظة في ملفات المشروع
