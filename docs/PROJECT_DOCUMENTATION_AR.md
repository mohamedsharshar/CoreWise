# توثيق مشروع Corewise - نظام إدارة الشركات

## نظرة عامة على المشروع

**Corewise** هو نظام شامل لإدارة الشركات وتمكين التشغيل المتكامل تم تطويره باستخدام إطار عمل Laravel 12. يهدف المشروع إلى توفير حل متكامل للشركات لإدارة جميع عمليات التشغيل من التوظيف إلى الرواتب والحضور والمهام.

### معلومات المشروع
- **اسم المشروع**: Corewise
- **النوع**: نظام إدارة شركات متكامل
- **إطار العمل**: Laravel 12
- **إصدار PHP**: 8.3+
- **قاعدة البيانات**: MySQL
- **اللغة الافتراضية**: العربية
- **الترخيص**: MIT

---

## 1. التقنيات المستخدمة

### 1.1 تقنيات الخادم (Backend)

#### إطار العمل الأساسي
- **Laravel 12**: إطار عمل PHP الحديث والقوي
  - لماذا Laravel؟ لأنه يوفر بنية تحتية قوية، أمان عالي، وأدوات متكاملة
  - يدعم MVC pattern لتنظيم الكود
  - يحتوي على ORM قوي (Eloquent) للتعامل مع قاعدة البيانات

#### قاعدة البيانات
- **MySQL**: نظام إدارة قواعد البيانات العلائقية
  - لماذا MySQL؟ 
    - أداء عالي وموثوقية
    - دعم واسع في استضافات الويب
    - مجاني ومفتوح المصدر
    - يدعم العلاقات المعقدة بين الجداول
    - يدعم Transactions للحفاظ على سلامة البيانات
  - البديل المدعوم: MariaDB, PostgreSQL, SQLite

#### المكتبات الأساسية (Composer Packages)

1. **Laravel Reverb** (^1.0)
   - نظام WebSocket للاتصال الفوري
   - يستخدم في: الدردشة الفورية، الإشعارات الحية
   - لماذا؟ لتوفير تجربة مستخدم تفاعلية بدون إعادة تحميل الصفحة

2. **Livewire** (^4.1)
   - مكتبة لبناء واجهات تفاعلية بدون JavaScript معقد
   - يستخدم في: إدارة الملفات، الحضور، المهام
   - لماذا؟ لتسريع التطوير وتقليل تعقيد الكود

3. **Spatie Laravel Permission** (^6.24)
   - نظام إدارة الصلاحيات والأدوار
   - يستخدم في: التحكم في الوصول للموظفين والإدارة
   - لماذا؟ لتوفير نظام أمان متقدم ومرن

4. **Spatie Laravel Translatable** (^6.12)
   - دعم تعدد اللغات في قاعدة البيانات
   - يستخدم في: ترجمة المحتوى للعربية والإنجليزية والفرنسية
   - لماذا؟ لدعم الشركات متعددة الجنسيات

5. **Smalot PDF Parser** (^2.12)
   - تحليل ملفات PDF واستخراج النصوص
   - يستخدم في: تحليل السير الذاتية في نظام التوظيف
   - لماذا؟ لأتمتة عملية فحص السير الذاتية

### 1.2 تقنيات الواجهة الأمامية (Frontend)

#### إطار العمل والمكتبات

1. **Tailwind CSS** (^3.1)
   - إطار عمل CSS حديث
   - لماذا Tailwind؟
     - سرعة في التطوير
     - حجم ملف CSS صغير في الإنتاج
     - تصميم متجاوب بسهولة
     - قابل للتخصيص بالكامل

2. **Alpine.js** (مدمج مع Livewire)
   - مكتبة JavaScript خفيفة للتفاعلية
   - يستخدم في: القوائم المنسدلة، النوافذ المنبثقة
   - لماذا؟ بديل خفيف لـ Vue.js أو React

3. **Vite** (^7.0.7)
   - أداة بناء حديثة وسريعة
   - لماذا Vite؟
     - سرعة في التطوير (Hot Module Replacement)
     - بناء محسّن للإنتاج
     - دعم أصلي لـ ES Modules

4. **Axios** (^1.11.0)
   - مكتبة HTTP client
   - يستخدم في: طلبات AJAX
   - لماذا؟ سهل الاستخدام ويدعم Promises

5. **Laravel Echo** (^2.3.0)
   - مكتبة للاستماع للأحداث الفورية
   - يستخدم مع: Pusher أو Laravel Reverb
   - لماذا؟ لتلقي الإشعارات والرسائل فوراً

6. **Pusher JS** (^8.4.0)
   - مكتبة WebSocket
   - بديل لـ Laravel Reverb
   - لماذا؟ خيار موثوق للاتصال الفوري

### 1.3 التكاملات الخارجية

#### 1. N8n Automation
- **الغرض**: أتمتة سير العمل وتحليل السير الذاتية بالذكاء الاصطناعي
- **الاستخدام**:
  - استقبال طلبات التوظيف
  - تحليل السير الذاتية بالـ AI
  - تقييم المتقدمين تلقائياً
- **لماذا N8n؟**
  - مفتوح المصدر
  - يدعم مئات التكاملات
  - يمكن استضافته ذاتياً
  - واجهة مرئية لبناء سير العمل

#### 2. OCR Services
- **الغرض**: استخراج النصوص من الصور والمستندات
- **الاستخدام**:
  - قراءة المستندات الممسوحة ضوئياً
  - استخراج البيانات من الهويات
  - أرشفة المستندات
- **لماذا OCR؟**
  - تحويل المستندات الورقية لرقمية
  - سهولة البحث في المستندات
  - توفير الوقت في إدخال البيانات

#### 3. AWS S3 (اختياري)
- **الغرض**: تخزين الملفات السحابي
- **الاستخدام**:
  - تخزين السير الذاتية
  - تخزين مستندات الموظفين
  - النسخ الاحتياطي
