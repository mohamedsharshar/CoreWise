# دليل إصلاح مشاكل WhatsApp في n8n Workflow

## المشاكل المكتشفة

### 1. خطأ Authorization
```
The provided authorization grant is invalid, expired, revoked...
```

**السبب**: الـ WhatsApp API credentials منتهية أو محتاجة إعادة تفويض

**الحل**:
1. افتح n8n
2. اذهب إلى **Credentials** من القائمة الجانبية
3. ابحث عن:
   - `WhatsApp account` (ID: yEasoceAIUH9fLwu)
   - `WhatsApp OAuth account` (ID: 5Vp5zPWLKwCgYeVh)
4. اضغط على كل واحد واختر **Test Connection**
5. إذا فشل، اضغط **Reconnect** أو **Re-authenticate**
6. اتبع خطوات إعادة التفويض مع Meta/Facebook

### 2. عدم وصول الرد على WhatsApp

**الأسباب المحتملة**:

#### أ. Phone Number ID غير صحيح
- تحقق من أن `phoneNumberId: 1048659494988056` صحيح
- اذهب إلى [Meta Business Suite](https://business.facebook.com/)
- **WhatsApp** → **API Setup** → تحقق من الـ Phone Number ID

#### ب. Webhook غير مفعّل
- في Meta Business Suite:
  - **WhatsApp** → **Configuration** → **Webhook**
  - تأكد أن الـ Webhook URL صحيح ومفعّل
  - الـ Webhook URL يجب أن يشير إلى n8n workflow webhook

#### ج. الـ Workflow غير Active
- في n8n، تأكد أن الـ workflow **Active** (الزر الأخضر في الأعلى)

### 3. مشاكل في الـ Output من الـ Agents

تم إصلاح:
- ✅ استبدال `.item.json` بـ `.first().json`
- ✅ إضافة fallbacks متعددة في `textBody`
- ✅ إضافة رسالة تأكيد في Email Agent

## خطوات التشخيص

### 1. اختبر الـ WhatsApp Trigger
```
1. افتح الـ workflow في n8n
2. اضغط على "WhatsApp Trigger" node
3. اضغط "Listen for Test Event"
4. أرسل رسالة على WhatsApp
5. تحقق من وصول البيانات
```

### 2. اختبر الـ Agents يدوياً
```
1. اضغط على أي Agent node (مثل Leave Agent)
2. اضغط "Execute Node"
3. تحقق من الـ output
4. تأكد أن الـ output يحتوي على "output" أو "message" أو "text"
```

### 3. اختبر WhatsApp Responder
```
1. اضغط على "WhatsApp Responder" node
2. في الـ Parameters، تحقق من:
   - phoneNumberId صحيح
   - recipientPhoneNumber يحتوي على رقم صحيح
   - textBody يحتوي على نص
3. اضغط "Execute Node"
```

## الإعدادات الصحيحة

### WhatsApp Responder Configuration
```json
{
  "operation": "send",
  "phoneNumberId": "1048659494988056",
  "recipientPhoneNumber": "={{ $json.recipientPhone || $('WhatsApp Trigger').first().json.messages[0].from }}",
  "textBody": "={{ $json.message || ($json.output && $json.output.message) || $json.output || $json.text }}"
}
```

### Agent Output Format
كل Agent يجب أن يرجع واحد من:
- `{ "output": "message text" }`
- `{ "message": "message text" }`
- `{ "text": "message text" }`
- `{ "output": { "message": "message text" } }` (مع Structured Output Parser)

## الأخطاء الشائعة

### 1. "Cannot read property 'from' of undefined"
**السبب**: الـ WhatsApp Trigger لم يرسل بيانات
**الحل**: تأكد من أن الـ Webhook مفعّل وأن الرسالة وصلت للـ trigger

### 2. "textBody is empty"
**السبب**: الـ Agent لم يرجع output صحيح
**الحل**: تحقق من الـ Agent prompt وتأكد أنه يطلب من الـ LLM إرجاع رسالة

### 3. "Phone number is invalid"
**السبب**: الرقم غير صحيح أو غير مسجل
**الحل**: تأكد من أن الرقم بصيغة E.164 (مثل: +201234567890)

## روابط مفيدة

- [Meta WhatsApp Business API Docs](https://developers.facebook.com/docs/whatsapp/cloud-api)
- [n8n WhatsApp Node Docs](https://docs.n8n.io/integrations/builtin/app-nodes/n8n-nodes-base.whatsapp/)
- [Meta Business Suite](https://business.facebook.com/)

## ملاحظات إضافية

1. **Rate Limits**: Meta لديها حدود على عدد الرسائل في اليوم
2. **Message Templates**: بعض الرسائل تحتاج templates معتمدة
3. **Business Verification**: تأكد من أن الـ Business Account معتمد
