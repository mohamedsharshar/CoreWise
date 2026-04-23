# ✅ Checklist قبل الرفع

## محلياً (Local):
- [x] `npm install` - تم ✅
- [x] `npm run build` - تم ✅
- [ ] `php artisan serve` - شغل السيرفر
- [ ] `php artisan reverb:start` - شغل WebSocket (في terminal تاني)
- [ ] اختبر الـ Chat/Notifications

## على Laravel Cloud:

### 1. Environment Variables:
```
VITE_APP_NAME=HR Genie
VITE_REVERB_APP_KEY=GmUm17OQuaa23y8ZaVWq
VITE_REVERB_HOST=ws-a19c9887-f1c2-4487-9595-39fcdf48bd1f-reverb.laravel.cloud
VITE_REVERB_PORT=443
VITE_REVERB_SCHEME=https
```

### 2. Resources:
- [ ] Database متصل
- [ ] WebSocket (Reverb) متصل
- [ ] تأكد من القيم في Environment Variables

### 3. Deploy:
```bash
git add .
git commit -m "Fix: Add Vite build and Reverb configuration"
git push origin main
```

### 4. بعد Deploy:
```bash
php artisan config:clear
php artisan cache:clear
```

## اختبار:
1. افتح الموقع
2. افتح Developer Tools (F12)
3. شوف Console - لازم مفيش أخطاء WebSocket
4. جرب الـ Chat أو Notifications

---

## الملفات المهمة:
- ✅ `public/build/manifest.json` - موجود
- ✅ `public/build/assets/app-*.js` - موجود
- ✅ `public/build/assets/app-*.css` - موجود
- ✅ `resources/js/echo.js` - صحيح
- ✅ `.env` - فيه VITE_* variables
