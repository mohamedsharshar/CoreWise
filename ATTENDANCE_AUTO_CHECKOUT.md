# حل مشكلة نسيان تسجيل الخروج (Auto Check-out Solution)

## المشكلة
الموظفين بينسوا يعملوا تسجيل خروج (check-out) بعد ما يخلصوا الشيفت، وده بيخلي وقت الانصراف مش ظاهر أو مش متخزن.

## الحلول المتاحة

### 1. تسجيل خروج تلقائي ذكي (Smart Auto Check-out)
- **Command**: `php artisan attendance:auto-checkout`
- **الوظيفة**: بيشتغل تلقائيًا كل يوم الساعة 1 صباحًا
- **الآلية الذكية**: 
  - بيدور على آخر نشاط للموظف في النظام:
    - آخر task اشتغل عليه
    - آخر document فتحه أو عدله
    - آخر رسالة في الـ chat
    - أي نشاط تاني في النظام
  - بيحط وقت الانصراف = **آخر نشاط + 30 دقيقة** (قابل للتعديل)
  - لو مفيش نشاط، بيستخدم وقت نهاية الشيفت كـ fallback
  - بيتأكد إن وقت الانصراف مش أكبر من وقت نهاية الشيفت

**مثال:**
- الموظف عمل check-in الساعة 9:00 صباحًا
- آخر نشاط كان الساعة 3:30 عصرًا (شغل على task)
- الـ auto check-out هيحط وقت الانصراف = 4:00 عصرًا (3:30 + 30 دقيقة)
- إجمالي الساعات = 7 ساعات (نصف يوم)

### 2. تسجيل خروج يدوي من HR
- **API Endpoint**: `POST /dashboard/attendance/manual-checkout`
- **الصلاحية**: HR فقط
- **Parameters**:
  ```json
  {
    "attendance_id": 123,
    "check_out_time": "2026-02-15 17:00:00",
    "notes": "نسي الموظف تسجيل الخروج"
  }
  ```

### 3. تحديث وقت الانصراف من HR
- **API Endpoint**: `POST /dashboard/attendance/update-checkout`
- **الصلاحية**: HR فقط
- **الاستخدام**: لتعديل وقت انصراف موجود بالفعل
- **Parameters**:
  ```json
  {
    "attendance_id": 123,
    "check_out_time": "2026-02-15 18:00:00",
    "notes": "تعديل الوقت حسب طلب الموظف"
  }
  ```

### 4. عرض آخر نشاط للموظف (للـ HR)
- **API Endpoint**: `GET /dashboard/attendance/last-activity`
- **الصلاحية**: HR فقط
- **Parameters**:
  ```json
  {
    "user_id": 5,
    "date": "2026-02-15"
  }
  ```
- **Response**:
  ```json
  {
    "success": true,
    "last_activity": {
      "type": "task",
      "time": "2026-02-15 15:30:00",
      "description": "Task: إنهاء التقرير الشهري"
    },
    "recent_activities": [...],
    "suggested_checkout": "2026-02-15 16:00:00"
  }
  ```

## كيفية الاستخدام

### تشغيل Auto Check-out يدويًا
```bash
# للأمس (الوضع الافتراضي)
php artisan attendance:auto-checkout

# لليوم (للاختبار)
php artisan attendance:auto-checkout --force

# لموظف معين
php artisan attendance:auto-checkout --user=5
```

### التأكد من الـ Scheduled Task
```bash
php artisan schedule:list
```

### تشغيل الـ Scheduler (في Production)
أضف في crontab:
```bash
* * * * * cd /path-to-your-project && php artisan schedule:run >> /dev/null 2>&1
```

## الإعدادات المطلوبة

تأكد من وجود الإعدادات دي في جدول `attendance_settings`:
- `work_end_time`: وقت نهاية الشيفت (مثال: "17:00")
- `full_day_hours`: عدد ساعات اليوم الكامل (مثال: 8)
- `inactivity_threshold_minutes`: الدقائق اللي تتضاف بعد آخر نشاط (مثال: 30)

### تشغيل الـ Migration
```bash
php artisan migrate
```

## مميزات الحل الذكي

✅ **عادل**: بيحسب الوقت الفعلي اللي الموظف اشتغله  
✅ **دقيق**: بيستخدم آخر نشاط حقيقي في النظام  
✅ **مرن**: قابل للتعديل من الإعدادات  
✅ **شفاف**: بيسجل الطريقة المستخدمة في الـ notes  
✅ **آمن**: بيتأكد من صحة الأوقات قبل الحفظ  

## سيناريوهات الاستخدام

### السيناريو 1: موظف مشي قبل معاد الشيفت
- Check-in: 9:00 صباحًا
- آخر نشاط: 2:00 عصرًا
- Auto check-out: 2:30 عصرًا
- النتيجة: 5.5 ساعة (نصف يوم) ✓

### السيناريو 2: موظف اشتغل الشيفت كامل
- Check-in: 9:00 صباحًا
- آخر نشاط: 4:45 عصرًا
- Auto check-out: 5:00 عصرًا (وقت نهاية الشيفت)
- النتيجة: 8 ساعات (يوم كامل) ✓

### السيناريو 3: مفيش نشاط مسجل
- Check-in: 9:00 صباحًا
- آخر نشاط: لا يوجد
- Auto check-out: 5:00 عصرًا (fallback)
- النتيجة: 8 ساعات (يوم كامل)

## الملاحظات
- الـ Auto check-out بيشتغل على سجلات اليوم اللي فات فقط (ما عدا لو استخدمت --force)
- كل عملية بتتسجل في الـ notes field مع الطريقة المستخدمة
- HR يقدر يشوف آخر نشاط لأي موظف ويعدل الوقت لو محتاج
- التحقق من الصلاحيات بيتم تلقائيًا

## الملفات المضافة/المعدلة
1. `app/Console/Commands/AutoCheckOutMissing.php` - Command ذكي للتسجيل التلقائي
2. `app/Http/Controllers/AttendanceController.php` - إضافة methods جديدة
3. `routes/web.php` - إضافة routes جديدة
4. `routes/console.php` - جدولة الـ command
5. `database/migrations/2026_02_15_113631_add_inactivity_threshold_to_attendance_settings.php` - إعدادات جديدة
6. `lang/ar/attendance.php` - إضافة ترجمات عربية
7. `lang/en/attendance.php` - إضافة ترجمات إنجليزية

