# تشخيص سريع لمشكلة WhatsApp

## الخطأ الحالي
```
The provided authorization grant is invalid, expired, revoked...
```

## الحل السريع (5 دقائق)

### 1. إعادة تفويض WhatsApp Credentials
```
1. افتح n8n
2. Credentials → WhatsApp account
3. اضغط "Test Connection"
4. إذا فشل → اضغط "Reconnect"
5. سجل دخول بحساب Meta/Facebook
6. وافق على الأذونات
```

### 2. تحقق من Phone Number ID
```
1. افتح Meta Business Suite: https://business.facebook.com/
2. WhatsApp → API Setup
3. انسخ Phone Number ID
4. في n8n workflow، افتح "WhatsApp Responder" node
5. تأكد أن phoneNumberId = نفس الرقم من Meta
```

### 3. تفعيل الـ Webhook
```
1. في Meta Business Suite:
   WhatsApp → Configuration → Webhook
2. Callback URL: [URL من n8n WhatsApp Trigger]
3. Verify Token: [نفس الـ token في n8n]
4. Subscribe to: messages
```

### 4. تفعيل الـ Workflow
```
1. في n8n، افتح الـ workflow
2. اضغط الزر "Active" في الأعلى (يجب أن يكون أخضر)
3. اضغط على "WhatsApp Trigger" node
4. اضغط "Listen for Test Event"
5. أرسل رسالة على WhatsApp للرقم المسجل
```

## اختبار سريع

### Test 1: WhatsApp Trigger
```
1. أرسل رسالة: "hello"
2. تحقق من وصول البيانات في n8n
3. إذا لم تصل → مشكلة في Webhook
```

### Test 2: Delegatory LLM
```
1. أرسل رسالة: "I need leave tomorrow"
2. تحقق من أن Delegatory LLM يرجع "1"
3. إذا لم يرجع → مشكلة في LLM
```

### Test 3: Leave Agent
```
1. أرسل رسالة: "I need leave tomorrow"
2. تحقق من أن Leave Agent يعمل
3. تحقق من الـ output
```

### Test 4: WhatsApp Responder
```
1. تحقق من أن WhatsApp Responder يستقبل البيانات
2. تحقق من أن textBody يحتوي على نص
3. تحقق من أن recipientPhoneNumber صحيح
```

## الأخطاء الشائعة وحلولها

| الخطأ | السبب | الحل |
|-------|-------|------|
| Authorization grant invalid | Credentials منتهية | إعادة تفويض |
| Cannot read property 'from' | Webhook لم يرسل بيانات | تفعيل Webhook |
| textBody is empty | Agent لم يرجع output | تحقق من Agent prompt |
| Phone number invalid | رقم غير صحيح | تحقق من Phone Number ID |

## إذا استمرت المشكلة

### تحقق من Logs
```
1. في n8n، افتح الـ workflow
2. اضغط "Executions" في الأعلى
3. افتح آخر execution
4. تحقق من الـ error في كل node
```

### تحقق من Meta Logs
```
1. Meta Business Suite → WhatsApp → Insights
2. تحقق من الـ API calls
3. تحقق من الـ errors
```

## معلومات الـ Credentials

### WhatsApp Account
- ID: `yEasoceAIUH9fLwu`
- Name: `WhatsApp account`
- Used in: WhatsApp Responder, download media nodes

### WhatsApp OAuth Account
- ID: `5Vp5zPWLKwCgYeVh`
- Name: `WhatsApp OAuth account`
- Used in: WhatsApp Trigger

## Phone Number ID
- Current: `1048659494988056`
- تحقق من صحته في Meta Business Suite
