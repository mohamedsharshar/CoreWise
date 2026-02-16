# 🔧 Fix: SQLite Migration Error

## المشكلة
```
SQLSTATE[HY000]: General error: 1 near "MODIFY": syntax error
```

## السبب
Railway بيستخدم SQLite افتراضياً، لكن المشروع محتاج MySQL.

## ✅ الحل (خطوتين فقط)

### 1️⃣ أضف MySQL Database في Railway

في Railway Dashboard:
1. اضغط على **+ New**
2. اختر **Database**
3. اختر **Add MySQL**
4. انتظر حتى يكتمل Setup (30 ثانية)

### 2️⃣ أضف متغير DB_CONNECTION

في Railway → Settings → Variables:
```
DB_CONNECTION=mysql
```

### 3️⃣ Redeploy

اضغط على **Redeploy** في Railway

---

## ✅ التحقق

بعد Redeploy، راجع الـ Logs:
- يجب أن ترى: `INFO Running migrations.`
- يجب أن تكتمل جميع الـ migrations بنجاح
- لا توجد أخطاء SQLite

---

## 📝 ملاحظات

- Railway MySQL مجاني حتى 500MB
- المتغيرات (MYSQLHOST, MYSQLPORT, إلخ) تُضاف تلقائياً
- لا تحتاج لإضافة DB_HOST يدوياً

---

## 🆘 لو المشكلة مستمرة

تأكد من:
1. ✅ MySQL Database مضاف في Railway
2. ✅ `DB_CONNECTION=mysql` موجود في Variables
3. ✅ عملت Redeploy بعد إضافة MySQL

---

## 🎯 الخطوات الصحيحة للـ Deployment

1. Push الكود على GitHub ✅
2. Railway → New Project → Deploy from GitHub ✅
3. **أضف MySQL Database** ⚠️ (هذه الخطوة مهمة!)
4. أضف Environment Variables
5. Redeploy
6. Test

---

تم إصلاح الـ migration لتدعم SQLite و MySQL معاً، لكن يُفضل استخدام MySQL في production.