- **لماذا S3؟**
  - موثوقية عالية (99.999999999%)
  - قابل للتوسع
  - أمان متقدم
  - تكلفة منخفضة

#### 4. SMTP Email Services
- **الغرض**: إرسال البريد الإلكتروني
- **الاستخدام**:
  - إشعارات الموظفين
  - كشوف الرواتب
  - تأكيد التسجيل
- **الخيارات المدعومة**:
  - Gmail SMTP
  - SendGrid
  - Mailgun
  - Amazon SES

---

## 2. البنية المعمارية للمشروع

### 2.1 نمط MVC (Model-View-Controller)

المشروع يتبع نمط MVC الذي يفصل المنطق إلى ثلاث طبقات:

#### Models (النماذج)
- تمثل جداول قاعدة البيانات
- تحتوي على العلاقات بين الجداول
- تحتوي على منطق الأعمال الأساسي
- **الموقع**: `app/Models/`
- **أمثلة**: User, Attendance, Task, Payslip

#### Views (العروض)
- واجهات المستخدم (HTML + Blade)
- تعرض البيانات للمستخدم
- **الموقع**: `resources/views/`
- **التقنية**: Blade Templates + Livewire

#### Controllers (المتحكمات)
- تستقبل طلبات المستخدم
- تعالج المنطق
- تعيد البيانات للعروض
- **الموقع**: `app/Http/Controllers/`
- **أمثلة**: AttendanceController, PayrollController

### 2.2 هيكل المجلدات

```
HR-Genie/
├── app/                          # كود التطبيق الأساسي
│   ├── Console/                  # أوامر Artisan
│   │   └── Commands/             # أوامر مخصصة
│   ├── Events/                   # الأحداث (Events)
│   ├── Helpers/                  # دوال مساعدة
│   ├── Http/
│   │   ├── Controllers/          # المتحكمات
│   │   ├── Middleware/           # الوسائط (Middleware)
│   │   └── Requests/             # طلبات التحقق
│   ├── Livewire/                 # مكونات Livewire
│   ├── Models/                   # نماذج قاعدة البيانات
│   ├── Providers/                # مزودي الخدمات
│   ├── Services/                 # خدمات الأعمال
│   └── View/                     # مكونات العرض
├── bootstrap/                    # ملفات بدء التطبيق
├── config/                       # ملفات الإعدادات
├── database/
│   ├── migrations/               # ملفات الهجرة
│   ├── factories/                # مصانع البيانات
│   └── seeders/                  # بذور البيانات
├── public/                       # الملفات العامة
├── resources/
│   ├── views/                    # قوالب Blade
│   ├── css/                      # ملفات CSS
│   └── js/                       # ملفات JavaScript
├── routes/                       # ملفات المسارات
│   ├── web.php                   # مسارات الويب
│   ├── auth.php                  # مسارات المصادقة
│   └── channels.php              # قنوات البث
├── storage/                      # ملفات التخزين
│   ├── app/                      # ملفات التطبيق
│   ├── logs/                     # سجلات النظام
│   └── framework/                # ملفات الإطار
├── tests/                        # الاختبارات
├── .env                          # متغيرات البيئة
├── composer.json                 # اعتماديات PHP
└── package.json                  # اعتماديات JavaScript
```

---

## 3. الميزات الرئيسية للنظام

### 3.1 نظام تتبع المتقدمين (ATS)

#### الوصف
نظام متكامل لإدارة عملية التوظيف من نشر الوظائف حتى توظيف المرشحين.

#### المكونات

- **إدارة الوظائف**: إنشاء وتعديل الوظائف المتاحة
- **صفحة التقديم العامة**: `/careers` - يمكن للمتقدمين التقديم مباشرة
- **استقبال السير الذاتية**: رفع ملفات PDF/DOC
- **تحليل AI**: تحليل تلقائي للسير الذاتية عبر N8n
- **نظام التقييم**: 
  - AI Score: درجة من الذكاء الاصطناعي
  - Ranking Score: ترتيب المتقدمين
- **مراحل التوظيف**:
  - جديد (New)
  - قيد المراجعة (Reviewing)
  - القائمة المختصرة (Shortlisted)
  - مقابلة (Interview)
  - مقبول/مرفوض (Hired/Rejected)

#### التقنيات المستخدمة
- **Models**: `Applicant`, `N8nJob`, `N8nCandidate`, `N8nApplication`
- **Controllers**: `AtsController`, `PublicJobApplicationController`
- **Services**: `AiResumeAnalyzer`
- **Webhooks**: 
  - `/webhook/ats/apply` - استقبال الطلبات
  - `/webhook/ats/update-scores` - استقبال نتائج التحليل

#### لماذا هذا النظام؟
- **توفير الوقت**: تحليل تلقائي بدلاً من المراجعة اليدوية
- **الدقة**: تقييم موضوعي بالذكاء الاصطناعي
- **التنظيم**: تتبع كل مرحلة من مراحل التوظيف
- **الشفافية**: سجل كامل لكل متقدم

### 3.2 نظام إدارة الحضور

#### الوصف
نظام شامل لتتبع حضور الموظفين مع حساب تلقائي للتأخير والإضافي والغياب.

#### الميزات الأساسية

1. **تسجيل الدخول/الخروج**
   - تسجيل وقت الحضور والانصراف
   - تتبع الموقع الجغرافي (GPS)
   - تسجيل عنوان IP
   - ربط بموقع العمل

2. **حساب المقاييس التلقائي**
   - **التأخير**: حساب دقائق التأخير بعد فترة السماح
   - **المغادرة المبكرة**: حساب الوقت المفقود
   - **الوقت الإضافي**: حساب ساعات العمل الإضافية
   - **الغياب**: تسجيل الغياب تلقائياً
   - **إجمالي الساعات**: حساب ساعات العمل الفعلية

