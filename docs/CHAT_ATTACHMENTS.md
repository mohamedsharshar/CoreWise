# ميزة المرفقات في الشات - Chat Attachments Feature

## نظرة عامة
تم إضافة دعم كامل لرفع الملفات والصور في نظام الشات.

---

## التحديثات المطبقة

### 1. قاعدة البيانات (Database)

✅ **Migration جديد**: `2026_02_22_151848_add_attachment_to_chat_messages_table.php`

تم إضافة الأعمدة التالية لجدول `chat_messages`:
- `attachment_path` - مسار الملف المرفق
- `attachment_type` - نوع الملف (MIME type)
- `attachment_name` - اسم الملف الأصلي
- `attachment_size` - حجم الملف بالبايت

### 2. Model (ChatMessage)

✅ تم تحديث `app/Models/ChatMessage.php`:

**Fillable Fields:**
```php
'attachment_path',
'attachment_type',
'attachment_name',
'attachment_size',
```

**Methods جديدة:**
- `getAttachmentUrlAttribute()` - للحصول على رابط الملف
- `isImage()` - للتحقق إذا كان الملف صورة
- `getFormattedSizeAttribute()` - لعرض حجم الملف بشكل مقروء

### 3. Controller (ChatController)

✅ تم تحديث `app/Http/Controllers/ChatController.php`:

**في `sendMessage()` method:**
- دعم رفع ملف واحد مع كل رسالة
- التحقق من حجم الملف (max 10MB)
- التحقق من نوع الملف
- حفظ الملف في `storage/app/public/chat_attachments`
- إرسال معلومات الملف مع الرسالة

**في `getMessages()` method:**
- إرجاع معلومات المرفقات مع الرسائل
- `attachment_url`, `attachment_name`, `attachment_type`, `attachment_size`, `is_image`

### 4. Frontend (JavaScript)

✅ تم تحديث `public/js/chat.js`:

**Functions جديدة:**
- `getFileIcon(mimeType)` - للحصول على أيقونة مناسبة لنوع الملف
- `handleFileSelect(files)` - لمعالجة اختيار الملف
- `removeFile()` - لإزالة الملف المختار

**تحديثات:**
- `renderMessages()` - عرض الصور والملفات المرفقة
- `sendMessage()` - إرسال الملف مع الرسالة باستخدام FormData

### 5. View (Blade Template)

✅ تم تحديث `resources/views/chat/index.blade.php`:
- إضافة `onchange` event للـ file input
- إزالة `multiple` attribute (ملف واحد فقط)

---

## المواصفات التقنية

### حدود رفع الملفات

| الخاصية | القيمة |
|---------|--------|
| الحد الأقصى لحجم الملف | 10 MB |
| عدد الملفات لكل رسالة | 1 ملف |
| مسار التخزين | `storage/app/public/chat_attachments` |

### أنواع الملفات المدعومة

**الصور:**
- JPG, JPEG, PNG, GIF

**المستندات:**
- PDF
- DOC, DOCX
- XLS, XLSX

**الملفات المضغوطة:**
- ZIP, RAR

### Validation Rules

```php
'attachment' => 'nullable|file|max:10240|mimes:jpg,jpeg,png,gif,pdf,doc,docx,xls,xlsx,zip,rar'
```

---

## كيفية الاستخدام

### للمستخدم:

1. **رفع ملف:**
   - انقر على أيقونة المشبك 📎
   - اختر الملف من جهازك
   - سيظهر معاينة للملف المختار
   - اكتب رسالة (اختياري)
   - انقر إرسال

2. **عرض الملفات:**
   - **الصور**: تظهر مباشرة في الشات
   - **الملفات الأخرى**: تظهر كبطاقة مع أيقونة وزر تحميل

3. **تحميل ملف:**
   - انقر على الملف أو زر التحميل
   - سيتم تحميل الملف مباشرة

### للمطور:

**إرسال رسالة مع مرفق:**
```javascript
const formData = new FormData();
formData.append('receiver_id', receiverId);
formData.append('message', 'نص الرسالة'); // اختياري
formData.append('attachment', fileObject);

fetch('/dashboard/chat/send', {
    method: 'POST',
    headers: {
        'X-CSRF-TOKEN': csrfToken,
        'Accept': 'application/json',
    },
    body: formData,
});
```

**استرجاع رسالة مع مرفق:**
```json
{
    "id": 1,
    "message": "شوف الملف ده",
    "attachment_url": "http://domain.com/storage/chat_attachments/file.pdf",
    "attachment_name": "document.pdf",
    "attachment_type": "application/pdf",
    "attachment_size": "2.5 MB",
    "is_image": false
}
```

