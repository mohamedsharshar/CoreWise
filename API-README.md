# 📱 HR Genie — Mobile App API Integration Guide

## 🧭 نظرة عامة

الـ API بستخدم **Laravel Sanctum** للتوثيق (Token-based authentication).  
المستخدم يسجل دخول مرة واحدة -> بياخد Token -> يستخدمه في كل الـ Requests بعد كده.

**Base URL:**  
```
http://YOUR_SERVER/api
```

لو شغال local:
```
http://127.0.0.1:8000/api
```

---

## 🔐 1. Authentication (تسجيل الدخول)

### Login — الحصول على Token

```
POST /api/auth/login
Content-Type: application/json
```

**Body:**
```json
{
    "login": "email@example.com",
    "password": "password123",
    "device_name": "mohamed-android"
}
```

**Response:**
```json
{
    "success": true,
    "token": "1|qYt3Xp8KzLmNvRbWcFgHjSdUaB0eI5oP2",
    "user": {
        "id": 1,
        "name": "Mohamed",
        "email": "email@example.com",
        "username": "mohamed",
        "avatar": null,
        "role": "employee",
        "company_id": 1
    }
}
```

> ⚠️ الـ `token` ده هو الـ Bearer Token — احتفظ بيه في التطبيق (Shared Preferences / Secure Storage).

### بعد كده كل الـ Requests تبقى كده:
```
Authorization: Bearer 1|qYt3Xp8KzLmNvRbWcFgHjSdUaB0eI5oP2
Accept: application/json
```

### Me — بيانات المستخدم الحالي
```
GET /api/auth/me
```

### Logout — مسح التوكن
```
POST /api/auth/logout
```

---

## ⏱ 2. Attendance — الحضور والانصراف

### تسجيل حضور (Check-In)

```
POST /api/attendance/check-in
Content-Type: application/json
```

**Body:**
```json
{
    "latitude": 30.0444,
    "longitude": 31.2357,
    "location": "Main Office - Floor 3"
}
```
> `latitude` و `longitude` اختياريين (هما بتوع GPS).
> `location` اختياري — نص وصفي عادي.

**Response:**
```json
{
    "success": true,
    "message": "تم تسجيل الحضور بنجاح",
    "data": {
        "id": 45,
        "date": "2026-05-18",
        "check_in_time": "2026-05-18 09:02:30",
        "status": "late"
    },
    "meta": {
        "is_late": true,
        "minutes_late": 2,
        "location_verified": true
    }
}
```

### تسجيل انصراف (Check-Out)

```
POST /api/attendance/check-out
Content-Type: application/json
```

**Body:**
```json
{
    "latitude": 30.0444,
    "longitude": 31.2357,
    "location": "Main Office - Floor 3"
}
```

### إلغاء تسجيل الانصراف (Cancel Check-Out)
— لو المستخدم نسي وضغط check-out غلط ولسه داخل الشركة.

```
POST /api/attendance/cancel-checkout
```

### حالة النهاردة
— يرجعلك تسجيل النهاردة (أو null لو لسه مجاش).

```
GET /api/attendance/today
```

### معلومات اليوم كاملة
— يرجع الحضور + timer نشط في التاسكات + إجمالي ساعات النهاردة.

```
GET /api/attendance/today-info
```

**Response:**
```json
{
    "success": true,
    "data": {
        "attendance": { "...": "بيانات الحضور أو null" },
        "active_timer": {
            "id": 12,
            "task_id": 5,
            "started_at": "2026-05-18 09:30:00",
            "elapsed_seconds": 5400
        },
        "today_seconds": 25200,
        "today_hours_formatted": "7h 0m"
    }
}
```

### التاريخ مع فلاتر (الأهم للموبايل)

```
GET /api/attendance/history
```

**Query Parameters (كلها اختيارية):**

| Parameter | مثال | شرح |
|-----------|------|------|
| `from` | `2026-05-01` | بداية الفترة |
| `to` | `2026-05-18` | نهاية الفترة |
| `status` | `present,late` | حالة واحدة أو أكثر مفصولة بفاصلة |
| `month` | `5` | شهر محدد |
| `year` | `2026` | سنة محددة |
| `sort_by` | `date` | ترتيب حسب (date, check_in_time, total_hours) |
| `sort_dir` | `desc` | asc أو desc |
| `per_page` | `20` | عدد النتائج في الصفحة (max 100) |