3. **جداول العمل**
   - تحديد أوقات العمل لكل موظف
   - دعم الورديات المختلفة
   - تحديد أيام العمل والإجازات
   - دعم الورديات الليلية

4. **إعدادات الحضور**
   - فترة السماح للتأخير (افتراضي: 15 دقيقة)
   - وقت بداية ونهاية العمل
   - حساب الوقت الإضافي

#### محرك القواعد (Rules Engine)
النظام يحتوي على محرك قواعد ذكي في `Attendance` Model:

```php
public function calculateAttendanceMetrics()
```

**القواعد**:
1. إذا لم يسجل الموظف حضور → غياب
2. إذا سجل بعد وقت البداية + فترة السماح → تأخير
3. إذا غادر قبل وقت الانصراف → مغادرة مبكرة
4. إذا عمل أكثر من الساعات المتوقعة → وقت إضافي

#### التقنيات المستخدمة
- **Models**: `Attendance`, `WorkSchedule`, `WorkLocation`, `AttendanceSetting`
- **Controllers**: `AttendanceController`
- **Livewire**: `AttendanceManager`
- **Database**: جدول `attendances` مع indexes للأداء

#### لماذا MySQL لهذا النظام؟
- **Transactions**: ضمان سلامة البيانات عند التسجيل
- **Indexes**: سرعة في البحث عن سجلات الحضور
- **Date Functions**: دوال تاريخ قوية لحساب الفروقات
- **Foreign Keys**: ربط الحضور بالموظف والموقع

### 3.3 نظام الرواتب (Payroll)

#### الوصف
نظام متكامل لإدارة رواتب الموظفين مع حساب الضرائب والتأمينات.

#### المكونات الرئيسية

1. **قوالب الرواتب (Salary Templates)**
   - الراتب الأساسي
   - البدلات (سكن، مواصلات، إلخ)
   - الخصومات الثابتة
   - قابل للتخصيص لكل موظف

2. **المعاملات المالية (Financial Transactions)**
   - **الدخل**: مكافآت، حوافز، عمولات
   - **الخصومات**: غرامات، سلف، خصومات
   - **الأنواع**:
     - داخل كشف الراتب
     - خارج كشف الراتب
   - **الحالات**: معلق، معتمد، مرفوض، مدفوع

3. **الوقت الإضافي (Overtime)**
   - تسجيل ساعات العمل الإضافية
   - معدل الأجر للساعة الإضافية
   - الموافقة من المدير
   - الربط بكشف الراتب

4. **تشغيل الرواتب (Payroll Run)**
   - معالجة دفعة شهرية
   - حساب تلقائي للضرائب
   - حساب التأمينات الاجتماعية
   - إنشاء كشوف الرواتب
   - **المراحل**:
     - مسودة (Draft)
     - معتمد (Approved)
     - مدفوع (Paid)

5. **كشوف الرواتب (Payslips)**
   - كشف تفصيلي لكل موظف
   - يشمل:
     - الراتب الأساسي
     - البدلات
     - الوقت الإضافي
     - الخصومات
     - الضرائب
     - التأمينات
     - صافي الراتب
   - إمكانية التحميل PDF
   - إرسال بالبريد الإلكتروني

#### حساب الضرائب
- **CountryTaxRule**: قواعد ضريبية لكل دولة
- دعم الشرائح الضريبية
- حساب تلقائي حسب الدخل
- دعم الإعفاءات الضريبية

#### التقنيات المستخدمة
- **Models**: 
  - `PayrollRun`
  - `Payslip`
  - `EmployeeSalary`
  - `FinancialTransaction`
  - `OvertimeRecord`
  - `CountryTaxRule`
  - `SalaryTemplate`
- **Controllers**: `PayrollController`
- **Database**: معاملات (Transactions) لضمان الدقة

#### لماذا MySQL للرواتب؟
- **ACID Properties**: ضمان دقة المعاملات المالية
- **Decimal Type**: دقة في حساب الأموال (لا يستخدم Float)
- **Transactions**: إما تنفيذ كامل أو إلغاء كامل
- **Foreign Keys**: ضمان سلامة البيانات المالية
- **Indexes**: سرعة في استعلامات التقارير

### 3.4 نظام إدارة المستندات

#### الوصف
نظام آمن لإدارة مستندات الشركة والموظفين مع تحكم دقيق في الصلاحيات.

#### الميزات

1. **الهيكل الهرمي**
   - مجلدات ومجلدات فرعية
   - تنظيم حسب الأقسام
   - مستندات الشركة ومستندات الموظفين منفصلة

2. **إصدارات المستندات**
   - تتبع التغييرات
   - الاحتفاظ بالإصدارات القديمة
   - إمكانية الاستعادة

3. **التحكم في الوصول**
   - صلاحيات على مستوى المستند
   - صلاحيات على مستوى المجلد
   - **الأنواع**:
     - عرض (View)
     - تحميل (Download)
     - تعديل (Edit)
     - حذف (Delete)
     - مشاركة (Share)

4. **سجل التدقيق (Audit Log)**
   - تسجيل كل عملية
   - من قام بالعملية
   - متى تمت العملية
   - نوع العملية (عرض، تحميل، تعديل، حذف)

5. **استخراج النصوص (OCR)**
   - قراءة النصوص من الصور
   - قراءة النصوص من PDF
   - إمكانية البحث في المحتوى
   - تاريخ عمليات OCR

#### أنواع المستندات
- **مستندات الشركة**: عقود، سياسات، إجراءات
- **مستندات الموظفين**: 
  - عقود العمل
  - الشهادات
  - الهويات
  - التقارير الطبية
  - شهادات الخبرة

#### التقنيات المستخدمة
- **Models**: 
  - `Document`
  - `DocumentFolder`
  - `DocumentAccess`
  - `DocumentLog`
  - `EmployeeDocument`
  - `EmployeeDocumentAccess`
  - `EmployeeDocumentLog`
  - `OcrHistory`
