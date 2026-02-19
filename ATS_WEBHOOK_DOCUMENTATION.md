# نظام تتبع المتقدمين (ATS) - توثيق Webhook

## نظرة عامة
تم إنشاء نظام ATS (Applicant Tracking System) لتتبع المتقدمين للوظائف في الشركة. النظام متاح فقط لمستخدمي HR.

## Webhook Endpoint

### URL
```
POST https://u4371-156-198-100-143.ngrok-free.app/webhook-test/ats/apply
```

### المعاملات المطلوبة

| المعامل | النوع | مطلوب | الوصف |
|---------|------|-------|-------|
| name | string | نعم | اسم المتقدم (حد أقصى 255 حرف) |
| email | string | نعم | البريد الإلكتروني للمتقدم |
| phone | string | لا | رقم الهاتف (حد أقصى 50 حرف) |
| position | string | نعم | الوظيفة المتقدم لها (حد أقصى 255 حرف) |
| resume | file | لا | السيرة الذاتية (PDF, DOC, DOCX - حد أقصى 5MB) |
| cover_letter | text | لا | رسالة التغطية |
| company_id | integer | نعم | معرف الشركة |

### مثال على الطلب (cURL)

```bash
curl -X POST https://u4371-156-198-100-143.ngrok-free.app/webhook-test/ats/apply \
  -F "name=أحمد محمد" \
  -F "email=ahmed@example.com" \
  -F "phone=01234567890" \
  -F "position=مطور برمجيات" \
  -F "cover_letter=أنا مهتم بالعمل في شركتكم..." \
  -F "company_id=1" \
  -F "resume=@/path/to/resume.pdf"
```

### مثال على الطلب (JavaScript/Fetch)

```javascript
const formData = new FormData();
formData.append('name', 'أحمد محمد');
formData.append('email', 'ahmed@example.com');
formData.append('phone', '01234567890');
formData.append('position', 'مطور برمجيات');
formData.append('cover_letter', 'أنا مهتم بالعمل في شركتكم...');
formData.append('company_id', '1');
formData.append('resume', fileInput.files[0]);

fetch('https://u4371-156-198-100-143.ngrok-free.app/webhook-test/ats/apply', {
  method: 'POST',
  body: formData
})
.then(response => response.json())
.then(data => console.log(data));
```

### الاستجابة الناجحة (201)

```json
{
  "success": true,
  "message": "تم استلام الطلب بنجاح",
  "applicant_id": 1
}
```

### الاستجابة في حالة الخطأ (500)

```json
{
  "success": false,
  "message": "حدث خطأ في معالجة الطلب",
  "error": "تفاصيل الخطأ"
}
```

### الاستجابة في حالة خطأ التحقق (422)

```json
{
  "message": "The given data was invalid.",
  "errors": {
    "email": ["The email field is required."],
    "name": ["The name field is required."]
  }
}
```

## حالات المتقدم

| الحالة | الوصف |
|--------|-------|
| new | متقدم جديد (الحالة الافتراضية) |
| reviewing | قيد المراجعة |
| shortlisted | في القائمة المختصرة |
| interview | مقابلة |
| rejected | مرفوض |
| hired | تم التوظيف |

## الوصول إلى النظام

### للـ HR فقط:
- عرض جميع المتقدمين: `/dashboard/hr/ats`
- عرض تفاصيل متقدم: `/dashboard/hr/ats/{id}`
- تحديث حالة متقدم: `POST /dashboard/hr/ats/{id}/status`
- تحميل السيرة الذاتية: `/dashboard/hr/ats/{id}/resume`
- حذف متقدم: `DELETE /dashboard/hr/ats/{id}`

## الميزات

1. ✅ استقبال طلبات التوظيف عبر Webhook
2. ✅ تخزين السير الذاتية
3. ✅ تتبع حالة المتقدمين
4. ✅ إحصائيات شاملة
5. ✅ بحث وفلترة
6. ✅ إدارة كاملة للمتقدمين
7. ✅ سجل المراجعات

## ملاحظات مهمة

- الـ endpoint عام ولا يحتاج authentication
- يتم حفظ السير الذاتية في `storage/app/public/resumes`
- يتم تسجيل جميع الطلبات في الـ logs
- الحالة الافتراضية للمتقدم الجديد هي "new"
- المصدر الافتراضي هو "automation"

## الأمان

للحماية، يمكنك إضافة:
1. API Token في الـ headers
2. IP Whitelist
3. Rate Limiting

مثال على إضافة Token:

```php
// في AtsController.php - webhookApply method
$token = $request->header('X-API-Token');
if ($token !== config('app.ats_webhook_token')) {
    return response()->json(['error' => 'Unauthorized'], 401);
}
```

## الدعم

للمساعدة أو الإبلاغ عن مشاكل، يرجى التواصل مع فريق التطوير.
