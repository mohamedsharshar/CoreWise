# Real-Time Chat Setup Guide

## Overview
نظام دردشة فورية للموظفين باستخدام Laravel Reverb و Laravel Echo بدون Vite.

## Requirements
- Laravel 11+
- PHP 8.2+
- Laravel Reverb
- MySQL/MariaDB

## Installation Steps

### 1. Environment Configuration
تأكد من وجود الإعدادات التالية في ملف `.env`:

```env
BROADCAST_CONNECTION=reverb

REVERB_APP_ID=your_app_id
REVERB_APP_KEY=your_app_key
REVERB_APP_SECRET=your_app_secret
REVERB_HOST="localhost"
REVERB_PORT=8080
REVERB_SCHEME=http
```

### 2. Start Reverb Server
قم بتشغيل Reverb server في terminal منفصل:

```bash
php artisan reverb:start
```

أو في الخلفية:

```bash
php artisan reverb:start &
```

### 3. Run Queue Worker (Optional)
إذا كنت تستخدم queues للـ broadcasting:

```bash
php artisan queue:work
```

### 4. Access Chat
افتح المتصفح وانتقل إلى:
```
http://localhost/dashboard/chat
```

## Features

### ✅ Real-time Messaging
- إرسال واستقبال الرسائل فوراً
- إشعارات فورية عند وصول رسائل جديدة

### ✅ Online Status
- عرض حالة المستخدمين (متصل/غير متصل)
- تحديث تلقائي للحالة

### ✅ Read Receipts
- علامات القراءة (✓ و ✓✓)
- تتبع الرسائل المقروءة

### ✅ Unread Count
- عداد الرسائل غير المقروءة
- تحديث تلقائي

### ✅ User Search
- بحث سريع عن المستخدمين
- فلترة حسب الاسم أو البريد الإلكتروني

### ✅ Message History
- حفظ جميع الرسائل في قاعدة البيانات
- عرض آخر رسالة لكل محادثة

## Technical Details

### Database Tables
- `chat_messages`: تخزين الرسائل
  - user_id: المرسل
  - receiver_id: المستقبل
  - message: نص الرسالة
  - is_read: حالة القراءة
  - read_at: وقت القراءة

### Broadcasting Channels
- `chat`: Presence channel لجميع المستخدمين
- `chat.{userId}`: Private channel لكل مستخدم

### Events
- `MessageSent`: يتم إطلاقه عند إرسال رسالة جديدة

### API Endpoints
- `GET /dashboard/chat/users`: قائمة المستخدمين
- `GET /dashboard/chat/messages/{user}`: رسائل مع مستخدم معين
- `POST /dashboard/chat/send`: إرسال رسالة
- `POST /dashboard/chat/mark-read/{message}`: تعليم رسالة كمقروءة
- `GET /dashboard/chat/unread-count`: عدد الرسائل غير المقروءة

## Files Structure

```
app/
├── Events/
│   └── MessageSent.php
├── Http/Controllers/
│   └── ChatController.php
└── Models/
    ├── ChatMessage.php
    └── User.php (updated)

database/migrations/
└── 2026_02_11_130545_create_chat_messages_table.php

public/js/
├── echo-setup.js
└── chat.js

resources/views/chat/
└── index.blade.php

routes/
├── web.php (updated)
└── channels.php (updated)

lang/
├── ar/messages.php
├── en/messages.php
└── fr/messages.php
```

## Troubleshooting

### Reverb Server Not Starting
```bash
# Check if port 8080 is already in use
netstat -ano | findstr :8080

# Kill the process if needed
taskkill /PID <process_id> /F

# Restart Reverb
php artisan reverb:restart
```

### Messages Not Appearing in Real-time
1. تأكد من تشغيل Reverb server
2. افتح Developer Console وتحقق من الأخطاء
3. تأكد من صحة إعدادات `.env`
4. تحقق من أن BROADCAST_CONNECTION=reverb

### Echo Connection Failed
1. تحقق من أن Pusher JS محمل بشكل صحيح
2. تحقق من أن Laravel Echo محمل بشكل صحيح
3. تحقق من إعدادات CORS في `config/cors.php`

### Authentication Issues
تأكد من أن المستخدم مسجل دخول:
```php
Auth::check() // should return true
```

## Production Deployment

### 1. Update .env for Production
```env
REVERB_HOST="your-domain.com"
REVERB_PORT=443
REVERB_SCHEME=https
```

### 2. Use Supervisor for Reverb
Create `/etc/supervisor/conf.d/reverb.conf`:

```ini
[program:reverb]
command=php /path/to/your/app/artisan reverb:start
autostart=true
autorestart=true
user=www-data
redirect_stderr=true
stdout_logfile=/path/to/your/app/storage/logs/reverb.log
```

### 3. SSL Configuration
تأكد من إعداد SSL certificate لـ WebSocket connections.

## Performance Tips

1. **Use Redis for Broadcasting**
   ```env
   BROADCAST_CONNECTION=redis
   ```

2. **Enable Queue for Broadcasting**
   ```php
   // In MessageSent event
   public $broadcastQueue = 'broadcasts';
   ```

3. **Optimize Database Queries**
   - Add indexes on frequently queried columns
   - Use eager loading for relationships

4. **Implement Message Pagination**
   - Load messages in chunks
   - Implement infinite scroll

## Security Considerations

1. **Validate User Input**
   - Sanitize messages before storing
   - Prevent XSS attacks

2. **Authorization**
   - Verify user permissions in channels
   - Check message ownership

3. **Rate Limiting**
   - Limit messages per minute
   - Prevent spam

## Future Enhancements

- [ ] File attachments
- [ ] Voice messages
- [ ] Video calls
- [ ] Group chats
- [ ] Message reactions
- [ ] Message editing/deletion
- [ ] Typing indicators
- [ ] Message search
- [ ] Push notifications

## Support

للمساعدة أو الإبلاغ عن مشاكل، يرجى فتح issue في GitHub repository.