**مثال Fetch في Kotlin (Android):**
```kotlin
val url = "$BASE_URL/attendance/history?from=2026-05-01&to=2026-05-18&status=present,late&sort_dir=desc"
```

**Response:**
```json
{
    "success": true,
    "data": [
        {
            "id": 45,
            "date": "2026-05-18",
            "check_in_time": "2026-05-18 09:00:00",
            "check_out_time": "2026-05-18 17:00:00",
            "total_hours": 7.5,
            "status": "present",
            "is_late": false,
            "logged_time_from_tasks": {
                "seconds": 25200,
                "formatted": "7h 0m"
            }
        }
    ],
    "meta": {
        "current_page": 1,
        "last_page": 3,
        "per_page": 20,
        "total": 52
    }
}
```

### إحصائيات الشهر

```
GET /api/attendance/monthly-stats?month=5&year=2026
```

**Response:**
```json
{
    "success": true,
    "data": {
        "month": 5,
        "year": 2026,
        "present_days": 12,
        "absent_days": 1,
        "late_days": 2,
        "partial_days": 0,
        "total_hours_logged": 96.5
    }
}
```

### رصيد الإجازات

```
GET /api/attendance/leave-balance
```

### إعدادات الحضور
— بترجع مواعيد العمل والـ grace period اللي بيعتمد عليها الموبايل.

```
GET /api/attendance/settings
```

**Response:**
```json
{
    "success": true,
    "data": {
        "work_start_time": "09:00",
        "work_end_time": "17:00",
        "full_day_hours": 8,
        "half_day_hours": 4,
        "late_grace_minutes": 15,
        "timezone": "UTC",
        "time_format": "h:i A"
    }
}
```

---

## 📋 3. Tasks — المهام

### List (مع فلاتر)

```
GET /api/tasks?status=todo,in_progress&priority=high&per_page=20
```

| Parameter | مثال | شرح |
|-----------|------|------|
| `status` | `todo,in_progress` | حالة واحدة أو أكثر |
| `priority` | `high` | low / medium / high / urgent |
| `assigned_to` | `2` | مخصص لـ user معين |
| `search` | `something` | بحث في العنوان والوصف |
| `per_page` | `20` | عدد النتائج |

### Show — تفاصيل مهمة

```
GET /api/tasks/5
```

### Create — إنشاء مهمة

```
POST /api/tasks
```

```json
{
    "title": "Design login screen",
    "description": "Figma design for auth flow",
    "assigned_to": 3,
    "priority": "high",
    "due_date": "2026-05-25",
    "category": "UI/UX",
    "subtasks": ["Research", "Wireframe", "High-fidelity"]
}
```

### Update — تحديث مهمة

```
PATCH /api/tasks/5
```

```json
{
    "status": "in_progress",
    "progress": 50
}
```

### Delete — حذف مهمة

```
DELETE /api/tasks/5
```

---

## 🚀 4. How To Test on Postman (لازم تجرب بنفسك الأول)

### الخطوات:

**Step 1:** Import this JSON as a collection in Postman:

