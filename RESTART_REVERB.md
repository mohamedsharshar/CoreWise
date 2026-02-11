# 🔄 إعادة تشغيل Reverb Server

## ⚠️ مهم جداً!

لازم تعيد تشغيل Reverb server عشان التغييرات تشتغل!

## 📋 الخطوات:

### 1️⃣ أوقف Reverb Server الحالي
في الـ terminal اللي فيه Reverb شغال:
```
اضغط Ctrl+C
```

### 2️⃣ امسح الـ cache
```bash
php artisan config:clear
php artisan cache:clear
```

### 3️⃣ شغل Reverb مرة أخرى
```bash
php artisan reverb:start
```

أو استخدم الملف الجاهز:
```
اضغط دبل كليك على: start-reverb.bat
```

### 4️⃣ تأكد من الرسالة
يجب أن ترى:
```
INFO  Starting server on 0.0.0.0:8080 (localhost).
INFO  Reverb server started successfully.
```

---

## ✅ بعد إعادة التشغيل:

### 1. اختبر الاتصال
افتح في المتصفح:
```
http://127.0.0.1/test-websocket.html
```

يجب أن ترى:
- ✅ Connected successfully!
- ✅ Socket ID: xxxxx

### 2. افتح Chat
```
http://127.0.0.1/dashboard/chat
```

### 3. جرب إرسال رسالة
- افتح نافذتين
- سجل دخول بمستخدمين مختلفين
- أرسل رسالة
- **يجب أن تظهر فوراً بدون refresh!**

---

## 🎯 التغييرات اللي عملتها:

1. ✅ غيرت `REVERB_HOST` من `localhost` إلى `127.0.0.1`
2. ✅ حدثت Echo configuration
3. ✅ حدثت test files

---

**الآن أعد تشغيل Reverb وجرب!** 🚀
