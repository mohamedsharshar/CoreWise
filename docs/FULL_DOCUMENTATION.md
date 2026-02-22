# 📖 HR Genie - التوثيق الشامل الكامل
# Full Comprehensive Documentation

> **هذا الملف يجمع كل المعلومات من جميع ملفات التوثيق في مكان واحد**
> This file consolidates ALL documentation from every file in the `docs/` directory.

---

## 📑 جدول المحتويات | Table of Contents

1. [نظرة عامة على المشروع](#1-نظرة-عامة-على-المشروع)
2. [التقنيات المستخدمة](#2-التقنيات-المستخدمة)
3. [البنية المعمارية](#3-البنية-المعمارية)
4. [قاعدة البيانات](#4-قاعدة-البيانات)
5. [الميزات الرئيسية](#5-الميزات-الرئيسية)
6. [نظام الشركات وكود الانضمام](#6-نظام-الشركات-وكود-الانضمام)
7. [نظام الرواتب](#7-نظام-الرواتب)
8. [نظام الـ Chatbot (RAG)](#8-نظام-الـ-chatbot-rag)
9. [الأمان والحماية](#9-الأمان-والحماية)
10. [الأدوار والصلاحيات](#10-الأدوار-والصلاحيات)
11. [تحسين محركات البحث (SEO)](#11-تحسين-محركات-البحث-seo)
12. [الترجمات](#12-الترجمات)
13. [Real-Time Chat و WebSocket](#13-real-time-chat-و-websocket)
14. [التثبيت والإعداد](#14-التثبيت-والإعداد)
15. [إصلاحات وملاحظات تقنية](#15-إصلاحات-وملاحظات-تقنية)
16. [الرسومات البيانية (Mermaid)](#16-الرسومات-البيانية-mermaid)
17. [دليل المناقشة والأسئلة المتوقعة](#17-دليل-المناقشة-والأسئلة-المتوقعة)
18. [الإحصائيات والمعلومات العامة](#18-الإحصائيات-والمعلومات-العامة)

---

# 1. نظرة عامة على المشروع

## ما هو HR Genie؟
نظام شامل لإدارة الموارد البشرية (HRMS) مصمم للشركات الصغيرة والمتوسطة. يوفر حلاً متكاملاً يشمل:

- **نظام التوظيف الذكي (ATS)** مع تحليل AI للسير الذاتية
- **إدارة الحضور والانصراف** مع تتبع GPS
- **معالجة الرواتب** مع حساب الضرائب والتأمينات
- **إدارة المستندات** مع OCR واستخراج النصوص  
- **إدارة المهام** مع تتبع الوقت
- **دردشة فورية** (Real-time Chat) مع WebSocket
- **تقويم وفعاليات**
- **بوابة الموظف الذاتية**

## لماذا هو مهم؟
1. يقلل العمل اليدوي في إدارة الموارد البشرية
2. يحسن الدقة في حساب الرواتب والضرائب
3. يسرع عملية التوظيف بالذكاء الاصطناعي
4. يوفر رؤى وتقارير لاتخاذ قرارات أفضل
5. يدعم اللغة العربية والإنجليزية والفرنسية
6. يدعم قوانين الضرائب لـ 7 دول عربية

---

# 2. التقنيات المستخدمة

## Technology Stack

| المكون | التقنية | الإصدار | لماذا؟ |
|--------|---------|---------|--------|
| Backend | Laravel | 12.x | إطار عمل قوي وآمن، MVC، مجتمع ضخم |
| Language | PHP | 8.3+ | أداء عالي، Type safety |
| Database | MySQL | 5.7+ | ACID, DECIMAL للأموال، علاقات قوية |
| Frontend | Livewire | 4.1 | واجهات تفاعلية بدون JS معقد |
| CSS | Tailwind CSS | 3.1 | Utility-first، حجم صغير |
| Build Tool | Vite | 7.0 | سريع، HMR |
| WebSocket | Laravel Reverb | 1.0 | اتصالات فورية |
| Auth | Laravel Breeze | 2.3 | مصادقة آمنة |
| Permissions | Spatie Permission | 6.24 | RBAC |
| AI/Automation | N8n | - | أتمتة تحليل السير الذاتية |

### لماذا Laravel؟
- إطار عمل قوي وآمن
- يوفر أدوات متكاملة (Auth, ORM, Queue, Broadcasting)
- مجتمع ضخم وتوثيق ممتاز
- يسرع التطوير بشكل كبير
- يضمن جودة الكود عبر MVC pattern
- Built-in security features

### لماذا MySQL وليس PostgreSQL أو MongoDB؟
- **ACID Compliance**: مهم جداً للمعاملات المالية (الرواتب)
- **العلاقات القوية**: Foreign Keys لضمان سلامة البيانات
- **DECIMAL Type**: دقة عالية للأموال (لا نستخدم Float)
- **الأداء**: ممتاز للقراءة والكتابة
- **الدعم**: متوفر في كل الاستضافات
- **المجتمع**: ضخم وتوثيق شامل
- **التكلفة**: مجاني ومفتوح المصدر

**مثال عملي على أهمية DECIMAL:**
```sql
-- خطأ: استخدام FLOAT للأموال
FLOAT: 1500.50 * 0.1 = 150.04999999 ❌

-- صحيح: استخدام DECIMAL
DECIMAL(10,2): 1500.50 * 0.1 = 150.05 ✅
```

### لماذا Livewire?
- واجهات تفاعلية بدون JavaScript معقد
- تطوير أسرع
- تكامل مع Laravel
- Real-time capabilities

### لماذا Tailwind CSS?
- Utility-first approach
- حجم صغير في الإنتاج
- Highly customizable
- سهولة التصميم المتجاوب

---

# 3. البنية المعمارية

## High-Level Architecture
النظام يتبع نمط MVC (Model-View-Controller) مع بنية طبقية:

```
Client Layer (Browser/Mobile)
    ↓
Application Layer (Laravel Controllers + Livewire Components)
    ↓
Business Logic Layer (Services + Models)
    ↓
Data Layer (MySQL Database)
    ↓
External Services (N8n AI, Laravel Reverb WebSocket)
```

## MVC Pattern في HR Genie:
- **Model**: Eloquent ORM للتواصل مع MySQL
- **View**: Blade Templates + Livewire Components
- **Controller**: HTTP Controllers + Livewire Components

## Layered Architecture:
1. **Presentation Layer**: Blade + Tailwind CSS + Livewire
2. **Application Layer**: Controllers, Middleware, Form Requests
3. **Domain Layer**: Models, Services, Events
4. **Infrastructure Layer**: MySQL, Storage, Cache, Queue

## Component Design:
- **Attendance Management**: تسجيل GPS، حساب تلقائي، محرك قواعد
- **Payroll Processing**: حساب ضرائب، تأمينات، كشوف رواتب
- **ATS System**: تحليل AI، ترتيب متقدمين، إدارة مقابلات
- **Task Management**: تتبع وقت، مؤقت، تقارير إنتاجية
- **Document Management**: OCR، صلاحيات، سجل تدقيق

---

# 4. قاعدة البيانات

## ERD - الجداول الرئيسية:

### جداول المستخدمين والشركات:
- `users` - المستخدمين (مع company_id)
- `companies` - الشركات (مع join_code)
- `otps` - أكواد التحقق
- `sessions` - الجلسات

### جداول الحضور:
- `attendances` - سجلات الحضور
- `work_schedules` - جداول العمل
- `leaves` - الإجازات

### جداول الرواتب (10 جداول):
- `salary_templates` - قوالب الرواتب
- `salary_allowances` - بدلات القوالب
- `salary_deductions` - خصومات القوالب
- `country_tax_rules` - قواعد الضرائب (7 دول)
- `employee_salaries` - رواتب الموظفين
- `employee_allowances` - بدلات الموظفين
- `employee_deductions` - خصومات الموظفين
- `payroll_runs` - دورات الرواتب الشهرية
- `payslips` - كشوف الرواتب
- `payroll_adjustments` - التعديلات

### جداول التوظيف (ATS):
- `job_listings` - إعلانات الوظائف
- `applicants` - المتقدمين
- `interviews` - المقابلات

### جداول أخرى:
- `documents` - المستندات
- `tasks` - المهام
- `messages` - الرسائل
- `calendar_events` - الأحداث
- `notifications` - الإشعارات

## أداء قاعدة البيانات:
- **نوع**: MySQL 8.0+
- **الحد الأقصى للسجلات**: 10 مليون سجل
- **معدل الاستجابة**: أقل من 200ms للاستعلامات البسيطة
- **النسخ الاحتياطي**: يومي تلقائي

---

# 5. الميزات الرئيسية

## 5.1 نظام التوظيف الذكي (ATS)
- تحليل AI للسير الذاتية عبر N8n
- ترتيب المتقدمين تلقائياً
- إدارة المقابلات مع تقويم تفاعلي
- بوابة مهنية عامة (Career Portal)
- Pipeline Management
- إرسال إشعارات للمتقدمين

## 5.2 نظام الحضور والانصراف
- تسجيل حضور مع GPS
- حساب تلقائي للتأخير والمغادرة المبكرة والوقت الإضافي
- محرك قواعد ذكي
- دعم جداول عمل مختلفة
- طلبات الإجازات مع سير عمل الموافقة
- تقارير الحضور الشهرية

**كيف يعمل:**
1. الموظف يسجل حضور (Check-in) مع GPS
2. النظام يحصل على جدول العمل
3. محرك القواعد يحسب:
   - التأخير (إذا بعد وقت البداية + فترة السماح)
   - المغادرة المبكرة (إذا قبل وقت الانصراف)
   - الوقت الإضافي (إذا أكثر من الساعات المتوقعة)
   - الغياب (إذا لم يسجل حضور)

## 5.3 نظام الرواتب
*(تفاصيل كاملة في القسم 7)*

## 5.4 إدارة المستندات
- رفع مستندات متعددة الأنواع
- تحكم في الصلاحيات (ACL)
- استخراج نصوص OCR
- سجل تدقيق كامل
- تصنيف المستندات حسب النوع
- تتبع المستندات المنتهية

## 5.5 إدارة المهام
- إنشاء وتعيين مهام للموظفين
- تتبع حالات المهام (pending, in_progress, completed, etc.)
- مؤقت مدمج لتتبع الوقت
- أولويات المهام
- تقارير الإنتاجية

## 5.6 الدردشة الفورية (Real-time Chat)
- رسائل فورية عبر WebSocket (Laravel Reverb)
- Toast Notifications في جميع صفحات Dashboard
- صوت إشعار عند وصول رسالة جديدة
- عداد الرسائل غير المقروءة
- حالة المستخدم (متصل/غير متصل)
- علامات القراءة

## 5.7 التقويم والفعاليات
- إنشاء أحداث واجتماعات
- تذكيرات
- ربط مع المهام
- عرض شهري/أسبوعي/يومي

---

# 6. نظام الشركات وكود الانضمام

## المميزات:
- كل شركة لها كود انضمام فريد (8 أحرف)
- الموظفين يرتبطون بالشركة عند التسجيل
- عداد تلقائي لعدد الموظفين
- إمكانية تفعيل/تعطيل الشركة
- معلومات كاملة للشركة (اسم، إيميل، هاتف، موقع، عنوان، مجال)

## جدول `companies`:
| الحقل | النوع | الوصف |
|-------|-------|-------|
| id | bigint | المعرف |
| name | string | اسم الشركة بالعربي |
| name_en | string | اسم الشركة بالإنجليزي |
| join_code | string(8) | كود الانضمام - فريد |
| email | string | البريد الإلكتروني |
| phone | string | رقم الهاتف |
| website | string | الموقع الإلكتروني |
| address | string | العنوان |
| logo | string | الشعار |
| industry | string | المجال |
| employee_count | integer | عدد الموظفين |
| is_active | boolean | نشط/غير نشط |

## خطوات التسجيل:
1. **الخطوة 1**: إدخال الإيميل + كود الانضمام (8 أحرف) → النظام يتحقق ويرسل OTP
2. **الخطوة 2**: التحقق من OTP (6 أرقام، صالح 10 دقائق)
3. **الخطوة 3**: إكمال البيانات (اسم، كلمة مرور) → إنشاء الحساب وربطه بالشركة

## أوامر إدارة الشركات:
```bash
# إنشاء شركة جديدة (تفاعلي)
php artisan company:create

# تجديد كود انضمام لشركة
php artisan company:generate-code {company_id}

# إنشاء شركات تجريبية
php artisan db:seed --class=CompanySeeder

# أكواد تجريبية: DEMO2026, SUCCESS1
```

## Routes:
```
GET  /register                    - صفحة التسجيل
POST /register/send-otp           - إرسال OTP
GET  /register/verify             - صفحة التحقق من OTP
POST /register/verify             - التحقق من OTP
POST /register/resend-otp         - إعادة إرسال OTP
GET  /register/complete           - صفحة إكمال التسجيل
POST /register/complete           - إنشاء الحساب

GET    /dashboard/company                    - معلومات الشركة
GET    /dashboard/company/settings           - إعدادات الشركة (HR)
PATCH  /dashboard/company/settings           - تحديث الشركة (HR)
POST   /dashboard/company/regenerate-code    - تجديد كود الانضمام (HR)
```

---

# 7. نظام الرواتب

## نظرة عامة:
نظام رواتب متكامل يدعم قوالب الرواتب، البدلات والخصومات، قوانين الضرائب لـ 7 دول عربية، حساب تلقائي، وكشوف رواتب شهرية.

## هيكل قاعدة البيانات (10 جداول):

### `salary_templates` - قوالب الرواتب
| الحقل | النوع | الوصف |
|-------|-------|-------|
| name | string | اسم القالب |
| job_title | string | المسمى الوظيفي |
| department | string | القسم |
| country_code | string(2) | كود الدولة (EG, SA, AE) |
| basic_salary | decimal | الراتب الأساسي |

### `salary_allowances` - بدلات القالب
| الحقل | النوع | الوصف |
|-------|-------|-------|
| template_id | bigint | معرف القالب |
| name | string | اسم البدل |
| type | string | fixed أو percentage |
| amount | decimal | المبلغ أو النسبة |
| is_taxable | boolean | خاضع للضريبة؟ |
| is_social_insurance | boolean | خاضع للتأمينات؟ |

### `country_tax_rules` - قواعد الضرائب حسب الدولة
| الحقل | النوع | الوصف |
|-------|-------|-------|
| country_code | string(2) | كود الدولة |
| tax_threshold | decimal | الحد الأدنى المعفى |
| tax_brackets | json | شرائح الضريبة |
| social_insurance_employee | decimal | نسبة تأمينات الموظف |
| social_insurance_employer | decimal | نسبة تأمينات صاحب العمل |
| has_wps | boolean | يدعم WPS? |
| has_gosi | boolean | يدعم GOSI? |

### `employee_salaries` - رواتب الموظفين
يحتوي على: basic_salary, gross_salary, net_salary, total_allowances, total_deductions, income_tax, social_insurance, currency, payment_method, bank_name, bank_account, iban, effective_date

### `payroll_runs` - دورات الرواتب الشهرية
يحتوي على: period, start_date, end_date, payment_date, status (draft/processing/approved/paid), total_gross, total_net, total_tax, employee_count

### `payslips` - كشوف الرواتب
يحتوي على: payslip_number (فريد), تفاصيل الراتب, allowances_breakdown (JSON), deductions_breakdown (JSON), working_days, absent_days, late_days, overtime_hours/amount, status (pending/sent/viewed)

### `payroll_adjustments` - تعديلات (مكافآت/خصومات إضافية)

## الدول المدعومة (7 دول):

| الدولة | ضريبة الدخل | تأمينات الموظف | تأمينات صاحب العمل | WPS | GOSI |
|--------|------------|----------------|---------------------|-----|------|
| 🇪🇬 مصر | تصاعدية 0-25% | 14% | 18.75% | ❌ | ❌ |
| 🇸🇦 السعودية | 0% | GOSI 10% | GOSI 12% | ✅ | ✅ |
| 🇦🇪 الإمارات | 0% | 5% | 12.5% | ✅ | ❌ |
| 🇰🇼 الكويت | 0% | 10.5% | 11.5% | ❌ | ❌ |
| 🇶🇦 قطر | 0% | 5% | 10% | ✅ | ❌ |
| 🇧🇭 البحرين | 0% | 7% | 12% | ❌ | ❌ |
| 🇴🇲 عُمان | 0% | 7% | 11.5% | ❌ | ❌ |

## معادلات الحساب:

### 1. الراتب الإجمالي
```
Gross = Basic + Allowances
```

### 2. التأمينات (مثال مصر)
```
Insurance = min(Basic, 10900) × 14%
```

### 3. الضريبة (مصر - تصاعدية)
```
الشريحة 1: 0 - 15,000: 0%
الشريحة 2: 15,001 - 30,000: 2.5%
الشريحة 3: 30,001 - 45,000: 10%
الشريحة 4: 45,001 - 60,000: 15%
الشريحة 5: 60,001 - 200,000: 20%
الشريحة 6: 200,001 - 400,000: 22.5%
الشريحة 7: 400,001+: 25%
```

### 4. الراتب الصافي
```
Net = Gross - Tax - Insurance - Deductions
```

## مثال حساب كامل (موظف في مصر):
```
الراتب الأساسي: 10,000 جنيه
بدل سكن: 2,000 | بدل انتقال: 500 | بدل طعام: 300

1. Gross = 10,000 + 2,000 + 500 + 300 = 12,800 جنيه
2. Insurance = 10,000 × 14% = 1,400 جنيه
3. Annual Taxable = 12,800 × 12 = 153,600 جنيه
   Tax = 22,845 جنيه سنوياً = 1,903.75 شهرياً
4. Net = 12,800 - 1,400 - 1,903.75 = 9,496.25 جنيه
```

## سير العمل الشهري:
1. HR ينشئ دورة رواتب جديدة
2. النظام يحسب تلقائياً (أيام عمل/غياب/تأخير + وقت إضافي + بدلات/خصومات + ضرائب/تأمينات)
3. HR يراجع ويعتمد
4. النظام يرسل كشوف الرواتب للموظفين
5. الموظفون يشاهدون ويحملون كشوف رواتبهم

---

# 8. نظام الـ Chatbot (RAG)

## نظرة عامة:
Chatbot ذكي لنظام HR باستخدام تقنية RAG (Retrieval Augmented Generation) مع Python، يُرفع على Hugging Face Spaces ويُربط بمشروع Laravel.

## الهيكل:
```
hr-chatbot-rag/
├── app.py                          # التطبيق الرئيسي (FastAPI)
├── requirements.txt                # المكتبات المطلوبة
├── Dockerfile                      # للرفع على Hugging Face
├── knowledge_base/                 # قاعدة المعرفة (JSON)
│   ├── index.json                  # فهرس الملفات
│   ├── salaries_benefits.json      # الرواتب والمزايا
│   ├── training_development.json   # التدريب والتطوير
│   ├── performance_evaluation.json # تقييم الأداء
│   └── ... (12 ملف)
├── utils/
│   ├── json_loader.py              # تحميل ملفات JSON
│   ├── document_processor.py       # معالجة المستندات
│   └── rag_chain.py                # سلسلة RAG
└── embeddings/vectorstore/         # FAISS Vector Store
```

## التقنيات المستخدمة:
- **FastAPI**: للـ API
- **LangChain**: لسلسلة RAG
- **FAISS**: للـ Vector Store
- **HuggingFace Embeddings**: `paraphrase-multilingual-MiniLM-L12-v2`
- **HuggingFace LLM**: `google/flan-t5-large`

## المكونات الرئيسية:

### 1. JSONKnowledgeLoader
يحمل ملفات JSON من knowledge_base ويحولها إلى LangChain Documents مع metadata.

### 2. DocumentProcessor
يقسم المستندات الكبيرة إلى أجزاء صغيرة (chunks) للـ RAG، مع إزالة التكرار وإثراء metadata.

### 3. HRChatbotRAG
سلسلة RAG كاملة: Embeddings → Vector Store (FAISS) → Retriever (MMR) → LLM → Answer
- يدعم العربية
- يُرجع المصادر مع كل إجابة
- يقدم feedback system

## API Endpoints:
```
GET  /           - الصفحة الرئيسية / Health Check
GET  /health     - فحص صحة الـ API
POST /chat       - إرسال رسالة للـ Chatbot
POST /search     - بحث في قاعدة المعرفة
GET  /stats      - إحصائيات قاعدة المعرفة
POST /feedback   - تقديم تقييم للإجابة
GET  /categories - قائمة الفئات
```

## قاعدة المعرفة:
تحتوي على 11 فئة و 88 مستند و 111 سؤال وجواب تغطي:
- الرواتب والمزايا
- التدريب والتطوير
- تقييم الأداء
- الاستقالة وإنهاء الخدمة
- العمل عن بعد
- السلوك المهني
- الصحة والسلامة
- الترقيات والمكافآت
- الشكاوى والتظلمات
- المستندات والشهادات
- ثقافة الشركة

---

# 9. الأمان والحماية

## القدرة الاستيعابية:
- **الحد الأقصى الموصى به**: 10,000 مستخدم نشط
- **المستخدمين المتزامنين**: 1,000 مستخدم
- **عدد الشركات**: غير محدود (Multi-tenant)

## المصادقة (Authentication):
- Session-based authentication للويب
- OTP (One-Time Password) للعمليات الحساسة
- Role-based access control (RBAC) عبر Spatie Permission
- Bcrypt password hashing
- Session timeout (120 دقيقة)
- CSRF protection

## Middleware الأمنية:
1. **SecurityHeaders**: CSP, X-Frame-Options, X-Content-Type-Options
2. **SanitizeInput**: تنظيف المدخلات من XSS
3. **VerifyCsrfToken**: التحقق من CSRF token
4. **ThrottleRequests**: Rate limiting
5. **CheckHrRole**: التحقق من صلاحيات HR
6. **EnsureEmployeeSession**: التحقق من جلسة الموظف
7. **EnsureHrSession**: التحقق من جلسة HR

## Rate Limiting:
| العملية | الحد |
|---------|------|
| تسجيل الدخول | 5 محاولات/دقيقة |
| تسجيل دخول HR | 3 محاولات/دقيقة |
| التسجيل | 3 محاولات/دقيقة |
| إعادة تعيين كلمة المرور | 5 محاولات/دقيقة |
| إرسال OTP | 2 محاولات/دقيقة |

## حماية البيانات:
- كلمات المرور مشفرة بـ bcrypt
- SQL Injection prevention عبر Eloquent ORM
- XSS prevention عبر Output escaping
- HTTPS إلزامي في الإنتاج
- تشفير الملفات الحساسة (اختياري)

## Security Headers:
```
Content-Security-Policy: default-src 'self'
X-Frame-Options: SAMEORIGIN
X-Content-Type-Options: nosniff
Referrer-Policy: strict-origin-when-cross-origin
Permissions-Policy: geolocation=(), microphone=(), camera=()
```

## إدارة الجلسات:
- مدة الجلسة: 120 دقيقة
- نوع التخزين: Database
- HTTP-only, Secure Cookies
- SameSite: Lax
- تجديد تلقائي للـ Session ID بعد تسجيل الدخول
- منع Session Fixation attacks

## نظام إدارة الملفات:
- **المساحة الموصى بها**: 100 GB - 1 TB
- **حد المستندات العامة**: 10 MB
- **حد السير الذاتية**: 5 MB
- **حد ملفات OCR**: 20 MB
- **الأنواع المدعومة**: PDF, DOC, DOCX, XLS, XLSX, PPT, PPTX, TXT, JPG, PNG, GIF, WEBP, ZIP, RAR
- **التحقق**: MIME type + Whitelist approach

## إعدادات PHP:
```ini
upload_max_filesize = 50M
post_max_size = 50M
max_execution_time = 300
memory_limit = 256M
```

## Audit Trail:
- تعديلات المستندات متتبعة
- سجل إجراءات المستخدم مفعل
- سجل التغييرات للبيانات الحساسة كامل
- محاولات المصادقة مسجلة

## قائمة التحقق للإنتاج:
- [ ] وضع التصحيح معطل (APP_DEBUG=false)
- [ ] HTTPS مفروض
- [ ] Security headers مكونة
- [ ] Rate limiting مفعل
- [ ] سجل الأخطاء مكون
- [ ] بيانات اعتماد قاعدة البيانات آمنة
- [ ] صلاحيات الملفات صحيحة
- [ ] استراتيجية النسخ الاحتياطي مطبقة

---

# 10. الأدوار والصلاحيات

## 1. الموظف (Employee)
**الصلاحيات:**
- عرض لوحة التحكم الشخصية
- إدارة الحضور والانصراف (check-in/check-out)
- طلب الإجازات
- عرض المستندات الشخصية
- استخدام نظام المحادثات
- عرض المهام المسندة
- عرض الراتب والمعاملات المالية الشخصية

**القيود:**
- لا يمكن عرض بيانات الموظفين الآخرين
- لا يمكن الوصول لإعدادات النظام
- لا يمكن إدارة المتقدمين للوظائف

## 2. موظف الموارد البشرية (HR)
**الصلاحيات:**
- جميع صلاحيات الموظف +
- عرض لوحة تحكم HR
- إدارة جميع الموظفين
- إدارة نظام تتبع المتقدمين (ATS)
- مراجعة طلبات الإجازات
- إدارة الرواتب والمعاملات المالية
- عرض التقارير والإحصائيات

**القيود:**
- لا يمكن تعديل إعدادات النظام الأساسية
- لا يمكن حذف الشركة

## 3. المسؤول (Admin/Super-Admin)
**الصلاحيات:**
- جميع صلاحيات HR +
- إدارة إعدادات النظام الكاملة
- إدارة الشركات
- إنشاء وحذف المستخدمين
- تعديل الأدوار والصلاحيات
- إدارة النسخ الاحتياطية
- مراقبة أداء النظام

## جدول المقارنة:

| الميزة | الموظف | HR | Admin |
|--------|--------|-----|-------|
| عرض Dashboard الشخصي | ✅ | ✅ | ✅ |
| عرض Dashboard HR | ❌ | ✅ | ✅ |
| إدارة الحضور الشخصي | ✅ | ✅ | ✅ |
| إدارة حضور الآخرين | ❌ | ✅ | ✅ |
| عرض المستندات الشخصية | ✅ | ✅ | ✅ |
| عرض مستندات الآخرين | ❌ | ✅ | ✅ |
| إدارة ATS | ❌ | ✅ | ✅ |
| إدارة الرواتب | ❌ | ✅ | ✅ |
| إدارة الشركات | ❌ | ❌ | ✅ |
| إعدادات النظام | ❌ | ❌ | ✅ |
| عرض التقارير | ❌ | ✅ | ✅ |
| النسخ الاحتياطي | ❌ | ❌ | ✅ |

## Case Studies:

### Case Study 1: الموظف "أحمد محمد" - قسم التسويق
- رصيد الإجازات: 15 يوم سنوي، 10 أيام مرضية
- الإجراءات: تسجيل انصراف، طلب إجازة، عرض المستندات، Chat مع الزملاء، عرض الراتب

### Case Study 2: موظفة HR "سارة أحمد" - مسؤولة عن 50 موظف
- Dashboard: 50 موظف، 45 حاضرين، 3 طلبات إجازة معلقة، 12 متقدم جديد
- الإجراءات: إدارة الموظفين، ATS، إدارة الحضور، إدارة الرواتب، المستندات

### Case Study 3: مسؤول النظام "محمد علي" - يدير 3 شركات
- Dashboard: 3 شركات، 150 مستخدم، 45 GB مستخدمة
- الإجراءات: إدارة الشركات، إدارة المستخدمين، إعدادات النظام، المراقبة، النسخ الاحتياطي

---

# 11. تحسين محركات البحث (SEO)

## التحسينات المطبقة:

### Meta Tags:
- ✅ Title محسّن مع الكلمات المفتاحية
- ✅ Description جذاب ومفصل
- ✅ Keywords متعددة ومستهدفة
- ✅ Robots, Language, Geo, Theme-color tags

### Open Graph (Facebook/LinkedIn):
- ✅ og:title, og:description, og:image (مع الأبعاد), og:url, og:type, og:locale

### Twitter Cards:
- ✅ twitter:card (summary_large_image), twitter:title, twitter:description, twitter:image

### Structured Data (Schema.org):
- ✅ SoftwareApplication Schema
- ✅ Organization Schema
- ✅ WebSite Schema مع SearchAction

### Sitemap.xml:
- ✅ XML Sitemap محسّن مع language alternates
- ✅ Priority و changefreq محددة
- ✅ lastmod بتاريخ ISO 8601

### Robots.txt:
- ✅ محسّن للـ crawlers مع Crawl-delay
- ✅ يمنع الصفحات الحساسة
- ✅ يتضمن رابط الـ sitemap

### PWA Manifest:
- ✅ manifest.json مع Icons متعددة
- ✅ RTL support + Arabic language

### Performance (.htaccess):
- ✅ GZIP Compression
- ✅ Browser Caching
- ✅ Security Headers
- ✅ URL Rewriting

## الكلمات المفتاحية المستهدفة:
نظام موارد بشرية، HR Genie، إدارة الموظفين، نظام الرواتب، الحضور والانصراف، نظام HR مصري، برنامج موارد بشرية، ATS، HRMS Egypt

## أدوات الفحص:
1. Google Search Console
2. Google PageSpeed Insights
3. Schema Markup Validator
4. Open Graph Debugger
5. Twitter Card Validator

---

# 12. الترجمات

## اللغات المدعومة:
1. **العربية (ar)** - اللغة الأساسية ✅
2. **الإنجليزية (en)** - كاملة ✅
3. **الفرنسية (fr)** - كاملة ✅

## ملفات الترجمة (11 ملف لكل لغة):
| الملف | المحتوى |
|-------|---------|
| attendance.php | نظام الحضور والانصراف |
| auth.php | صفحات المصادقة |
| calendar.php | التقويم والأحداث |
| dashboard.php | لوحة التحكم |
| documents.php | إدارة المستندات |
| home.php | الصفحة الرئيسية |
| messages.php | الرسائل والدردشة |
| navbar.php | القائمة الرئيسية |
| ocr.php | استخراج النصوص |
| profile.php | الملف الشخصي |
| tasks.php | إدارة المهام |

## الدول المدعومة:
🇪🇬 مصر، 🇦🇪 الإمارات، 🇸🇦 السعودية، 🇯🇴 الأردن، 🇰🇼 الكويت، 🇮🇶 العراق، 🌍 الشرق الأوسط

## إجمالي المفاتيح المترجمة: 500+ مفتاح

---

# 13. Real-Time Chat و WebSocket

## الإعداد:
يجب تشغيل 3 خدمات في terminals منفصلة:
```bash
# النافذة 1: Laravel Server
php artisan serve

# النافذة 2: WebSocket Server (Reverb)
php artisan reverb:start

# النافذة 3: Queue Worker
php artisan queue:work
```

## إعدادات .env:
```env
BROADCAST_CONNECTION=reverb
QUEUE_CONNECTION=database

REVERB_APP_ID=...
REVERB_APP_KEY=...
REVERB_APP_SECRET=...
REVERB_HOST=127.0.0.1
REVERB_PORT=8080
REVERB_SCHEME=http
```

## المميزات:
- ✅ Real-Time Messaging (بدون refresh)
- ✅ Toast Notifications في جميع صفحات Dashboard
- ✅ Notification Sound عند وصول رسائل
- ✅ Unread Badge (عداد الرسائل غير المقروءة)
- ✅ حالة المستخدم (متصل/غير متصل)
- ✅ علامات القراءة

## التحقق من التشغيل:
1. افتح: `http://localhost/test-reverb.html` → يجب أن ترى "Connection Successful!"
2. افتح Chat في نافذتين مختلفتين بمستخدمين مختلفين
3. أرسل رسالة → يجب أن تظهر فوراً بدون refresh

## Debugging (Dev Console F12):
```javascript
Echo Config: {key: "...", host: "localhost", port: 8080}
Laravel Echo initialized successfully
✅ Connected to Reverb!
```

## في Production - استخدم Supervisor:
```ini
[program:reverb]
command=php /path/to/artisan reverb:start
autostart=true
autorestart=true
user=www-data

[program:queue-worker]
command=php /path/to/artisan queue:work --tries=3
autostart=true
autorestart=true
user=www-data
numprocs=2
```

---

# 14. التثبيت والإعداد

## متطلبات الخادم:
- PHP 8.3+
- MySQL 5.7+
- 2GB RAM minimum
- 20GB storage
- Composer
- Node.js + NPM

## متطلبات العميل:
- Modern browser (Chrome 90+, Firefox 88+, Safari 14+)
- JavaScript enabled
- 1280x720 minimum resolution

## خطوات التثبيت:
```bash
# 1. استنساخ المشروع
git clone [repository-url]
cd HR-Genie/web

# 2. تثبيت المكتبات
composer install
npm install

# 3. إعداد البيئة
cp .env.example .env
php artisan key:generate

# 4. إعداد قاعدة البيانات
# (عدّل .env ببيانات MySQL)
php artisan migrate

# 5. إنشاء بيانات تجريبية
php artisan db:seed

# 6. بناء الأصول
npm run build

# 7. التشغيل
php artisan serve
php artisan reverb:start    # (terminal منفصل)
php artisan queue:work       # (terminal منفصل)
```

## إعداد البريد الإلكتروني:
```env
MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=your-email@gmail.com
MAIL_PASSWORD=your-app-password
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=your-email@gmail.com
MAIL_FROM_NAME="HR Genie"
```

## رابط بوابة HR:
```
http://your-domain.com/secure-admin-portal-2026-hrgenie
```

## أوامر مفيدة:
```bash
# تنظيف الـ Cache
php artisan config:clear
php artisan cache:clear
php artisan route:clear
php artisan view:clear

# إنشاء شركة تجريبية
php artisan db:seed --class=CompanySeeder

# فحص routes
php artisan route:list
```

---

# 15. إصلاحات وملاحظات تقنية

## إصلاح مشكلة تسجيل الدخول (419 Page Expired)

### المشكلة:
عند محاولة تسجيل الدخول كان يظهر خطأ 419 PAGE EXPIRED

### الأسباب:
1. انتهاء صلاحية الـ CSRF token
2. إعدادات الـ session غير صحيحة
3. تشفير الـ session مفعل (SESSION_ENCRYPT=true)

### الحلول المطبقة:
1. **إعدادات Session في .env:**
```env
SESSION_DRIVER=database
SESSION_LIFETIME=120
SESSION_ENCRYPT=false
SESSION_PATH=/
SESSION_DOMAIN=null
SESSION_SECURE_COOKIE=false
SESSION_SAME_SITE=lax
```

2. **تعديل config/session.php**: تقليل المدة من 480 إلى 120 دقيقة
3. **إصلاح AuthenticatedSessionController**: إزالة logout قبل login + تغيير redirect
4. **إصلاح HrLoginController**: نفس التعديلات
5. **تنظيف الـ Cache**

### التحقق:
- افتح المتصفح في وضع Incognito
- امسح الـ cookies
- جرب تسجيل الدخول مرة أخرى

---

## تحديثات 2026

### التغييرات الرئيسية:
- تحديث التواريخ في جميع ملفات التوثيق
- رابط بوابة HR: `/secure-admin-portal-2026-hrgenie` (بدلاً من 2024)
- كود الانضمام التجريبي: `DEMO2026` (بدلاً من DEMO2024)

### بعد التحديث:
```bash
php artisan config:clear
php artisan route:clear
php artisan cache:clear
```

---

# 16. الرسومات البيانية (Mermaid)

## 23 رسم بياني متوفر في `SOFTWARE_DESIGN.md`:

### System Architecture (3):
1. High-level Architecture
2. MVC Pattern
3. Layered Architecture

### Database Design (2):
1. Entity Relationship Diagram (ERD)
2. Database Schema

### Component Diagrams (5):
1. Attendance Management
2. Payroll Processing
3. ATS System
4. Task Management
5. Document Management

### Sequence Diagrams (5):
1. User Login
2. Attendance Check-in
3. Payroll Processing
4. Job Application with AI
5. Task Timer

### State Diagrams (5):
1. Task Status States
2. Applicant Status States
3. Payroll Run States
4. Document Access States
5. Attendance Calculation States

### Deployment Architecture (3):
1. Production Deployment
2. Development Environment
3. CI/CD Pipeline

## كيفية عرض الرسومات:

### الطريقة 1: GitHub (الأسهل)
ارفع الملفات على GitHub → الرسومات تظهر تلقائياً

### الطريقة 2: Mermaid Live Editor (الأفضل للتصدير)
1. افتح https://mermaid.live
2. انسخ كود أي رسم من `SOFTWARE_DESIGN.md`
3. الصق → اعرض → صدّر كـ PNG/SVG

### الطريقة 3: VS Code
1. ثبت إضافة "Markdown Preview Mermaid Support"
2. افتح `SOFTWARE_DESIGN.md`
3. اضغط Ctrl+Shift+V

---

# 17. دليل المناقشة والأسئلة المتوقعة

## ترتيب العرض التقديمي المقترح:

### 1. المقدمة (5 دقائق)
- ما هو HR Genie؟
- لماذا هو مهم؟

### 2. التقنيات المستخدمة (10 دقائق)
- عرض Tech Stack
- شرح لماذا كل تقنية
- **مهم جداً**: لماذا MySQL

### 3. البنية المعمارية (10 دقائق)
- عرض Architecture diagram
- شرح MVC pattern
- عرض Layered Architecture

### 4. قاعدة البيانات (10 دقائق)
- عرض ERD diagram
- شرح العلاقات
- شرح لماذا MySQL لهذا المشروع

### 5. الميزات الرئيسية (15 دقائق)
- ATS مع AI
- Attendance مع GPS
- Payroll مع Tax
- Document Management
- Task Management

### 6. الأمان (5 دقائق)
- كيف نحمي البيانات
- Authentication & Authorization

### 7. الخلاصة (5 دقائق)
- الملخص
- التحسينات المستقبلية

## الأسئلة المتوقعة وإجاباتها:

### ❓ لماذا استخدمت Laravel؟
- إطار عمل قوي وآمن
- يوفر أدوات متكاملة
- مجتمع ضخم وتوثيق ممتاز
- يسرع التطوير
- يضمن جودة الكود

### ❓ لماذا MySQL وليس PostgreSQL أو MongoDB؟
- **ACID**: مهم للمعاملات المالية
- **DECIMAL**: دقة عالية للأموال
- **Foreign Keys**: سلامة البيانات
- **الأداء والدعم والتكلفة**

### ❓ كيف يعمل نظام الحضور؟
1. تسجيل حضور مع GPS
2. النظام يحصل على جدول العمل
3. محرك القواعد يحسب (تأخير/مغادرة مبكرة/وقت إضافي/غياب)
4. كل شيء تلقائي

### ❓ كيف يعمل نظام الرواتب؟
1. الراتب الأساسي + البدلات + الوقت الإضافي = الإجمالي
2. الإجمالي - الخصومات - الضرائب - التأمينات = الصافي
3. يستخدم Transactions لضمان الدقة
4. يستخدم DECIMAL لدقة الأموال

### ❓ كيف تضمن أمان البيانات؟
- تشفير كلمات المرور (Bcrypt)
- HTTPS، CSRF Protection
- SQL Injection Prevention
- XSS Protection
- Rate Limiting
- عزل بيانات الشركات
- سجل تدقيق كامل

### ❓ ما هي البنية المعمارية؟
MVC + Layered Architecture → عرض الرسم البياني من SOFTWARE_DESIGN.md

### ❓ كيف صممت قاعدة البيانات؟
عرض ERD Diagram → شرح العلاقات والجداول الرئيسية

## نصائح للمناقشة:
1. **كن واثقاً** - أنت تعرف المشروع أكثر من أي شخص
2. **استخدم الرسومات** - توضح أكثر من الكلام
3. **اشرح "لماذا"** - وليس فقط "ماذا"
4. **أعط أمثلة عملية** - مثال DECIMAL vs FLOAT
5. **كن صادقاً** - إذا لم تعرف إجابة قل "سأراجع هذه النقطة"

---

# 18. الإحصائيات والمعلومات العامة

## إحصائيات المشروع:

| البند | القيمة |
|-------|--------|
| عدد ملفات التوثيق | 24 ملف |
| الحجم الإجمالي للتوثيق | ~350 KB |
| عدد الرسومات البيانية | 23 رسم Mermaid |
| اللغات المدعومة | عربي + إنجليزي + فرنسي |
| عدد مفاتيح الترجمة | 500+ مفتاح |
| عدد الدول المدعومة (ضرائب) | 7 دول |
| عدد فئات قاعدة المعرفة | 11 فئة |
| عدد مستندات الـ Chatbot | 88 مستند + 111 FAQ |

## ما يميز هذا المشروع:
1. **شامل**: يغطي كل عمليات HR
2. **حديث**: أحدث التقنيات (Laravel 12, Livewire 4)
3. **ذكي**: AI لتحليل السير الذاتية
4. **فوري**: WebSocket للتحديثات اللحظية
5. **آمن**: حماية متعددة الطبقات
6. **قابل للتوسع**: Multi-tenant architecture
7. **متعدد اللغات**: عربي، إنجليزي، فرنسي
8. **موثق بالكامل**: 350+ KB من التوثيق

## الملفات المصدرية لهذا التوثيق:
```
docs/
├── COMPANY_SYSTEM_README.md        ← نظام الشركات
├── DOCUMENTATION_SUMMARY.md        ← ملخص التوثيق
├── FULL_DOCUMENTATION.md           ← هذا الملف (الشامل)
├── GRADUATION_PROJECT_DOCS.md      ← دليل المناقشة
├── HOW_TO_VIEW_DIAGRAMS.md         ← دليل عرض الرسومات
├── HR_CHATBOT_RAG_GUIDE.md         ← دليل الـ Chatbot
├── INDEX.md                        ← الفهرس
├── LOGIN_FIX.md                    ← إصلاح تسجيل الدخول
├── PAYROLL_QUICK_START.md          ← بداية سريعة للرواتب
├── PAYROLL_SYSTEM_DOCUMENTATION.md ← توثيق نظام الرواتب
├── PROJECT_DOCUMENTATION_AR.md     ← التوثيق العربي الكامل
├── README.md                       ← دليل التوثيق
├── RESTART_REVERB.md               ← إعادة تشغيل Reverb
├── SECURITY.md                     ← الأمان (إنجليزي)
├── SECURITY_AR.md                  ← الأمان (عربي)
├── SEO-GUIDE.md                    ← دليل SEO
├── SEO-IMPROVEMENTS-SUMMARY.md     ← ملخص تحسينات SEO
├── SOFTWARE_DESIGN.md              ← التصميم البرمجي
├── SRS_DOCUMENT.md                 ← مستند المتطلبات
├── START_HERE.md                   ← ابدأ من هنا
├── START_REVERB.md                 ← تشغيل Reverb
├── START_SERVICES.md               ← تشغيل الخدمات
├── TRANSLATIONS-SUMMARY.md         ← ملخص الترجمات
├── UPDATES_2026.md                 ← تحديثات 2026
├── knowledge_base/                 ← قاعدة معرفة الـ Chatbot
└── image/                          ← الصور
```

---

**📅 آخر تحديث**: فبراير 2026
**📌 الإصدار**: 1.0
**✅ الحالة**: مكتمل وجاهز
**📖 الحجم**: ملف شامل يجمع كل التوثيق

---

> **بالتوفيق والنجاح! 🎓🍀**
