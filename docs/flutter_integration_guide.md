# دليل ربط مشروع HR-Genie بتطبيق موبايل (Flutter) 📱

لربط مشروعك (المبني بـ Laravel) بتطبيق موبايل مبرمج بـ **Flutter**، ستحتاج إلى تحويل جزء من مشروعك ليعمل كـ **مُزود خدمات (API)**. الموبايل لا يفهم أكواد الـ Blade أو الـ HTML، بل يتواصل مع السيرفر عن طريق إرسال واستقبال بيانات بصيغة **JSON**.

إليك الخطوات التقنية وأفضل الممارسات لربط المشروعين مع مراعاة التقنيات التي تستخدمها حالياً (مثل Reverb للريال تايم):

---

## 1. المصادقة وتسجيل الدخول (Authentication) 🔐
> [!IMPORTANT]
> لا يمكنك استخدام الـ Sessions العادية لتسجيل الدخول في الموبايل. يجب استخدام نظام الـ **Tokens**.

* **في Laravel:** 
  * أفضل حل رسمي هو استخدام حزمة **Laravel Sanctum**.
  * ستقوم بعمل Endpoint لتسجيل الدخول في `routes/api.php`، عندما يرسل المستخدم الإيميل والباسورد الصحيح، يقوم Laravel بتوليد Token (نص مشفر طويل) ويرسله للموبايل.
* **في Flutter:**
  * سيقوم التطبيق باستقبال هذا الـ Token وحفظه بشكل آمن داخل الجهاز باستخدام حزمة مثل `flutter_secure_storage`.
  * في أي طلب قادم للسيرفر (مثلاً: جلب بيانات الموظف)، سيقوم Flutter بإرسال هذا الـ Token في الـ Header (كـ Bearer Token) لكي يعرف Laravel من هو المستخدم.

---

## 2. بناء مسارات الـ API (API Routes) 🛣️
> [!NOTE]
> يجب فصل مسارات الموبايل عن مسارات الويب. ستكتب كل مسارات الموبايل داخل ملف `routes/api.php` وليس `routes/web.php`.

* **طريقة الرد (Response):** 
  جميع الـ Controllers التي تخدم الموبايل يجب أن تُرجع البيانات بصيغة JSON بدلاً من `view()`.
  
  **مثال مبسط في Laravel:**
  ```php
  public function getProfile(Request $request) {
      return response()->json([
          'status' => 'success',
          'data' => $request->user()
      ], 200);
  }
  ```

* **في Flutter:**
  يُفضل استخدام حزمة قوية لإدارة الطلبات مثل **Dio** بدلاً من الـ `http` العادي، لأنها توفر ميزات متقدمة مثل الـ Interceptors (لإضافة الـ Token تلقائياً في كل طلب).

---

## 3. التعامل مع الريال تايم (Laravel Reverb) ⚡
> [!TIP]
> لقد لاحظت أنك قمت بتشغيل `php artisan reverb:start`. هذا ممتاز جداً ويعني أن مشروعك يدعم الـ WebSockets!

خادم **Reverb** متوافق كلياً مع بروتوكول Pusher. لربط تطبيق Flutter بالريال تايم (مثلاً للدردشة أو الإشعارات الفورية):

* **في Flutter:**
  1. ستحتاج إلى تنزيل حزمة `laravel_echo` وحزمة `pusher_channels_flutter`.
  2. ستقوم بضبط إعدادات الـ Echo في Flutter لكي يتصل بـ Reverb الخاص بك وليس بسيرفرات Pusher الحقيقية.
  
  **إعدادات الربط التقريبية في Flutter:**
  ```dart
  import 'package:laravel_echo/laravel_echo.dart';
  import 'package:pusher_channels_flutter/pusher_channels_flutter.dart';

  Echo echo = Echo(
    broadcaster: EchoBroadcasterType.Pusher,
    client: PusherChannelsFlutter.getInstance(),
    options: {
      'key': 'YOUR_REVERB_APP_KEY',
      'wsHost': '127.0.0.1', // أو رابط السيرفر في الإنتاج
      'wsPort': 8080,
      'forceTLS': false,
      'disableStats': true,
    }
  );

  // الاستماع لحدث معين:
  echo.channel('notifications').listen('NewNotification', (e) {
    print(e);
  });
  ```

---

## 4. نصائح هامة للمشروع (Best Practices) 💡

1. **توحيد الردود (API Resources):** 
   استخدم `php artisan make:resource` في Laravel لتشكيل البيانات المرسلة لـ Flutter. هذا يضمن أن البيانات دائماً مرتبة ولا ترسل الحقول الحساسة (مثل الباسورد).
2. **الـ CORS:** 
   تأكد من إعداد ملف `config/cors.php` في Laravel ليسمح بالطلبات القادمة من الـ API بشكل صحيح.
3. **رفع الملفات (File Uploads):**
   عندما يقوم تطبيق Flutter برفع صورة (مثلاً صورة بروفايل)، سيرسلها كـ `Multipart/form-data`. تأكد من أن الـ Controller الخاص بك يمكنه استقبالها ومعالجتها تماماً كما تفعل في الويب.

---
## 📦 ملخص الحزم (Packages) التي سيحتاجها مطور Flutter:
* `dio` : للتعامل مع الـ API (GET, POST).
* `flutter_secure_storage` : لحفظ الـ Token بأمان.
* `laravel_echo` + `pusher_channels_flutter` : للاتصال بـ Reverb (الريال تايم).
* `cached_network_image` : لعرض صور الموظفين والملفات الشخصية بكفاءة.