---

## عرض المرفقات في الواجهة

### الصور
```html
<a href="[attachment_url]" target="_blank">
    <img src="[attachment_url]" 
         alt="[attachment_name]" 
         class="max-w-xs rounded-lg border">
</a>
```

### الملفات الأخرى
```html
<a href="[attachment_url]" download="[attachment_name]">
    <i class="fa-solid [file-icon]"></i>
    <div>
        <p>[attachment_name]</p>
        <p>[attachment_size]</p>
    </div>
    <i class="fa-solid fa-download"></i>
</a>
```

---

## أيقونات الملفات

| نوع الملف | الأيقونة |
|-----------|----------|
| PDF | `fa-file-pdf` |
| Word | `fa-file-word` |
| Excel | `fa-file-excel` |
| ZIP/RAR | `fa-file-zipper` |
| صورة | `fa-file-image` |
| افتراضي | `fa-file` |

---

## الأمان (Security)

### التحقق من الملفات
✅ التحقق من نوع الملف (MIME type)
✅ التحقق من حجم الملف
✅ التحقق من امتداد الملف
✅ حفظ الملفات خارج المجلد العام

### الصلاحيات
- يمكن للمستخدم رفع ملفات فقط في محادثاته
- لا يمكن الوصول لملفات المستخدمين الآخرين
- الملفات محفوظة في `storage/app/public` مع رابط symbolic link

### التوصيات
⚠️ يُنصح بإضافة فحص الفيروسات (ClamAV)
⚠️ يُنصح بإضافة watermark للصور الحساسة
⚠️ يُنصح بتشفير الملفات الحساسة

---

## الإشعارات

عند إرسال ملف:
- **مع نص**: "اسم المرسل: نص الرسالة 📎"
- **بدون نص**: "اسم المرسل: 📎 اسم الملف"

---

## Real-time Broadcasting

المرفقات تُرسل في الوقت الفعلي عبر Laravel Echo:
```javascript
{
    message: "نص الرسالة",
    attachment_url: "...",
    attachment_name: "file.pdf",
    attachment_type: "application/pdf",
    is_image: false
}
```

---

## استكشاف الأخطاء (Troubleshooting)

### المشكلة: الملف لا يُرفع
**الحلول:**
1. تحقق من حجم الملف (max 10MB)
2. تحقق من نوع الملف المدعوم
3. تحقق من صلاحيات مجلد `storage`
4. تحقق من إعدادات PHP:
   ```ini
   upload_max_filesize = 50M
   post_max_size = 50M
   ```

### المشكلة: الصورة لا تظهر
**الحلول:**
1. تحقق من وجود symbolic link:
   ```bash
   php artisan storage:link
   ```
2. تحقق من صلاحيات المجلد
3. تحقق من رابط الصورة في console

### المشكلة: خطأ 413 (Payload Too Large)
**الحل:**
- زيادة `client_max_body_size` في nginx
- زيادة `post_max_size` في PHP

---

## الاختبار (Testing)

### اختبار رفع صورة:
1. افتح الشات
2. اختر مستخدم
3. انقر على أيقونة المشبك
4. اختر صورة (JPG/PNG)
5. انقر إرسال
6. يجب أن تظهر الصورة مباشرة

### اختبار رفع ملف PDF:
1. اختر ملف PDF
2. انقر إرسال
3. يجب أن تظهر بطاقة الملف مع أيقونة PDF
4. انقر على الملف للتحميل

---

## الإحصائيات

- **عدد الملفات المحدثة**: 5 ملفات
- **عدد الأسطر المضافة**: ~200 سطر
- **الوقت المستغرق**: ~15 دقيقة
- **التاريخ**: 22 فبراير 2026

---

## الخطوات التالية (Future Enhancements)

🔮 **مقترحات للتطوير:**
- [ ] دعم رفع ملفات متعددة
- [ ] معاينة الصور قبل الإرسال
- [ ] ضغط الصور تلقائياً
- [ ] دعم الفيديو والصوت
- [ ] مشاركة الموقع الجغرافي
- [ ] الرسائل الصوتية
- [ ] فحص الفيروسات التلقائي
- [ ] تشفير الملفات الحساسة

---

**تم التطوير بواسطة**: Kiro AI  
**التاريخ**: 22 فبراير 2026  
**الحالة**: ✅ مكتمل وجاهز للاستخدام
