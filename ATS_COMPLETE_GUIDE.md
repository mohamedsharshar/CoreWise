# دليل نظام تتبع المتقدمين (ATS) الكامل مع الذكاء الاصطناعي

## نظرة عامة
نظام ATS متكامل مع تحليل تلقائي للسير الذاتية باستخدام الذكاء الاصطناعي وترتيب المتقدمين تلقائياً.

---

## 🎯 الميزات الرئيسية

### 1. صفحة تقديم عامة للمتقدمين
- واجهة سهلة وجذابة
- رفع السيرة الذاتية (PDF, DOC, DOCX)
- تحليل تلقائي فوري بالـ AI
- رسالة تأكيد احترافية

### 2. تحليل ذكي بالـ AI
- تقييم تلقائي للسيرة الذاتية (0-100)
- حساب نسبة التطابق مع الوظيفة
- استخراج المهارات تلقائياً
- تحديد سنوات الخبرة
- استخراج المؤهل التعليمي

### 3. ترتيب تلقائي
- ترتيب المتقدمين حسب التقييم
- تصنيف تلقائي (جديد / قيد المراجعة / القائمة المختصرة)
- حساب ranking score شامل

### 4. لوحة تحكم HR
- عرض جميع المتقدمين مرتبين
- إحصائيات شاملة
- تفاصيل تحليل AI لكل متقدم
- إدارة كاملة للحالات

---

## 📍 الروابط المهمة

### للمتقدمين (عام - بدون تسجيل دخول):
```
https://your-domain.com/careers/apply
https://your-domain.com/careers/apply/{company-slug}
```

### للـ HR (يتطلب تسجيل دخول):
```
https://your-domain.com/dashboard/hr/ats
https://your-domain.com/dashboard/hr/ats/{applicant-id}
```

### Webhook للأتمتة:
```
POST https://your-domain.com/webhook-test/ats/apply
```

---

## 🚀 كيفية الاستخدام

### للمتقدمين:

1. **زيارة صفحة التقديم**
   ```
   https://your-domain.com/careers/apply
   ```

2. **ملء البيانات**
   - الاسم الكامل
   - البريد الإلكتروني
   - رقم الهاتف
   - الوظيفة المتقدم لها
   - رفع السيرة الذاتية
   - رسالة التغطية (اختياري)

3. **إرسال الطلب**
   - يتم رفع السيرة الذاتية
   - يبدأ تحليل AI تلقائياً
   - يتم حساب التقييم والترتيب
   - رسالة تأكيد فورية

4. **صفحة الشكر**
   - تأكيد استلام الطلب
   - معلومات عن الخطوات القادمة

---

### للـ HR:

1. **الوصول للنظام**
   - تسجيل الدخول كـ HR
   - الذهاب إلى "نظام تتبع المتقدمين (ATS)"

2. **عرض المتقدمين**
   - المتقدمين مرتبين حسب التقييم
   - عرض تقييم AI لكل متقدم
   - نسبة التطابق مع الوظيفة
   - الحالة الحالية

3. **تفاصيل المتقدم**
   - معلومات الاتصال
   - تحليل AI الكامل
   - المهارات المكتشفة
   - سنوات الخبرة
   - المؤهل التعليمي
   - تحميل السيرة الذاتية

4. **إدارة الحالات**
   - تحديث حالة المتقدم
   - إضافة ملاحظات
   - حذف المتقدم

---

## 🤖 تكامل الذكاء الاصطناعي

### كيف يعمل التحليل:

1. **رفع السيرة الذاتية**
   ```php
   $resumePath = $request->file('resume')->store('resumes', 'public');
   ```

2. **إرسال للـ AI Model**
   ```php
   $analysis = $this->aiAnalyzer->analyzeResume($resumePath, $position);
   ```

3. **استقبال النتائج**
   ```json
   {
     "score": 85,
     "match_percentage": 78,
     "skills": ["PHP", "Laravel", "JavaScript"],
     "experience_years": 5,
     "education": "بكالوريوس علوم حاسب",
     "recommendation": "shortlisted"
   }
   ```

4. **حساب الترتيب**
   ```php
   $rankingScore = ($score * 0.6) + ($matchPercentage * 0.4);
   ```

5. **تحديد الحالة التلقائية**
   - 80+ → القائمة المختصرة (shortlisted)
   - 60-79 → قيد المراجعة (reviewing)
   - أقل من 60 → جديد (new)

---

## 🔧 إعداد AI Model الخاص بك

### الخطوة 1: تحديث رابط الـ Webhook

في ملف `app/Services/AiResumeAnalyzer.php`:

```php
protected $webhookUrl;

public function __construct()
{
    // ضع رابط الـ AI Model الخاص بك هنا
    $this->webhookUrl = 'https://your-ai-model-url.com/analyze';
}
```

### الخطوة 2: تنسيق الطلب

الـ AI Model يجب أن يستقبل:
```
POST /analyze
Content-Type: multipart/form-data

Parameters:
- resume: file (السيرة الذاتية)
- job_position: string (الوظيفة)
- action: "analyze"
```

### الخطوة 3: تنسيق الاستجابة

