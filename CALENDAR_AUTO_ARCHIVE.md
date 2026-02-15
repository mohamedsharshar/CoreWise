# أرشفة الأحداث القديمة تلقائيًا (Calendar Auto-Archive)

## المشكلة
الـ meetings والأحداث اللي تاريخها عدى بتفضل موجودة في التقويم وبتزحم الواجهة.

## الحل المطبق

### 1. Soft Delete للأحداث القديمة
- الأحداث اللي تاريخها عدى بتتحذف تلقائيًا (soft delete)
- الموظفين العاديين مش بيشوفوها
- HR/Admin بيقدروا يشوفوها ويسترجعوها

### 2. Command للأرشفة التلقائية
- **Command**: `php artisan calendar:archive-old-events`
- **الوظيفة**: بيشتغل تلقائيًا كل يوم الساعة 3 صباحًا
- **الآلية**: 
  - بيدور على كل الأحداث اللي تاريخها قبل اليوم
  - بيعمل soft delete (أرشفة)
  - الأحداث مش بتتحذف نهائيًا، بس بتختفي من الموظفين

### 3. صفحة الأحداث المؤرشفة (للـ HR/Admin فقط)
- **Route**: `/dashboard/calendar/archived`
- **الصلاحية**: HR/Admin فقط
- **المميزات**:
  - عرض كل الأحداث المؤرشفة
  - استرجاع أي حدث
  - حذف نهائي للأحداث

## كيفية الاستخدام

### تشغيل الأرشفة يدويًا
```bash
# أرشفة الأحداث اللي تاريخها قبل اليوم
php artisan calendar:archive-old-events

# أرشفة الأحداث اللي تاريخها قبل 7 أيام
php artisan calendar:archive-old-events --days=7

# إعادة أرشفة الأحداث المؤرشفة بالفعل
php artisan calendar:archive-old-events --force
```

### التأكد من الـ Scheduled Task
```bash
php artisan schedule:list
```

## API Endpoints

### 1. عرض الأحداث المؤرشفة (HR/Admin)
```
GET /dashboard/calendar/archived?date=2026-02-15
```

### 2. استرجاع حدث مؤرشف (HR/Admin)
```
POST /dashboard/calendar/{event_id}/restore
```

### 3. حذف حدث نهائيًا (HR/Admin)
```
DELETE /dashboard/calendar/{event_id}/force
```

## الفرق بين الموظف العادي والـ HR

### الموظف العادي
- ✅ يشوف الأحداث القادمة والحالية فقط
- ❌ مش بيشوف الأحداث المؤرشفة
- ✅ يقدر يحذف الأحداث اللي هو عاملها (soft delete)

### HR/Admin
- ✅ يشوف كل الأحداث (حتى المؤرشفة)
- ✅ يقدر يدخل على صفحة الأحداث المؤرشفة
- ✅ يقدر يسترجع أي حدث مؤرشف
- ✅ يقدر يحذف الأحداث نهائيًا من قاعدة البيانات

## سيناريوهات الاستخدام

### السيناريو 1: موظف عادي
- اليوم: 15 فبراير 2026
- الأحداث:
  - Meeting يوم 10 فبراير → مش ظاهر (تم أرشفته)
  - Meeting يوم 15 فبراير → ظاهر
  - Meeting يوم 20 فبراير → ظاهر

### السيناريو 2: HR/Admin
- اليوم: 15 فبراير 2026
- الأحداث في التقويم العادي:
  - Meeting يوم 10 فبراير → ظاهر (مع علامة "مؤرشف")
  - Meeting يوم 15 فبراير → ظاهر
  - Meeting يوم 20 فبراير → ظاهر
- الأحداث في صفحة الأرشيف:
  - كل الأحداث المؤرشفة مع إمكانية الاسترجاع

### السيناريو 3: استرجاع حدث
- HR يدخل على صفحة الأحداث المؤرشفة
- يختار حدث معين
- يضغط "استرجاع"
- الحدث يرجع يظهر للجميع تاني

## المميزات

✅ **واجهة نظيفة**: الموظفين بيشوفوا الأحداث القادمة بس  
✅ **أرشفة آمنة**: الأحداث مش بتتحذف نهائيًا  
✅ **مرونة للـ HR**: يقدروا يرجعوا لأي حدث قديم  
✅ **تلقائي**: مش محتاج تدخل يدوي  
✅ **قابل للتخصيص**: تقدر تحدد بعد كام يوم يتم الأرشفة  

## الإعدادات

### تعديل وقت الأرشفة
في ملف `routes/console.php`:
```php
// تشغيل الأرشفة الساعة 3 صباحًا
Schedule::command('calendar:archive-old-events')->daily()->at('03:00');

// أو تشغيلها كل أسبوع
Schedule::command('calendar:archive-old-events')->weekly();
```

### تعديل مدة الأرشفة
```bash
# أرشفة الأحداث اللي تاريخها قبل 30 يوم
php artisan calendar:archive-old-events --days=30
```

## الملاحظات المهمة

1. الأحداث المؤرشفة مش بتتحذف من قاعدة البيانات
2. الـ soft delete بيضيف `deleted_at` timestamp
3. HR/Admin يقدروا يشوفوا الأحداث المؤرشفة في التقويم العادي
4. الموظفين العاديين مش بيشوفوا أي حدث مؤرشف
5. الأرشفة بتحصل تلقائيًا كل يوم

## الملفات المضافة/المعدلة

1. `database/migrations/2026_02_15_114845_add_soft_deletes_to_calendar_events.php` - إضافة soft deletes
2. `app/Models/CalendarEvent.php` - إضافة SoftDeletes trait
3. `app/Console/Commands/ArchiveOldCalendarEvents.php` - Command للأرشفة
4. `app/Http/Controllers/CalendarController.php` - إضافة methods للأرشيف
5. `routes/web.php` - إضافة routes جديدة
6. `routes/console.php` - جدولة الـ command
7. `lang/ar/calendar.php` - إضافة ترجمات عربية
8. `lang/en/calendar.php` - إضافة ترجمات إنجليزية

## تشغيل الـ Migration

```bash
php artisan migrate
```

## الاختبار

```bash
# اختبار الأرشفة
php artisan calendar:archive-old-events

# عرض الأحداث المؤرشفة (كـ HR)
# افتح: /dashboard/calendar/archived
```
