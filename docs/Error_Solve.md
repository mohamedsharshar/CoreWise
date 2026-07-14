# إصلاح 431 خطأ Larastan (Level 5)

Larastan وجدت 431 خطأ في المشروع. التحليل أظهر أن معظم الأخطاء تتكرر بأنماط محددة يمكن حلها بطرق موحدة.

## تصنيف الأخطاء

| النوع | العدد التقريبي | الحل |
|---|---|---|
| **API Resources `property.notFound`** | ~200 | إضافة `@mixin` أو `@property` PHPDoc للـ Resource classes |
| **Missing Relations `relationExistence`** | ~40 | إضافة الـ relations المفقودة في الـ Models |
| **`property.notFound` على Models** | ~50 | إضافة `@property` PHPDoc annotations |
| **Type Mismatch `argument.type`** | ~30 | إصلاح أنواع البيانات (casting) |
| **`nullsafe.neverNull`** | ~15 | تغيير `?->` لـ `->` |
| **`return.type`** | ~10 | تصحيح return type hints |
| **`env()` outside config** | 4 | نقل env() calls لملف config |
| **Unused methods** | ~5 | حذف أو تعليق الـ methods |
| **Logic errors (alwaysTrue/alwaysFalse)** | ~15 | إصلاح المنطق |
| **أخطاء أخرى متنوعة** | ~60 | حل كل حالة على حدة |

## الاستراتيجية

> [!IMPORTANT]
> الأخطاء كتيرة (431) فهنحلها على مراحل. كل مرحلة هنشتغل على نوع محدد من الأخطاء عشان نتجنب كسر أي حاجة.

### المرحلة 1: API Resources (الأكبر ~200 خطأ)
المشكلة: الـ Resource classes بتستخدم `$this->property` مباشرة بدون ما Larastan يعرف إن الـ Resource بيلف Model.

**الحل**: إضافة `@mixin` PHPDoc لكل Resource class عشان يعرف PHPStan إنه بيمثل Model معين.

الملفات المتأثرة:
- `AttendanceResource.php` → `@mixin \App\Models\Attendance`
- `CalendarEventResource.php` → `@mixin \App\Models\CalendarEvent`
- `ChatMessageResource.php` → `@mixin \App\Models\ChatMessage`
- `DocumentResource.php` → `@mixin \App\Models\Document`
- `LeaveRequestResource.php` → `@mixin \App\Models\LeaveRequest`
- `NotificationResource.php` → `@mixin \App\Models\Notification`
- `PayslipResource.php` → `@mixin \App\Models\Payslip`
- `UserResource.php` → `@mixin \App\Models\User`

---

### المرحلة 2: Missing Relations (~40 خطأ)
إضافة الـ relations المفقودة في الـ Models أو إضافة `@property` PHPDoc.

الملفات المتأثرة:
- `PayrollRun.php` → إضافة `payslips()` relation
- `Payslip.php` → إضافة `payrollRun()`, `user()`, `employeeSalary()` relations
- `Document.php` → إضافة `folder()`, `user()`, `accessPermissions()`, `sharedUsers()` relations
- `Applicant.php` → إضافة `user()`, `reviewer()` relations
- `DisciplinaryAction.php` → إضافة `employee()`, `actionBy()` relations
- `FinancialTransaction.php` → إضافة `user()` relation
- `Company.php` → إضافة `plan()` relation
- `DocumentFolder.php` → إضافة `sharedUsers()` relation
- `User.php` → إضافة `shifts()` relation

---

### المرحلة 3: Type Mismatches & Casting (~30 خطأ)
- `Otp.php:35` → `str_pad((string) $code, ...)`
- `WorkLocation.php:49-50` → `deg2rad((float) $lat)` 
- `TaskTimeLog.php:62` → `(int) round(...)` بدل float
- `Attendance.php:216` → `(int) round(...)` للـ early_leave_minutes
- `User.php:180` → cast `hire_date` properly قبل `diffInYears()`
- `AttendanceManager.php:167` → `floor((float) $value)`
- `ShiftManager.php:112` → `json_decode($json ?? '[]')`
- `RegisteredUserController.php` → تصحيح return types
- `SocialAuthController.php` → تصحيح return type و null check

---

### المرحلة 4: Nullsafe & Logic Issues (~30 خطأ)
- تغيير `?->` لـ `->` في الأماكن الي الـ type مش nullable
- إصلاح strict comparisons الي always true/false
- إصلاح `??` على values مش nullable

---

### المرحلة 5: env() outside config (4 أخطاء)
- نقل `env()` calls من `PaymobService.php` لملف config

---

### المرحلة 6: أخطاء متنوعة
- إصلاح unused methods
- إصلاح unresolvable types في closures
- إصلاح match arm issues في `Task.php`
- إصلاح `Attendance.php` status 'partial' not in enum

## خطة التحقق

### Automated Tests
```bash
.\vendor\bin\phpstan analyse --memory-limit=512M
```

بعد كل مرحلة هنشغل Larastan تاني عشان نتأكد إن العدد بينزل.

> [!WARNING]
> الملفات كتيرة جداً. هل تحب أبدأ فوراً ولا عندك أولويات معينة؟ مثلاً نبدأ بالأخطاء الحقيقية (type mismatches, missing relations) ونسيب الـ Resources للآخر لأنها مش بتأثر على الكود الفعلي؟