الـ AI Model يجب أن يرجع:
```json
{
  "success": true,
  "score": 85,
  "match_percentage": 78,
  "skills": ["PHP", "Laravel", "JavaScript", "MySQL"],
  "experience_years": 5,
  "education": "بكالوريوس علوم حاسب",
  "strengths": ["خبرة قوية في Laravel", "مهارات قيادية"],
  "weaknesses": ["يحتاج تطوير في React"],
  "recommendation": "shortlisted"
}
```

---

## 📊 قاعدة البيانات

### جدول applicants

| العمود | النوع | الوصف |
|--------|------|-------|
| id | bigint | المعرف |
| company_id | bigint | معرف الشركة |
| name | string | اسم المتقدم |
| email | string | البريد الإلكتروني |
| phone | string | رقم الهاتف |
| position | string | الوظيفة |
| resume_path | string | مسار السيرة الذاتية |
| cover_letter | text | رسالة التغطية |
| status | enum | الحالة |
| source | string | المصدر (website/automation) |
| ai_score | integer | تقييم AI (0-100) |
| match_percentage | integer | نسبة التطابق (0-100) |
| ai_analysis | json | تفاصيل التحليل |
| skills | json | المهارات |
| experience_years | integer | سنوات الخبرة |
| education | string | المؤهل التعليمي |
| ranking_score | integer | نقاط الترتيب |
| notes | text | ملاحظات HR |
| applied_at | timestamp | تاريخ التقديم |
| reviewed_at | timestamp | تاريخ المراجعة |
| reviewed_by | bigint | من راجع |

---

## 🎨 التخصيص

### تخصيص الوظائف المتاحة

في `PublicJobApplicationController.php`:

```php
$availablePositions = [
    'مطور برمجيات',
    'مصمم جرافيك',
    'مدير مشروع',
    // أضف المزيد هنا
];
```

### تخصيص معايير الترتيب

في `AiResumeAnalyzer.php`:

```php
public function calculateRanking($analysis)
{
    $score = $analysis['score'] ?? 0;
    $matchPercentage = $analysis['match_percentage'] ?? 0;
    
    // عدل الأوزان حسب احتياجك
    $finalScore = ($score * 0.6) + ($matchPercentage * 0.4);
    
    // عدل الحدود
    if ($finalScore >= 80) {
        return 'shortlisted';
    } elseif ($finalScore >= 60) {
        return 'reviewing';
    } else {
        return 'new';
    }
}
```

---

## 🔐 الأمان

### حماية الـ Webhook

أضف في `AtsController.php`:

```php
public function webhookApply(Request $request)
{
    // التحقق من API Token
    $token = $request->header('X-API-Token');
    if ($token !== config('app.ats_api_token')) {
        return response()->json(['error' => 'Unauthorized'], 401);
    }
    
    // باقي الكود...
}
```

في `.env`:
```
ATS_API_TOKEN=your-secret-token-here
```

---

## 📈 الإحصائيات المتاحة

- إجمالي المتقدمين
- عدد المتقدمين الجدد
- عدد قيد المراجعة
- عدد القائمة المختصرة
- عدد المرفوضين
- متوسط تقييم AI
- توزيع المهارات
- توزيع سنوات الخبرة

---

## 🧪 الاختبار

### اختبار صفحة التقديم:
```bash
# زيارة الصفحة
https://your-domain.com/careers/apply

# ملء النموذج ورفع CV
# التحقق من استلام البيانات في لوحة HR
```

### اختبار الـ Webhook:
```bash
curl -X POST https://your-domain.com/webhook-test/ats/apply \
  -F "name=أحمد محمد" \
  -F "email=ahmed@test.com" \
  -F "phone=01234567890" \
  -F "position=مطور برمجيات" \
  -F "company_id=1" \
  -F "resume=@/path/to/test-cv.pdf"
```

---

## 🐛 استكشاف الأخطاء

### المشكلة: لا يتم تحليل السيرة الذاتية

**الحل:**
1. تحقق من رابط AI Model في `AiResumeAnalyzer.php`
2. تحقق من الـ logs: `storage/logs/laravel.log`
3. تأكد من أن الـ AI Model يعمل

### المشكلة: لا يظهر التقييم

**الحل:**
1. تحقق من أن الـ migration تم تشغيله
2. تحقق من أن الـ AI Model يرجع البيانات الصحيحة
3. راجع الـ fallback analysis

---

## 📞 الدعم

للمساعدة أو الإبلاغ عن مشاكل:
- راجع الـ logs في `storage/logs/`
- تحقق من الـ database
- راجع استجابة الـ AI Model

---

## ✅ Checklist للإطلاق

- [ ] تحديث رابط AI Model
- [ ] إضافة API Token للأمان
- [ ] تخصيص قائمة الوظائف
- [ ] اختبار صفحة التقديم
- [ ] اختبار تحليل AI
- [ ] اختبار لوحة HR
- [ ] إعداد Company Slug
- [ ] مراجعة الأذونات
- [ ] اختبار الإشعارات
- [ ] نشر الرابط للمتقدمين

---

## 🎉 جاهز للاستخدام!

النظام الآن جاهز بالكامل:
- ✅ صفحة تقديم عامة
- ✅ تحليل AI تلقائي
- ✅ ترتيب ذكي
- ✅ لوحة تحكم HR
- ✅ إحصائيات شاملة
- ✅ Webhook للأتمتة