```json
{
    "info": {
        "name": "HR Genie API",
        "schema": "https://schema.getpostman.com/json/collection/v2.1.0/collection.json"
    },
    "item": [
        {
            "name": "1. Login",
            "request": {
                "method": "POST",
                "url": "{{base_url}}/auth/login",
                "header": [{"key": "Content-Type", "value": "application/json"}],
                "body": {
                    "mode": "raw",
                    "raw": "{\"login\": \"admin@demo.com\", \"password\": \"password\", \"device_name\": \"postman\"}"
                }
            }
        },
        {
            "name": "2. Check-In",
            "request": {
                "method": "POST",
                "url": "{{base_url}}/attendance/check-in",
                "header": [
                    {"key": "Authorization", "value": "Bearer {{token}}"},
                    {"key": "Content-Type", "value": "application/json"},
                    {"key": "Accept", "value": "application/json"}
                ],
                "body": {
                    "mode": "raw",
                    "raw": "{\"location\": \"Office\"}"
                }
            }
        },
        {
            "name": "3. Today Info",
            "request": {
                "method": "GET",
                "url": "{{base_url}}/attendance/today-info",
                "header": [
                    {"key": "Authorization", "value": "Bearer {{token}}"},
                    {"key": "Accept", "value": "application/json"}
                ]
            }
        },
        {
            "name": "4. History (with filters)",
            "request": {
                "method": "GET",
                "url": "{{base_url}}/attendance/history?month=5&year=2026&sort_dir=desc&per_page=10",
                "header": [
                    {"key": "Authorization", "value": "Bearer {{token}}"},
                    {"key": "Accept", "value": "application/json"}
                ]
            }
        },
        {
            "name": "5. Leave Balance",
            "request": {
                "method": "GET",
                "url": "{{base_url}}/attendance/leave-balance",
                "header": [
                    {"key": "Authorization", "value": "Bearer {{token}}"},
                    {"key": "Accept", "value": "application/json"}
                ]
            }
        },
        {
            "name": "6. Settings",
            "request": {
                "method": "GET",
                "url": "{{base_url}}/attendance/settings",
                "header": [
                    {"key": "Authorization", "value": "Bearer {{token}}"},
                    {"key": "Accept", "value": "application/json"}
                ]
            }
        },
        {
            "name": "7. Monthly Stats",
            "request": {
                "method": "GET",
                "url": "{{base_url}}/attendance/monthly-stats?month=5&year=2026",
                "header": [
                    {"key": "Authorization", "value": "Bearer {{token}}"},
                    {"key": "Accept", "value": "application/json"}
                ]
            }
        },
        {
            "name": "8. Check-Out",
            "request": {
                "method": "POST",
                "url": "{{base_url}}/attendance/check-out",
                "header": [
                    {"key": "Authorization", "value": "Bearer {{token}}"},
                    {"key": "Content-Type", "value": "application/json"},
                    {"key": "Accept", "value": "application/json"}
                ],
                "body": {
                    "mode": "raw",
                    "raw": "{\"location\": \"Office\"}"
                }
            }
        },
        {
            "name": "9. Tasks List",
            "request": {
                "method": "GET",
                "url": "{{base_url}}/tasks?per_page=10",
                "header": [
                    {"key": "Authorization", "value": "Bearer {{token}}"},
                    {"key": "Accept", "value": "application/json"}
                ]
            }
        }
    ]
}
```

**Step 2:** في Postman, حط المتغيرات دي:
| Variable | Initial Value |
|----------|---------------|
| `base_url` | `http://127.0.0.1:8000/api` |
| `token` | (سيبه فاضي — هيتحط من Login) |

**Step 3:**  
- Execute "1. Login" بالأول → هيطلعلك `token`
- انسخ الـ token وحطه في متغير `token` في Postman (أو استخدم Tests tab عشان تعمله auto-set)
- بعد كده شغّل أي endpoint تاني

> 💡 **نصيحة:** في Postman, استخدم Tests tab:
> ```javascript
> const jsonData = pm.response.json();
> if (jsonData.token) {
>     pm.collectionVariables.set("token", jsonData.token);
> }
> ```
> كده الـ token هيتظبط اوتوماتيك بعد الـ Login.

---

## 📱 5. Android (Kotlin) — Connection Guide

### Dependencies (build.gradle.kts):
```kotlin
implementation("com.squareup.retrofit2:retrofit:2.9.0")
implementation("com.squareup.retrofit2:converter-gson:2.9.0")
implementation("com.squareup.okhttp3:logging-interceptor:4.12.0")
```

### API Interface:
```kotlin
interface HrGenieApi {
    // Auth
    @POST("auth/login")
    suspend fun login(@Body body: LoginRequest): Response<LoginResponse>

    // Attendance
    @POST("attendance/check-in")
    suspend fun checkIn(@Body body: CheckInRequest): Response<AttendanceResponse>

    @POST("attendance/check-out")
    suspend fun checkOut(@Body body: CheckOutRequest): Response<AttendanceResponse>

    @GET("attendance/today-info")
    suspend fun getTodayInfo(): Response<TodayInfoResponse>

    @GET("attendance/history")
    suspend fun getHistory(
        @Query("from") from: String? = null,
        @Query("to") to: String? = null,
        @Query("status") status: String? = null,
        @Query("month") month: Int? = null,
        @Query("year") year: Int? = null,
        @Query("sort_dir") sortDir: String? = "desc",
        @Query("per_page") perPage: Int? = 20
    ): Response<HistoryResponse>

    @GET("attendance/monthly-stats")
    suspend fun getMonthlyStats(
        @Query("month") month: Int,
        @Query("year") year: Int
    ): Response<MonthlyStatsResponse>

    @GET("attendance/leave-balance")
    suspend fun getLeaveBalance(): Response<LeaveBalanceResponse>

    @GET("attendance/settings")
    suspend fun getSettings(): Response<SettingsResponse>

    // Tasks
    @GET("tasks")
    suspend fun getTasks(
        @Query("status") status: String? = null,
        @Query("per_page") perPage: Int? = 20
    ): Response<TaskListResponse>
}
```

