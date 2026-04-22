# Task Auto Distribution (n8n)

هذا الملف يشرح Workflow:
- `Task Auto Distribution - Admin Review.json`

الهدف:
- توزيع عادل تلقائي للمهام على `employee` و `hr` بدون تحيز.
- الأدمن يراجع الخطة اولا (preview).
- بعد المراجعة، الأدمن ينفذ التوزيع فعليا (execute).

## قبل التشغيل

1. استورد ملف الـ workflow داخل n8n.
2. اربط بيانات MySQL في العقدتين:
   - `Get Eligible Users`
   - `Insert Tasks`
3. احذف القيم الافتراضية في `credentials` لو n8n اشتكى، ثم اختر الـ credential الحقيقي من واجهة n8n.
4. فعّل الـ workflow.

## Webhook Endpoint

- Method: `POST`
- Path: `task-auto-distribute`

يعني الرابط غالبا يكون:
- `https://YOUR_N8N_DOMAIN/webhook/task-auto-distribute`

## Payload (Preview فقط)

استخدم هذا payload للمراجعة قبل التنفيذ:

```json
{
  "company_id": 1,
  "admin_id": 1,
  "approved": false,
  "dry_run": true,
  "target_roles": ["employee", "hr"],
  "tasks": [
    {
      "title": "متابعة عميل - شركة النور",
      "description": "تأكيد المستندات والمتطلبات",
      "priority": "high",
      "category": "client_followup",
      "due_date": "2026-04-25",
      "preferred_role": "employee",
      "estimated_hours": 2.0
    },
    {
      "title": "مراجعة ملفات موظفين جدد",
      "description": "تدقيق بيانات العقود",
      "priority": "medium",
      "category": "hr_ops",
      "due_date": "2026-04-26",
      "preferred_role": "hr",
      "estimated_hours": 1.5
    }
  ]
}
```

الرد سيحتوي:
- `distribution` (قبل/بعد الحمل لكل شخص)
- `assignments` (كل مهمة رايحة لمين)
- `status: preview`

## Payload (Execute فعلي)

بعد المراجعة، نفس payload لكن:
- `approved: true`
- `dry_run: false`

```json
{
  "company_id": 1,
  "admin_id": 1,
  "approved": true,
  "dry_run": false,
  "target_roles": ["employee", "hr"],
  "tasks": [
    {
      "title": "متابعة عميل - شركة النور",
      "description": "تأكيد المستندات والمتطلبات",
      "priority": "high",
      "category": "client_followup",
      "due_date": "2026-04-25",
      "preferred_role": "employee",
      "estimated_hours": 2.0
    },
    {
      "title": "مراجعة ملفات موظفين جدد",
      "description": "تدقيق بيانات العقود",
      "priority": "medium",
      "category": "hr_ops",
      "due_date": "2026-04-26",
      "preferred_role": "hr",
      "estimated_hours": 1.5
    }
  ]
}
```

## منطق التوزيع

- يعتمد على الحمل الحالي: عدد المهام المفتوحة (`todo`, `in_progress`, `review`).
- يختار الشخص الاقل حملا اولا.
- يحترم `preferred_role` لو موجود (`hr` / `employee` / `any`).
- يستبعد الأدمن المرسل (`admin_id`) من الاستلام.

## ملاحظات مهمة

- هذا الـ workflow مصمم لسياسة مشروعك الحالية: الأدمن هو الذي يدير التوزيع.
- لو تريد مرحلة موافقة تفاعلية داخل n8n (زر Approve/Reject من Telegram/Email) اقدر ابني لك نسخة V2.