- **Controllers**: 
  - `DocumentController`
  - `DocumentFolderController`
  - `EmployeeDocumentController`
  - `OcrController`
- **Livewire**: `DocumentManager`, `FileManager`, `FileUpload`, `OcrProcessor`
- **Storage**: Laravel Storage (Local أو S3)

#### الأمان
- تشفير الملفات الحساسة
- التحقق من نوع الملف
- حد أقصى لحجم الملف
- فحص الفيروسات (اختياري)
- صلاحيات على مستوى الشركة

### 3.5 نظام إدارة المهام

#### الوصف
نظام شامل لإدارة المهام مع تتبع الوقت والتقدم.

#### الميزات الأساسية

1. **إنشاء وتعيين المهام**
   - عنوان ووصف المهمة
   - تعيين لموظف محدد
   - تحديد الأولوية (عاجل، عالي، متوسط، منخفض)
   - تحديد الموعد النهائي
   - تقدير الساعات المطلوبة

2. **تتبع الوقت**
   - **مؤقت مدمج**: بدء/إيقاف العمل على المهمة
   - تسجيل الوقت الفعلي
   - مقارنة الوقت المقدر بالفعلي
   - تنبيه عند تجاوز الوقت المقدر
   - سجل كامل لجلسات العمل

3. **المهام الفرعية (Subtasks)**
   - تقسيم المهمة الكبيرة
   - تتبع إنجاز كل مهمة فرعية
   - حساب التقدم تلقائياً

4. **حالات المهمة**
   - قائمة المهام (To Do)
   - قيد التنفيذ (In Progress)
   - قيد المراجعة (Review)
   - منجز (Done)
   - ملغي (Cancelled)

5. **التعليقات والمرفقات**
   - نظام تعليقات للنقاش
   - إرفاق ملفات
   - ذكر الموظفين (@mention)

6. **طلبات تمديد الوقت**
   - طلب وقت إضافي
   - تبرير الطلب
   - موافقة المدير
   - تتبع الطلبات

#### محرك المؤقت
```php
// بدء المؤقت
$task->startTimer($userId);

// إيقاف المؤقت
$task->pauseTimer();

// إيقاف تلقائي عند:
// 1. إنجاز المهمة
// 2. تجاوز الوقت المقدر
$task->autoStopTimerIfNeeded();
```

#### التقنيات المستخدمة
- **Models**: 
  - `Task`
  - `Subtask`
  - `TaskComment`
  - `TaskAttachment`
  - `TaskTimeLog`
  - `TimeExtensionRequest`
- **Controllers**: `TaskController`
- **Livewire**: `TaskManager`

#### لماذا هذا النظام؟
- **الإنتاجية**: تتبع دقيق للوقت
- **الشفافية**: المدير يرى التقدم الفعلي
- **التخطيط**: بيانات لتحسين التقديرات المستقبلية
- **المساءلة**: سجل كامل لكل مهمة

### 3.6 نظام الاتصالات

#### 1. الدردشة الفورية (Real-time Chat)

**الميزات**:
- محادثات فردية بين الموظفين
- إشعارات فورية
- حالة القراءة (مقروء/غير مقروء)
- سجل كامل للمحادثات
- بحث في المحادثات

**التقنيات**:
- **WebSocket**: Laravel Reverb أو Pusher
- **Broadcasting**: Laravel Echo
- **Models**: `ChatMessage`
- **Controllers**: `ChatController`
- **Events**: `MessageSent`

**لماذا WebSocket؟**
- تحديثات فورية بدون تحديث الصفحة
- استهلاك أقل للموارد من Polling
- تجربة مستخدم أفضل

#### 2. نظام الإشعارات

**أنواع الإشعارات**:
- إشعارات المهام (تعيين، تعليق، موعد نهائي)
- إشعارات الحضور (تأخير، غياب)
- إشعارات الرواتب (كشف راتب جديد)
- إشعارات المستندات (مستند جديد، انتهاء صلاحية)
- إشعارات الإجازات (طلب، موافقة، رفض)

**قنوات الإشعارات**:
- داخل النظام (Database)
- البريد الإلكتروني
- إشعارات فورية (Real-time)

**التقنيات**:
- **Models**: `Notification`
- **Livewire**: `NotificationDropdown`
- **Helper**: `NotificationHelper`

#### 3. التقويم والفعاليات

**الميزات**:
- تقويم الشركة
- أنواع الفعاليات:
  - اجتماعات
  - إجازات رسمية
  - مناسبات
  - تدريبات
- دعوة الحضور
- تذكيرات تلقائية
- أرشفة الفعاليات القديمة

**التقنيات**:
- **Models**: `CalendarEvent`
- **Controllers**: `CalendarController`
- **Commands**: `ArchiveOldCalendarEvents`

---

## 4. قاعدة البيانات

### 4.1 لماذا MySQL؟

#### المزايا الرئيسية

1. **الموثوقية والأداء**
   - مستقر ومختبر على مدى 25+ سنة
   - يدعم ملايين الاستعلامات يومياً
   - أداء ممتاز للقراءة والكتابة

2. **ACID Compliance**
   - **Atomicity**: المعاملة تنفذ كاملة أو لا تنفذ
   - **Consistency**: البيانات دائماً في حالة صحيحة
   - **Isolation**: المعاملات معزولة عن بعضها
   - **Durability**: البيانات محفوظة حتى بعد انقطاع الكهرباء
   - **أهمية**: حاسمة في نظام الرواتب والمعاملات المالية

3. **العلاقات (Relationships)**
   - دعم قوي للـ Foreign Keys
   - ضمان سلامة البيانات
   - Cascade Delete/Update
   - **مثال**: عند حذف موظف، حذف سجلات الحضور تلقائياً