### Retrofit Client:
```kotlin
val client = OkHttpClient.Builder()
    .addInterceptor { chain ->
        val request = chain.request().newBuilder()
            .addHeader("Authorization", "Bearer $token")
            .addHeader("Accept", "application/json")
            .build()
        chain.proceed(request)
    }
    .build()

val api = Retrofit.Builder()
    .baseUrl("http://YOUR_SERVER/api/")
    .client(client)
    .addConverterFactory(GsonConverterFactory.create())
    .build()
    .create(HrGenieApi::class.java)
```

---

## 🔄 6. Real-Time (Pusher / WebSockets)

الـ app بيبعت Events على attendance و tasks عشان الـ UI يتحدث Live.

حالياً الـ Broadcasting مشغّل. لو عاوز تشتغل Real-Time من الموبايل:

**1. أشغل Laravel WebSocket في سيرفر منفصل:**
```bash
php artisan reverb:start
```
أو استخدم Pusher service (حسب الـ .env بتاعتك).

**2. الموبايل يسمع على Channels:**

| Channel | Event | بيحصل لما |
|---------|-------|-----------|
| `private-attendance.{user_id}` | `AttendanceChanged` | حد يعمل check-in/out |
| `private-tasks.{user_id}` | `TaskChanged` | مهمة تتغير أو تتعمل |

**Flutter (Dart) مثال:**
```dart
import 'package:pusher_client/pusher_client.dart';

final pusher = PusherClient(
    'YOUR_APP_KEY',
    PusherOptions(
        host: 'YOUR_SERVER',
        port: 6001,
        encrypted: false,
        auth: PusherAuth(
            'http://YOUR_SERVER/broadcasting/auth',
            headers: {'Authorization': 'Bearer $token'},
        ),
    ),
);

final channel = pusher.subscribe('private-attendance.1');
channel.bind('AttendanceChanged', (event) {
    print('تم تغيير الحضور: ${event.data}');
});
```

---

## 🗺 7. توزيع المهام (API Reference Map)

```
POST   /api/auth/login              ← تسجيل دخول (جيب الـ token)
POST   /api/auth/logout             ← تسجيل خروج (امسح الـ token)
GET    /api/auth/me                  ← بيانات حسابي

POST   /api/attendance/check-in     ← تسجيل حضور
POST   /api/attendance/check-out    ← تسجيل انصراف
POST   /api/attendance/cancel-checkout  ← إلغاء الانصراف
GET    /api/attendance/today        ← حالة النهاردة
GET    /api/attendance/today-info   ← حالة النهاردة + timer
GET    /api/attendance/history      ← التاريخ (مع فلاتر)
GET    /api/attendance/monthly-stats  ← إحصائيات الشهر
GET    /api/attendance/leave-balance  ← رصيد الإجازات
GET    /api/attendance/settings     ← إعدادات الحضور

GET    /api/tasks                   ← قائمة المهام (مع فلاتر)
POST   /api/tasks                   ← إنشاء مهمة
GET    /api/tasks/{id}              ← تفاصيل مهمة
PATCH  /api/tasks/{id}              ← تحديث مهمة
DELETE /api/tasks/{id}              ← حذف مهمة
```

---

## ✅ 8. نصيحة لزميلك في التيم

قول لزميلك يبدأ كده:

1. يفتح Postman
2. يستورد الـ Collection JSON اللي فوق
3. يضبط `base_url` على السيرفر بتاعك (`http://192.168.1.x:8000/api` لو على نفس الشبكة)
4. يعمل **Login** الأول — ياخد الـ token
5. يحط الـ token متغير في Postman
6. يختبر باقي الـ endpoints

ولو قاعد على نفس الجهاز:
```
http://127.0.0.1:8000/api
```
ولو على شبكة واحدة، دور على IPv4 بتاع جهازك:
```bash
ipconfig  # دور على IPv4 Address
```
```bash
# في Linux / Mac
hostname -I
```
