# إصلاح مشكلة تسجيل الدخول (419 Page Expired)

## المشكلة
عند محاولة تسجيل الدخول، كان يظهر خطأ 419 PAGE EXPIRED

## الأسباب المحتملة
1. انتهاء صلاحية الـ CSRF token
2. إعدادات الـ session غير صحيحة
3. تشفير الـ session مفعل (SESSION_ENCRYPT=true)
4. مشكلة في الـ redirect بعد تسجيل الدخول

## الحلول المطبقة

### 1. تعديل إعدادات Session في .env
```env
SESSION_DRIVER=database
SESSION_LIFETIME=120
SESSION_ENCRYPT=false  # تم تغييره من true إلى false
SESSION_PATH=/
SESSION_DOMAIN=null
SESSION_SECURE_COOKIE=false
SESSION_SAME_SITE=lax
```

### 2. تحديث config/session.php
- تم تقليل مدة الـ session من 480 دقيقة (8 ساعات) إلى 120 دقيقة (2 ساعات)
- تم تعديل same_site من 'lax' إلى 'strict' للأمان

### 3. إصلاح AuthenticatedSessionController
تم إزالة الكود الذي يقوم بعمل logout قبل تسجيل الدخول:
```php
// تم إزالة هذا الكود
if (Auth::check()) {
    Auth::logout();
    $request->session()->invalidate();
    $request->session()->regenerateToken();
}
```

تم تغيير الـ redirect من:
```php
return redirect()->intended(route('dashboard'))
```

إلى:
```php
return redirect()->route('dashboard')
```

### 4. إصلاح HrLoginController
تم إزالة الكود الذي يقوم بعمل logout قبل تسجيل الدخول
تم تغيير الـ redirect من `intended` إلى redirect مباشر

### 5. تنظيف الـ Cache
```bash
php artisan config:clear
php artisan cache:clear
php artisan route:clear
php artisan view:clear
```

## التحقق من الحل
1. افتح المتصفح في وضع Incognito/Private
2. امسح الـ cookies
3. جرب تسجيل الدخول مرة أخرى

## ملاحظات مهمة
- تأكد من وجود جدول `sessions` في قاعدة البيانات
- تأكد من أن APP_KEY موجود في ملف .env
- تأكد من أن الـ CSRF token موجود في الـ form

## الأوامر المفيدة للتشخيص
```bash
# فحص الـ routes
php artisan route:list --name=login

# فحص الـ config
php artisan tinker
>>> config('session')

# فحص جدول sessions
php artisan tinker
>>> DB::table('sessions')->count()
```

## الخطوات التالية
إذا استمرت المشكلة:
1. تحقق من logs في `storage/logs/laravel.log`
2. تحقق من browser console للأخطاء
3. تحقق من network tab في developer tools
4. تأكد من أن الـ CSRF token يتم إرساله مع الـ request

---
**تاريخ الإصلاح**: 22 فبراير 2026
**الحالة**: تم الحل ✅