4. **أنواع البيانات المتقدمة**
   - **DECIMAL**: للأموال (دقة عالية)
   - **DATE/DATETIME**: للتواريخ والأوقات
   - **JSON**: لتخزين بيانات مرنة
   - **ENUM**: للحالات المحددة
   - **TEXT**: للنصوص الطويلة

5. **الفهرسة (Indexing)**
   - فهارس سريعة للبحث
   - دعم Full-Text Search
   - Composite Indexes
   - **تأثير**: استعلامات أسرع 100x

6. **المعاملات (Transactions)**
   ```sql
   START TRANSACTION;
   -- خصم من الراتب
   -- إضافة للخصومات
   -- تحديث الإجمالي
   COMMIT; -- أو ROLLBACK عند الخطأ
   ```

7. **الدعم والمجتمع**
   - مجتمع ضخم
   - توثيق شامل
   - دعم في كل استضافات الويب
   - أدوات إدارة متعددة (phpMyAdmin, MySQL Workbench)

8. **التكلفة**
   - مجاني ومفتوح المصدر
   - لا رسوم ترخيص
   - يعمل على أجهزة متواضعة

### 4.2 الجداول الرئيسية

#### جدول المستخدمين (users)
```sql
- id: معرف فريد
- name: الاسم بالعربية
- name_en: الاسم بالإنجليزية
- email: البريد الإلكتروني (فريد)
- password: كلمة المرور (مشفرة)
- company_id: معرف الشركة
- role: الدور (employee, hr, admin)
- employee_id: رقم الموظف
- department: القسم
- job_title: المسمى الوظيفي
- manager_id: معرف المدير المباشر
- salary: الراتب (DECIMAL)
- hire_date: تاريخ التوظيف
- birth_date: تاريخ الميلاد
- phone: رقم الهاتف
- avatar: صورة الملف الشخصي
```

**العلاقات**:
- ينتمي لـ Company (belongsTo)
- له مدير Manager (belongsTo User)
- له مرؤوسين Subordinates (hasMany User)
- له حضور Attendances (hasMany)
- له مهام Tasks (hasMany)
- له مستندات Documents (hasMany)

#### جدول الحضور (attendances)
```sql
- id: معرف فريد
- user_id: معرف الموظف
- date: التاريخ (DATE)
- check_in_time: وقت الحضور (DATETIME)
- check_out_time: وقت الانصراف (DATETIME)
- total_hours: إجمالي الساعات (DECIMAL)
- late_minutes: دقائق التأخير (INT)
- early_leave_minutes: دقائق المغادرة المبكرة (INT)
- overtime_hours: ساعات إضافية (DECIMAL)
- is_absent: غياب (BOOLEAN)
- is_late: تأخير (BOOLEAN)
- is_early_leave: مغادرة مبكرة (BOOLEAN)
- has_overtime: وقت إضافي (BOOLEAN)
- check_in_latitude: خط العرض (DECIMAL)
- check_in_longitude: خط الطول (DECIMAL)
- work_location_id: معرف موقع العمل
```

**Indexes**:
- `user_id, date` (للبحث السريع)
- `date` (لتقارير اليوم)
- `user_id` (لسجل الموظف)

#### جدول المهام (tasks)
```sql
- id: معرف فريد
- title: عنوان المهمة
- description: الوصف (TEXT)
- assigned_to: معرف الموظف المكلف
- assigned_by: معرف من كلف المهمة
- priority: الأولوية (ENUM)
- status: الحالة (ENUM)
- due_date: الموعد النهائي (DATE)
- estimated_hours: الساعات المقدرة (DECIMAL)
- actual_hours: الساعات الفعلية (DECIMAL)
- progress: نسبة الإنجاز (INT 0-100)
- timer_running: المؤقت يعمل (BOOLEAN)
- timer_started_at: بداية المؤقت (DATETIME)
- total_time_seconds: إجمالي الوقت بالثواني (INT)
```

#### جدول كشوف الرواتب (payslips)
```sql
- id: معرف فريد
- user_id: معرف الموظف
- payroll_run_id: معرف دورة الرواتب
- period: الفترة (YYYY-MM)
- basic_salary: الراتب الأساسي (DECIMAL)
- allowances: البدلات (DECIMAL)
- overtime_amount: مبلغ الوقت الإضافي (DECIMAL)
- deductions: الخصومات (DECIMAL)
- tax_amount: الضرائب (DECIMAL)
- insurance_amount: التأمينات (DECIMAL)
- gross_salary: الراتب الإجمالي (DECIMAL)
- net_salary: صافي الراتب (DECIMAL)
- payment_date: تاريخ الدفع (DATE)
- status: الحالة (ENUM)
```

**لماذا DECIMAL للأموال؟**
```php
// خطأ: استخدام FLOAT
$salary = 1500.50;
$tax = $salary * 0.1; // قد ينتج 150.04999999

// صحيح: استخدام DECIMAL
$salary = new Decimal('1500.50');
$tax = $salary * 0.1; // ينتج 150.05 بالضبط
```

### 4.3 العلاقات بين الجداول

#### علاقة One-to-Many
```
User (1) ----< (Many) Attendance
User (1) ----< (Many) Task
User (1) ----< (Many) Document
Company (1) ----< (Many) User
```

#### علاقة Many-to-Many
```
User >----< Document (عبر document_access)
Task >----< User (عبر task_comments)
```

#### علاقة One-to-One
```
User (1) ---- (1) EmployeeSalary
```

#### علاقة Self-Referential
```
User (Manager) ----< (Many) User (Subordinates)
```

---

## 5. الأمان والحماية

### 5.1 المصادقة (Authentication)

#### Laravel Breeze
- نظام مصادقة جاهز ومختبر
- تسجيل دخول بالبريد وكلمة المرور
- تأكيد البريد الإلكتروني
- إعادة تعيين كلمة المرور
- تذكرني (Remember Me)

#### OTP (One-Time Password)
- رمز تحقق لمرة واحدة
- يرسل بالبريد الإلكتروني
- صلاحية محدودة (15 دقيقة)
- **Model**: `Otp`

