# Attendance Monthly Report (n8n)

الملف:
- `Attendance Monthly Report - Auto + Icon Trigger.json`

## ماذا يفعل؟

1. **تلقائي شهريًا**: يعمل يوم 1 من كل شهر الساعة 08:00.
2. **يدوي من الأيقونة**: عند الضغط على أيقونة التقرير الشهري في لوحة الحضور، Laravel يضرب Webhook في n8n تلقائيًا.
3. يولّد JSON تقرير شهري للحضور.
4. يحفظ Snapshot في جدول:
   - `n8n_attendance_monthly_reports`

## بعد Import في n8n

1. اربط MySQL Credential في:
   - `Get Monthly Attendance`
   - `Save Report Snapshot`
2. فعّل الـ Workflow.
3. انسخ Webhook URL من عقدة `Icon Trigger Webhook`.
4. أضف القيمة في Laravel:

```env
N8N_ATTENDANCE_REPORT_WEBHOOK=https://YOUR_N8N_DOMAIN/webhook/attendance/monthly-report
N8N_AUTOMATION_TOKEN=your-secret-token
```

ثم:
- `php artisan config:clear`

## Payload من Laravel (يُرسل تلقائيًا عند الضغط على أيقونة التقرير)

```json
{
  "trigger_source": "icon_click",
  "company_id": 1,
  "admin_id": 1,
  "user_id": 12,
  "user_name": "Employee Name",
  "month": "2026-04",
  "approved": true,
  "dry_run": false,
  "automation_token": "local-n8n-token"
}
```

## التكامل الجديد (Email + Dashboard Notification)

الـ workflow الآن يستدعي Laravel webhook داخلي بعد حفظ التقرير:

- `POST /webhook/attendance/monthly-insights`

وظيفته:
- حساب كفاءة الموظف بناءً على الحضور والتأخير.
- تحديد حالة الأداء (ممتاز / جيد جدًا / مقبول / يحتاج تحسين).
- إنشاء Notification داخل الداشبورد لكل موظف.
- إرسال Email تلقائي للتنبيه أو التقدير حسب الأداء.
- إنشاء أرشيف شهري للمدير بصيغتي `CSV` و`PDF` داخل:
  - `storage/app/public/reports/attendance/{company_id}/{month}/`

الهيدر المستخدم للتحقق:
- `X-Automation-Token` ويطابق `N8N_AUTOMATION_TOKEN`.

## Notes

- التقرير داخل لوحة HR Genie سيظل يظهر فورًا من Laravel كما هو.
- استدعاء n8n يتم في الخلفية (non-blocking) حتى لا يعطّل واجهة المستخدم.
- snapshot ما زال يُحفظ في `n8n_attendance_monthly_reports` بالإضافة إلى إرسال الإيميل والإشعارات.
- يمكن تحميل التقرير يدويًا من واجهة الإدارة عبر:
  - `/dashboard/admin/attendance/export/monthly?month=YYYY-MM&format=csv`
  - `/dashboard/admin/attendance/export/monthly?month=YYYY-MM&format=pdf`
