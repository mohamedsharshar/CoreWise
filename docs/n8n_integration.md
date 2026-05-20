# ربط موقعك مع n8n (CoreWise chat)

خطوات سريعة لإعداد الربط بين الموقع ووركفلو n8n الموجود في `n8n/CoreWise_Support_Chatbot_Improved.json`:

1) فعل الـ workflow في واجهة n8n — أضفت الآن Webhook node باسم `Webhook` برقم الهوك التالي داخل الملف:

   - بعد تعديل الملف، استورد `n8n/CoreWise_Support_Chatbot_Improved.json` من جديد داخل n8n أو استبدل الـ workflow الحالي به. التعديل لن يظهر في الـ instance الجاري إلا بعد إعادة الاستيراد.

   - Workflow id: `TBMZlXParvneUP6u` (موجود في نفس الملف)
   - Webhook id: `4d9b8f06-8f2a-4a3e-9c1a-2b7f1f0a9c12`

   رابط الويب هوك الكامل سيكون على الشكل التالي:

   `https://your-n8n.example.com/webhook/TBMZlXParvneUP6u/4d9b8f06-8f2a-4a3e-9c1a-2b7f1f0a9c12`

   إذا بتجرب محلياً على نفس الجهاز، ممكن تستخدم الرابط اللي إديتهولنا:

   `http://localhost:5678/webhook/corewise-chat`

   (تم اختبار هذا العنوان من قِبلي — ن8ن ردّ: `{"message":"Workflow was started"}`)

2) أضف القيم التالية في ملف `.env` على السيرفر:

   - `N8N_COREWISE_CHAT_WEBHOOK_URL` = رابط الويب هوك الكامل من الخطوة (1)
   - (اختياري) `N8N_INTEGRATION_KEY` = مفتاح سري تستخدمه لحماية الـ endpoint

3) ملفات تم إضافتها في المشروع:

   - [app/Http/Controllers/CorewiseChatController.php](app/Http/Controllers/CorewiseChatController.php#L1) — بروكسي يمرر الطلبات لـ n8n ويتحقق من المفتاح إذا موجود.
   - [routes/api.php](routes/api.php#L1) — route `POST /api/corewise-chat` مضاف.
   - [public/js/corewise-chat-widget.js](public/js/corewise-chat-widget.js#L1) — ملف واجهة بسيط لإرسال الرسائل من الصفحة.

4) كيفية الاستخدام في الواجهة:

   - أضف مكان للـ widget في الـ HTML: `<div id="corewise-chat"></div>`
   - ضمّن السكربت في القالب قبل `</body>`:

```html
<script src="/js/corewise-chat-widget.js"></script>
<script>
  CorewiseChat.init({ container: '#corewise-chat', integrationKey: 'OPTIONAL_CLIENT_KEY' });
</script>
```

5) أمن وقيود:

   - يفضل تعيين `N8N_INTEGRATION_KEY` ثم تمريره من الواجهة عبر الهيدر `X-CHAT-KEY` أو كـ `integrationKey` في الأكواد.
   - لا تخلط بينه وبين `N8N_WEBHOOK_URL` لأن هذا المتغير مستخدم حالياً لمسارات n8n أخرى مثل ATS.
   - الشات الآن يرسل `sessionId` تلقائياً من المتصفح ويحفظه في `localStorage` عشان الميموري يفضل ثابت بين الرسائل.
   - راجع سياسة CORS على سيرفر n8n إذا كنت تتصل مباشرة من المتصفح. الحل المقترح هنا هو استخدام الـ proxy (`/api/corewise-chat`) لمنع مشاكل CORS.

6) اختبار:

   - شغّل الـ workflow في n8n، املأ `N8N_COREWISE_CHAT_WEBHOOK_URL`، ثم افتح الصفحة وجرب إرسال سؤال من الـ widget.

إذا تحب أقدر أضيف نسخة Blade/Livewire للـ widget أو أعمل نسخة مزيَّنة بالستايلاين المطلوبة عندك.