#### البوابة الإدارية المخفية
- رابط خاص للإدارة: `/secure-admin-portal-2026-hrgenie`
- منفصل عن تسجيل دخول الموظفين
- حماية إضافية

### 5.2 التفويض (Authorization)

#### Spatie Permission
- نظام أدوار وصلاحيات متقدم
- **الأدوار**:
  - Employee: موظف عادي
   - الإدارة: إدارة الشركات
  - Admin: مدير النظام

#### Middleware

1. **auth**: التحقق من تسجيل الدخول
2. **verified**: التحقق من تأكيد البريد
3. **employee.session**: جلسة موظف صالحة
4. **hr.session**: جلسة HR صالحة
5. **hr**: صلاحيات HR فقط

#### عزل البيانات (Data Isolation)
- كل شركة لها بيانات منفصلة
- الموظف يرى بيانات شركته فقط
- استعلامات تلقائية بـ `company_id`

### 5.3 حماية البيانات

#### تشفير كلمات المرور
```php
// Bcrypt مع 12 جولة
'bcrypt' => ['rounds' => 12]
```

#### CSRF Protection
- رمز CSRF في كل نموذج
- حماية من هجمات Cross-Site Request Forgery
- **Middleware**: `VerifyCsrfToken`

#### XSS Protection
- تنظيف المدخلات
- **Middleware**: `SanitizeInput`
- Blade يهرب HTML تلقائياً

#### SQL Injection Protection
- Eloquent ORM يستخدم Prepared Statements
- لا استعلامات SQL مباشرة

#### Security Headers
```php
// SecurityHeaders Middleware
X-Frame-Options: SAMEORIGIN
X-Content-Type-Options: nosniff
X-XSS-Protection: 1; mode=block
Strict-Transport-Security: max-age=31536000
```

#### Rate Limiting
- تحديد عدد الطلبات
- حماية من هجمات DDoS
- **Middleware**: `ThrottleRequests`

### 5.4 أمان الملفات

#### التحقق من نوع الملف
```php
'resume' => 'file|mimes:pdf,doc,docx|max:5120'
```

#### تخزين آمن
- الملفات خارج `public/`
- الوصول عبر Controllers فقط
- التحقق من الصلاحيات قبل التحميل

#### سجل التدقيق
- تسجيل كل عملية على المستندات
- من، متى، ماذا
- **Models**: `DocumentLog`, `EmployeeDocumentLog`

---

## 6. الأداء والتحسين

### 6.1 استراتيجيات التخزين المؤقت (Caching)

#### Database Cache
```php
'cache' => [
    'driver' => 'database',
]
```

#### Query Caching
```php
// تخزين نتائج الاستعلامات
Cache::remember('users', 3600, function() {
    return User::all();
});
```

#### View Caching
```bash
php artisan view:cache
```

#### Config Caching
```bash
php artisan config:cache
php artisan route:cache
```

### 6.2 تحسين قاعدة البيانات

#### Indexes
```php
// في Migrations
$table->index('user_id');
$table->index(['user_id', 'date']);
$table->unique('email');
```

#### Eager Loading
```php
// سيء: N+1 Problem
$users = User::all();
foreach($users as $user) {
    echo $user->company->name; // استعلام لكل موظف
}

// جيد: Eager Loading
$users = User::with('company')->get(); // استعلام واحد
```

#### Pagination
```php
// بدلاً من get()
$users = User::paginate(20);
```

#### Select Specific Columns
```php
// بدلاً من SELECT *
User::select('id', 'name', 'email')->get();
```

### 6.3 تحسين الأصول (Assets)

#### Vite
- تجميع وتصغير CSS/JS
- Tree Shaking (إزالة الكود غير المستخدم)
- Code Splitting
- Hot Module Replacement في التطوير

#### Tailwind CSS
- PurgeCSS مدمج
- يزيل الأنماط غير المستخدمة
- حجم ملف CSS صغير في الإنتاج

### 6.4 Queue System

#### معالجة الخلفية
```php
// بدلاً من معالجة فورية
Mail::to($user)->send(new PayslipMail());

// معالجة في الخلفية
Mail::to($user)->queue(new PayslipMail());
```

#### Jobs
- إرسال البريد الإلكتروني
- معالجة الملفات الكبيرة
- تحليل السير الذاتية
- إنشاء التقارير

---

## 7. البيئة والإعداد

### 7.1 متطلبات النظام

#### الخادم
- **PHP**: 8.3 أو أحدث
- **MySQL**: 5.7+ أو MariaDB 10.3+
- **Composer**: 2.0+
- **Node.js**: 18+ و npm

#### ملحقات PHP المطلوبة
```
- BCMath
- Ctype
- Fileinfo
- JSON
- Mbstring
- OpenSSL
- PDO
- PDO_MySQL
- Tokenizer
- XML
- cURL
- GD أو Imagick
```

### 7.2 التثبيت

#### 1. استنساخ المشروع
```bash
git clone <repository-url>
cd HR-Genie
```

#### 2. تثبيت الاعتماديات
```bash
composer install
npm install
```

#### 3. إعداد البيئة
```bash
cp .env.example .env
php artisan key:generate
```

#### 4. إعداد قاعدة البيانات
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=hr_genie
DB_USERNAME=root
DB_PASSWORD=your_password
```

```bash
# إنشاء قاعدة البيانات
mysql -u root -p
CREATE DATABASE hr_genie CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
exit;

# تشغيل Migrations
php artisan migrate
```

#### 5. إنشاء بيانات تجريبية (اختياري)
```bash
php artisan db:seed
# أو
php artisan setup:demo-data
```

#### 6. بناء الأصول
```bash
npm run build
```

#### 7. إعداد التخزين
```bash
php artisan storage:link
```

#### 8. تشغيل الخادم
```bash
# التطوير
php artisan serve
# أو
composer run dev

# الإنتاج
# استخدم Apache أو Nginx
```

### 7.3 إعدادات البيئة المهمة

#### التطبيق
```env
APP_NAME="Corewise"
APP_ENV=production
APP_DEBUG=false
APP_URL=https://yourdomain.com
APP_LOCALE=ar
APP_FALLBACK_LOCALE=en
```

#### قاعدة البيانات
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=hr_genie
DB_USERNAME=root
DB_PASSWORD=
```

#### البريد الإلكتروني
```env
MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=your-email@gmail.com
MAIL_PASSWORD=your-app-password
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=noreply@yourdomain.com
MAIL_FROM_NAME="${APP_NAME}"
```

#### Broadcasting (WebSocket)
```env
# Laravel Reverb
BROADCAST_CONNECTION=reverb
REVERB_APP_ID=your-app-id
REVERB_APP_KEY=your-app-key
REVERB_APP_SECRET=your-app-secret
REVERB_HOST=localhost
REVERB_PORT=8080

# أو Pusher
BROADCAST_CONNECTION=pusher
PUSHER_APP_ID=your-app-id
PUSHER_APP_KEY=your-app-key
PUSHER_APP_SECRET=your-app-secret
PUSHER_APP_CLUSTER=eu
```

#### Queue
```env
QUEUE_CONNECTION=database
# أو redis للأداء الأفضل
```

#### Session
```env
SESSION_DRIVER=database
SESSION_LIFETIME=120
SESSION_ENCRYPT=true
SESSION_SECURE_COOKIE=true
```

---

## 8. الأوامر المخصصة (Artisan Commands)

### 8.1 أوامر الإعداد

#### إنشاء شركة
```bash
php artisan create:company
```
- ينشئ شركة جديدة
- يطلب اسم الشركة والبيانات

#### إنشاء مستخدم HR
```bash
php artisan create:hr-user
```
- ينشئ مستخدم بصلاحيات HR
- يطلب البريد وكلمة المرور

#### إنشاء بيانات تجريبية
```bash
php artisan setup:demo-data
```
- ينشئ شركة تجريبية
- موظفين، حضور، مهام، مستندات

#### تعيين الأدوار
```bash
php artisan assign:roles
```
- يعين الأدوار للمستخدمين الموجودين

### 8.2 أوامر الصيانة

#### تنظيف سجل OCR القديم
```bash
php artisan cleanup:old-ocr-history
```
- يحذف سجلات OCR الأقدم من 90 يوم

#### أرشفة الفعاليات القديمة
```bash
php artisan archive:old-calendar-events
```
- ينقل الفعاليات القديمة للأرشيف

#### تسجيل خروج تلقائي للغائبين
```bash
php artisan auto:checkout-missing
```
- يسجل خروج تلقائي للموظفين الذين نسوا

### 8.3 جدولة المهام (Task Scheduling)

في `app/Console/Kernel.php`:
```php
protected function schedule(Schedule $schedule)
{
    // تسجيل خروج تلقائي يومياً الساعة 11 مساءً
    $schedule->command('auto:checkout-missing')
             ->dailyAt('23:00');
    
    // تنظيف OCR أسبوعياً
    $schedule->command('cleanup:old-ocr-history')
             ->weekly();
    
    // أرشفة الفعاليات شهرياً
    $schedule->command('archive:old-calendar-events')
             ->monthly();
}
```

تشغيل Scheduler:
```bash
# إضافة في Cron
* * * * * cd /path-to-project && php artisan schedule:run >> /dev/null 2>&1
```

---

## 9. الاستضافة والنشر

### 9.1 خيارات الاستضافة

#### 1. الاستضافة المشتركة (Shared Hosting)
- **المناسب لـ**: شركات صغيرة
- **المتطلبات**: 
  - PHP 8.3+
  - MySQL
  - SSH Access (مفضل)
- **الأمثلة**: Hostinger, Bluehost, SiteGround

#### 2. VPS (Virtual Private Server)
- **المناسب لـ**: شركات متوسطة
- **المزايا**:
  - تحكم كامل
  - أداء أفضل
  - قابل للتوسع
- **الأمثلة**: DigitalOcean, Linode, Vultr

#### 3. Cloud Platforms
- **المناسب لـ**: شركات كبيرة
- **الأمثلة**:
  - AWS (Amazon Web Services)
  - Google Cloud Platform
  - Microsoft Azure

#### 4. Laravel-Specific Hosting
- **Laravel Forge**: إدارة خوادم Laravel
- **Laravel Vapor**: Serverless على AWS
- **Ploi**: بديل لـ Forge

#### 5. Railway (مدعوم في المشروع)
- منصة سحابية حديثة
- نشر تلقائي من Git
- قاعدة بيانات مدمجة
- سهل الاستخدام

### 9.2 خطوات النشر

#### على VPS (Ubuntu)

1. **تثبيت المتطلبات**
```bash
# تحديث النظام
sudo apt update && sudo apt upgrade -y

# تثبيت PHP 8.3
sudo apt install php8.3 php8.3-fpm php8.3-mysql php8.3-mbstring \
php8.3-xml php8.3-bcmath php8.3-curl php8.3-gd -y

# تثبيت MySQL
sudo apt install mysql-server -y

# تثبيت Composer
curl -sS https://getcomposer.org/installer | php
sudo mv composer.phar /usr/local/bin/composer

# تثبيت Node.js
curl -fsSL https://deb.nodesource.com/setup_18.x | sudo -E bash -
sudo apt install nodejs -y
```

2. **رفع المشروع**
```bash
cd /var/www
sudo git clone <repository-url> hr-genie
cd hr-genie
sudo chown -R www-data:www-data /var/www/hr-genie
```

3. **تثبيت الاعتماديات**
```bash
composer install --optimize-autoloader --no-dev
npm install
npm run build
```

4. **إعداد البيئة**
```bash
cp .env.example .env
php artisan key:generate
# تعديل .env بإعدادات الإنتاج
```

5. **إعداد قاعدة البيانات**
```bash
mysql -u root -p
CREATE DATABASE hr_genie;
exit;

php artisan migrate --force
```

6. **تحسين الأداء**
```bash
php artisan config:cache
php artisan route:cache
php artisan view:cache
php artisan event:cache
```

7. **إعداد Nginx**
```nginx
server {
    listen 80;
    server_name yourdomain.com;
    root /var/www/hr-genie/public;

    add_header X-Frame-Options "SAMEORIGIN";
    add_header X-Content-Type-Options "nosniff";

    index index.php;

    charset utf-8;

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location = /favicon.ico { access_log off; log_not_found off; }
    location = /robots.txt  { access_log off; log_not_found off; }

    error_page 404 /index.php;

    location ~ \.php$ {
        fastcgi_pass unix:/var/run/php/php8.3-fpm.sock;
        fastcgi_param SCRIPT_FILENAME $realpath_root$fastcgi_script_name;
        include fastcgi_params;
    }

    location ~ /\.(?!well-known).* {
        deny all;
    }
}
```

8. **SSL Certificate**
```bash
sudo apt install certbot python3-certbot-nginx -y
sudo certbot --nginx -d yourdomain.com
```

9. **إعداد Queue Worker**
```bash
# إنشاء Supervisor config
sudo nano /etc/supervisor/conf.d/hr-genie-worker.conf
```

```ini
[program:hr-genie-worker]
process_name=%(program_name)s_%(process_num)02d
command=php /var/www/hr-genie/artisan queue:work --sleep=3 --tries=3
autostart=true
autorestart=true
user=www-data
numprocs=2
redirect_stderr=true
stdout_logfile=/var/www/hr-genie/storage/logs/worker.log
```

```bash
sudo supervisorctl reread
sudo supervisorctl update
sudo supervisorctl start hr-genie-worker:*
```

### 9.3 النسخ الاحتياطي

#### قاعدة البيانات
```bash
# يومياً
mysqldump -u root -p hr_genie > backup_$(date +%Y%m%d).sql

# مع Cron
0 2 * * * mysqldump -u root -p'password' hr_genie > /backups/db_$(date +\%Y\%m\%d).sql
```

#### الملفات
```bash
# النسخ الاحتياطي
tar -czf storage_backup_$(date +%Y%m%d).tar.gz storage/

# مع Cron
0 3 * * * tar -czf /backups/storage_$(date +\%Y\%m\%d).tar.gz /var/www/hr-genie/storage/
```

---

## 10. الخلاصة

### نقاط القوة

1. **شامل**: يغطي جميع احتياجات الموارد البشرية
2. **حديث**: تقنيات حديثة (Laravel 12, Livewire 4, Tailwind 3)
3. **آمن**: حماية متعددة الطبقات
4. **قابل للتوسع**: بنية معمارية قابلة للنمو
5. **متعدد اللغات**: دعم العربية والإنجليزية والفرنسية
6. **ذكي**: تكامل مع AI لتحليل السير الذاتية
7. **فوري**: اتصالات WebSocket للتحديثات الفورية
8. **مرن**: قابل للتخصيص حسب احتياجات الشركة

### التقنيات الأساسية المستخدمة

| المكون | التقنية | السبب |
|--------|---------|-------|
| Backend Framework | Laravel 12 | قوي، آمن، موثوق |
| Database | MySQL | ACID، علاقات قوية، أداء عالي |
| Frontend | Livewire + Tailwind | سرعة التطوير، تفاعلية |
| Real-time | Laravel Reverb | اتصالات فورية |
| Authentication | Laravel Breeze | نظام مصادقة جاهز |
| Authorization | Spatie Permission | صلاحيات مرنة |
| PDF Parsing | Smalot PDF Parser | تحليل السير الذاتية |
| Build Tool | Vite | سرعة وأداء |
| Automation | N8n | سير عمل ذكي |

### الاستخدام المثالي

هذا النظام مثالي لـ:
- الشركات الصغيرة والمتوسطة (10-500 موظف)
- الشركات التي تحتاج نظام HR شامل
- الشركات التي تريد أتمتة عمليات HR
- الشركات متعددة الفروع
- الشركات التي تحتاج تقارير دقيقة

---

## ملاحظات للمناقشة

### أسئلة متوقعة وإجاباتها

**س: لماذا اخترت Laravel؟**
ج: Laravel هو أقوى إطار عمل PHP، يوفر أمان عالي، أدوات متكاملة، مجتمع ضخم، وتوثيق ممتاز. يسرع التطوير ويضمن جودة الكود.

**س: لماذا MySQL وليس PostgreSQL أو MongoDB؟**
ج: MySQL مثالي لهذا المشروع لأنه:
- يدعم ACID للمعاملات المالية
- علاقات قوية بين الجداول
- أداء ممتاز للقراءة والكتابة
- دعم واسع في الاستضافات
- مجاني ومفتوح المصدر
- مجتمع ضخم وتوثيق شامل

**س: كيف تضمن أمان البيانات المالية؟**
ج: 
- استخدام DECIMAL بدلاً من FLOAT للدقة
- معاملات Database Transactions
- تشفير البيانات الحساسة
- صلاحيات دقيقة
- سجل تدقيق كامل

**س: كيف يتعامل النظام مع الشركات المتعددة؟**
ج: Multi-tenancy عبر `company_id` في كل جدول، مع عزل تام للبيانات.

**س: ما هي خطة التوسع المستقبلية؟**
ج:
- تطبيق موبايل (Flutter)
- تقارير متقدمة (BI)
- تكامل مع أنظمة محاسبية
- AI أكثر تقدماً
- دعم لغات إضافية

---

**تم إعداد هذا التوثيق بواسطة**: فريق تطوير Corewise
**التاريخ**: 2026
**الإصدار**: 1.0
