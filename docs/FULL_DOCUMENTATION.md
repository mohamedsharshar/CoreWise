# 📖 Corewise - التوثيق الشامل الكامل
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

## ما هو Corewise؟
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

## MVC Pattern في Corewise:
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

# 4. قاعدة البيانات - ERD الشامل

> **إجمالي الجداول: 48+ جدول** مقسمة على 8 وحدات رئيسية

---

## 🔷 ERD Diagram (Mermaid)

```mermaid
erDiagram
    %% ===== Users & Auth =====
    companies ||--o{ users : "has many"
    users ||--o{ attendances : "has many"
    users ||--o{ leave_requests : "has many"
    users ||--o{ leave_balances : "has many"
    users ||--o{ tasks : "assigned_to"
    users ||--o{ tasks : "assigned_by"
    users ||--o{ documents : "owns"
    users ||--o{ employee_documents : "owns"
    users ||--o{ chat_messages : "sends"
    users ||--o{ notifications : "receives"
    users ||--o{ calendar_events : "creates"
    users ||--o{ employee_salaries : "has"
    users ||--o{ applicants : "reviews"
    users ||--o{ ocr_history : "has"
    users ||--o{ work_schedules : "has"
    users }o--o| users : "manager_id"

    %% ===== Documents =====
    document_folders ||--o{ documents : "contains"
    document_folders }o--o| document_folders : "parent_id"
    documents ||--o{ document_access : "has access"
    documents ||--o{ document_logs : "has logs"
    documents }o--o| documents : "parent_version_id"

    %% ===== Employee Documents =====
    employee_documents ||--o{ employee_document_access : "has access"
    employee_documents ||--o{ employee_document_logs : "has logs"

    %% ===== Tasks =====
    tasks ||--o{ subtasks : "has"
    tasks ||--o{ task_comments : "has"
    tasks ||--o{ task_attachments : "has"
    tasks ||--o{ task_time_logs : "has"
    tasks ||--o{ time_extension_requests : "has"

    %% ===== Attendance =====
    attendances }o--o| work_locations : "checked at"

    %% ===== Payroll =====
    salary_templates ||--o{ salary_allowances : "has"
    salary_templates ||--o{ salary_deductions : "has"
    employee_salaries ||--o{ employee_allowances : "has"
    employee_salaries ||--o{ employee_deductions : "has"
    payroll_runs ||--o{ payslips : "contains"
    payroll_runs ||--o{ payroll_calculations : "has"
    payroll_runs ||--o{ payroll_adjustments : "has"
    payroll_runs ||--o{ financial_transactions : "linked"
    payroll_runs ||--o{ overtime_records : "linked"
    payslips ||--o{ payslip_approvals : "has"
    employee_salaries ||--o{ payslips : "generates"

    %% ===== Calendar =====
    calendar_events ||--o{ calendar_event_user : "attendees"

    %% ===== ATS / N8n =====
    companies ||--o{ applicants : "receives"
    n8n_candidates ||--o{ n8n_applications : "applies"
    n8n_jobs ||--o{ n8n_applications : "receives"
    n8n_applications ||--o{ n8n_ats_evaluations : "evaluated"

    %% ===== Permissions (Spatie) =====
    roles ||--o{ role_has_permissions : "has"
    permissions ||--o{ role_has_permissions : "assigned to"
```

---

## 📋 الوحدة 1: المستخدمين والمصادقة (Users & Auth) - 7 جداول

### `users` - المستخدمين
| الحقل | النوع | الوصف |
|-------|-------|-------|
| id | bigint (PK) | المعرف |
| company_id | bigint (FK → companies) | الشركة |
| name | string | الاسم بالعربي |
| name_en | string | الاسم بالإنجليزي |
| username | string (unique) | اسم المستخدم |
| email | string (unique) | البريد الإلكتروني |
| role | string | الدور (employee/hr/admin) |
| password | string | كلمة المرور (hashed) |
| avatar | string | الصورة الشخصية |
| birth_date | date | تاريخ الميلاد |
| nationality | string | الجنسية |
| gender | enum(male/female) | الجنس |
| marital_status | enum(single/married/divorced/widowed) | الحالة الاجتماعية |
| national_id | string | الرقم القومي |
| phone | string | الهاتف الأساسي |
| phone_secondary | string | الهاتف الثانوي |
| linkedin | string | رابط LinkedIn |
| city | string | المدينة |
| district | string | المنطقة |
| street | string | الشارع |
| building_number | string | رقم المبنى |
| zip_code | string | الرمز البريدي |
| country | string | الدولة |
| job_title | string | المسمى الوظيفي |
| job_title_en | string | المسمى بالإنجليزي |
| department | string | القسم |
| employee_id | string | رقم الموظف |
| hire_date | date | تاريخ التعيين |
| employment_type | enum(full_time/part_time/contract/freelance) | نوع التوظيف |
| employment_status | enum(active/on_leave/suspended/terminated) | حالة التوظيف |
| manager_id | bigint (FK → users) | المدير المباشر |
| salary | decimal(12,2) | الراتب |
| salary_currency | string(3) | عملة الراتب (EGP) |
| vacation_balance | integer | رصيد الإجازات (21) |
| skills | json | المهارات |
| bio | text | نبذة شخصية |
| email_verified_at | timestamp | تاريخ تأكيد الإيميل |
| remember_token | string | رمز التذكر |
| timestamps | | created_at, updated_at |

### `companies` - الشركات
| الحقل | النوع | الوصف |
|-------|-------|-------|
| id | bigint (PK) | المعرف |
| name | string | اسم الشركة بالعربي |
| slug | string (unique) | الـ Slug |
| name_en | string | اسم الشركة بالإنجليزي |
| join_code | string (unique) | كود الانضمام (8 أحرف) |
| email | string | البريد الإلكتروني |
| phone | string | رقم الهاتف |
| website | string | الموقع الإلكتروني |
| address | text | العنوان |
| logo | string | الشعار |
| industry | string | المجال |
| employee_count | integer | عدد الموظفين |
| is_active | boolean | نشط/غير نشط |
| timestamps | | created_at, updated_at |

### `otps` - أكواد التحقق
| الحقل | النوع | الوصف |
|-------|-------|-------|
| id | bigint (PK) | المعرف |
| email | string (index) | البريد الإلكتروني |
| otp | string(6) | كود التحقق |
| type | enum(registration/password_reset/login) | نوع الكود |
| verified | boolean | تم التحقق؟ |
| expires_at | timestamp | تاريخ الانتهاء |
| timestamps | | created_at, updated_at |

### `sessions` - الجلسات
| الحقل | النوع | الوصف |
|-------|-------|-------|
| id | string (PK) | معرف الجلسة |
| user_id | bigint (FK → users) | المستخدم |
| ip_address | string(45) | عنوان IP |
| user_agent | text | المتصفح |
| payload | longText | بيانات الجلسة |
| last_activity | integer (index) | آخر نشاط |

### `password_reset_tokens` - رموز إعادة تعيين كلمة المرور
| الحقل | النوع | الوصف |
|-------|-------|-------|
| email | string (PK) | البريد الإلكتروني |
| token | string | رمز إعادة التعيين |
| created_at | timestamp | تاريخ الإنشاء |

### `permissions` - الصلاحيات (Spatie)
| الحقل | النوع | الوصف |
|-------|-------|-------|
| id | bigint (PK) | المعرف |
| name | string | اسم الصلاحية |
| guard_name | string | نوع الحارس |
| timestamps | | created_at, updated_at |

### `roles` - الأدوار (Spatie)
| الحقل | النوع | الوصف |
|-------|-------|-------|
| id | bigint (PK) | المعرف |
| name | string | اسم الدور |
| guard_name | string | نوع الحارس |
| timestamps | | created_at, updated_at |

**+ 3 جداول وسيطة (Pivot):** `model_has_permissions`, `model_has_roles`, `role_has_permissions`

---

## 📋 الوحدة 2: المستندات (Documents) - 8 جداول

### `document_folders` - مجلدات المستندات
| الحقل | النوع | الوصف |
|-------|-------|-------|
| id | bigint (PK) | المعرف |
| user_id | bigint (FK → users) | المالك |
| parent_id | bigint (FK → document_folders) | المجلد الأب (self-ref) |
| created_by | bigint (FK → users) | المنشئ |
| name | string | اسم المجلد |
| slug | string (unique) | Slug |
| description | text | الوصف |
| color | string | اللون (#00838f) |
| icon | string | الأيقونة (folder) |
| order | integer | الترتيب |
| is_system | boolean | مجلد نظام؟ |
| timestamps | | created_at, updated_at |

### `documents` - المستندات
| الحقل | النوع | الوصف |
|-------|-------|-------|
| id | bigint (PK) | المعرف |
| user_id | bigint (FK → users) | المالك |
| uploaded_by | bigint (FK → users) | الرافع |
| folder_id | bigint (FK → document_folders) | المجلد |
| name | string | اسم المستند |
| file_name | string | اسم الملف |
| file_path | string | مسار الملف |
| file_type | string | نوع الملف |
| mime_type | string | MIME type |
| file_size | integer | الحجم (KB) |
| category | enum(cv/certificate/contract/id/passport/training/other) | التصنيف |
| version | integer | رقم النسخة (default: 1) |
| parent_version_id | bigint (FK → documents) | النسخة السابقة |
| description | text | الوصف |
| timestamps | | created_at, updated_at |

### `document_access` - صلاحيات الوصول للمستندات
| الحقل | النوع | الوصف |
|-------|-------|-------|
| id | bigint (PK) | المعرف |
| folder_id | bigint (FK → document_folders) | المجلد |
| document_id | bigint (FK → documents) | المستند |
| user_id | bigint (FK → users) | المستخدم |
| granted_by | bigint (FK → users) | مانح الصلاحية |
| permission | enum(view/edit/full) | نوع الصلاحية |
| timestamps | | created_at, updated_at |

### `document_logs` - سجل تدقيق المستندات
| الحقل | النوع | الوصف |
|-------|-------|-------|
| id | bigint (PK) | المعرف |
| document_id | bigint (FK → documents) | المستند |
| user_id | bigint (FK → users) | المستخدم |
| action | string | الإجراء (created/updated/deleted/downloaded) |
| description | text | الوصف |
| old_values | json | القيم القديمة |
| new_values | json | القيم الجديدة |
| ip_address | string | عنوان IP |
| user_agent | text | المتصفح |
| timestamps | | created_at, updated_at |

### `employee_documents` - مستندات الموظفين (HR)
| الحقل | النوع | الوصف |
|-------|-------|-------|
| id | bigint (PK) | المعرف |
| employee_id | bigint (FK → users) | الموظف |
| title | string | عنوان المستند |
| document_type | string | النوع (contract/id_card/passport/certificate) |
| description | text | الوصف |
| file_path | string | مسار الملف |
| file_name | string | اسم الملف |
| file_type | string | نوع الملف |
| file_size | integer | الحجم |
| status | enum(pending/approved/rejected/expired) | الحالة |
| issue_date | date | تاريخ الإصدار |
| expiry_date | date | تاريخ الانتهاء |
| rejection_reason | text | سبب الرفض |
| uploaded_by | bigint (FK → users) | الرافع |
| reviewed_by | bigint (FK → users) | المراجع |
| reviewed_at | timestamp | تاريخ المراجعة |
| timestamps + softDeletes | | created_at, updated_at, deleted_at |

### `employee_document_access` - صلاحيات مستندات الموظفين
| الحقل | النوع | الوصف |
|-------|-------|-------|
| id | bigint (PK) | المعرف |
| document_id | bigint (FK → employee_documents) | المستند |
| user_id | bigint (FK → users) | المستخدم |
| permission | enum(view/edit/delete) | الصلاحية |
| granted_by | bigint (FK → users) | مانح الصلاحية |
| timestamps | | created_at, updated_at |

### `employee_document_logs` - سجل تدقيق مستندات الموظفين
| الحقل | النوع | الوصف |
|-------|-------|-------|
| id | bigint (PK) | المعرف |
| document_id | bigint (FK → employee_documents) | المستند |
| user_id | bigint (FK → users) | المستخدم |
| action | string | الإجراء |
| description | text | الوصف |
| old_values / new_values | json | التغييرات |
| ip_address | string | عنوان IP |
| user_agent | string | المتصفح |
| timestamps | | created_at, updated_at |

### `ocr_history` - سجل استخراج النصوص
| الحقل | النوع | الوصف |
|-------|-------|-------|
| id | bigint (PK) | المعرف |
| user_id | bigint (FK → users) | المستخدم |
| file_name | string | اسم الملف |
| file_type | string | النوع (pdf/image) |
| extracted_text | text | النص المستخرج |
| file_size | integer | الحجم (KB) |
| timestamps | | created_at, updated_at |

---

## 📋 الوحدة 3: الحضور والانصراف (Attendance) - 6 جداول

### `attendances` - سجلات الحضور
| الحقل | النوع | الوصف |
|-------|-------|-------|
| id | bigint (PK) | المعرف |
| user_id | bigint (FK → users) | الموظف |
| date | date | التاريخ |
| check_in_time | time | وقت الحضور |
| check_out_time | time | وقت الانصراف |
| total_hours | decimal(5,2) | إجمالي الساعات |
| late_minutes | integer | دقائق التأخير |
| early_leave_minutes | integer | دقائق المغادرة المبكرة |
| overtime_hours | decimal(5,2) | ساعات الوقت الإضافي |
| is_absent | boolean | غائب؟ |
| is_late | boolean | متأخر؟ |
| is_early_leave | boolean | مغادرة مبكرة؟ |
| has_overtime | boolean | لديه وقت إضافي؟ |
| status | enum(present/absent/late/half_day/full_day/on_leave) | الحالة |
| check_in_ip / check_out_ip | string | عنوان IP |
| check_in_location / check_out_location | string | الموقع (JSON) |
| check_in_latitude / check_in_longitude | decimal(10,8)/(11,8) | إحداثيات GPS الحضور |
| check_out_latitude / check_out_longitude | decimal(10,8)/(11,8) | إحداثيات GPS الانصراف |
| work_location_id | bigint (FK → work_locations) | موقع العمل |
| notes | text | ملاحظات |
| timestamps | | created_at, updated_at |
| **Unique** | user_id + date | سجل واحد يومياً لكل موظف |

### `leave_requests` - طلبات الإجازة
| الحقل | النوع | الوصف |
|-------|-------|-------|
| id | bigint (PK) | المعرف |
| user_id | bigint (FK → users) | الموظف |
| leave_type | enum(annual/sick/personal/travel/emergency/unpaid/other) | نوع الإجازة |
| start_date / end_date | date | فترة الإجازة |
| days_count | decimal(5,2) | عدد الأيام |
| total_days | decimal(5,2) | إجمالي الأيام |
| reason | text | السبب |
| attachment | string | المرفق |
| status | enum(pending/approved/rejected) | الحالة |
| approved_by | bigint (FK → users) | المعتمد |
| approved_at | timestamp | تاريخ الاعتماد |
| rejection_reason | text | سبب الرفض |
| timestamps | | created_at, updated_at |

### `leave_balances` - أرصدة الإجازات
| الحقل | النوع | الوصف |
|-------|-------|-------|
| id | bigint (PK) | المعرف |
| user_id | bigint (FK → users) | الموظف |
| year | integer | السنة |
| annual_leave / sick_leave / personal_leave / travel_allowance | decimal(5,2) | الرصيد (21/14/5/6) |
| annual_used / sick_used / personal_used / travel_used | decimal(5,2) | المستخدم |
| **Unique** | user_id + year | رصيد واحد في السنة |

### `work_schedules` - جداول العمل
| الحقل | النوع | الوصف |
|-------|-------|-------|
| id | bigint (PK) | المعرف |
| user_id | bigint (FK → users, nullable) | الموظف (null = للجميع) |
| day_of_week | tinyInteger | يوم الأسبوع (0=أحد, 6=سبت) |
| start_time / end_time | time | أوقات العمل |
| is_working_day | boolean | يوم عمل؟ |
| timestamps | | created_at, updated_at |

### `attendance_settings` - إعدادات الحضور
| الحقل | النوع | الوصف |
|-------|-------|-------|
| id | bigint (PK) | المعرف |
| key | string (unique) | المفتاح |
| value | text | القيمة |
| type | string | النوع (string/integer/boolean/time) |
| description | text | الوصف |
| **Default values** | | work_start_time=09:00, work_end_time=17:00, late_threshold=15min, half_day=4h, full_day=8h, inactivity=30min |

### `work_locations` - مواقع العمل (Geo-fencing)
| الحقل | النوع | الوصف |
|-------|-------|-------|
| id | bigint (PK) | المعرف |
| name | string | اسم الموقع |
| address | text | العنوان |
| latitude | decimal(10,8) | خط العرض |
| longitude | decimal(11,8) | خط الطول |
| radius_meters | integer | نصف قطر السياج (100m) |
| is_active | boolean | نشط؟ |
| timestamps | | created_at, updated_at |

---

## 📋 الوحدة 4: إدارة المهام (Tasks) - 6 جداول

### `tasks` - المهام
| الحقل | النوع | الوصف |
|-------|-------|-------|
| id | bigint (PK) | المعرف |
| title | string | عنوان المهمة |
| description | text | الوصف |
| assigned_to | bigint (FK → users) | المكلف |
| assigned_by | bigint (FK → users) | المكلِّف |
| priority | enum(low/medium/high/urgent) | الأولوية |
| status | enum(todo/in_progress/review/done/cancelled) | الحالة |
| due_date | date | تاريخ الاستحقاق |
| estimated_hours | decimal(5,2) | الساعات المقدرة |
| actual_hours | decimal(5,2) | الساعات الفعلية |
| progress | integer (0-100) | نسبة الإنجاز |
| category | string | التصنيف (frontend/backend/bug/feature) |
| tags | json | الوسوم |
| started_at / completed_at | timestamp | بداية/انتهاء |
| timer_running | boolean | المؤقت يعمل؟ |
| timer_started_at | timestamp | بداية المؤقت |
| total_time_seconds | integer | إجمالي الوقت |
| timestamps | | created_at, updated_at |

### `subtasks` - المهام الفرعية
| الحقل | النوع | الوصف |
|-------|-------|-------|
| id | bigint (PK) | المعرف |
| task_id | bigint (FK → tasks) | المهمة الأصلية |
| title | string | العنوان |
| is_completed | boolean | مكتملة؟ |
| order | integer | الترتيب |
| timestamps | | created_at, updated_at |

### `task_comments` - تعليقات المهام
| الحقل | النوع | الوصف |
|-------|-------|-------|
| id | bigint (PK) | المعرف |
| task_id | bigint (FK → tasks) | المهمة |
| user_id | bigint (FK → users) | المعلق |
| comment | text | التعليق |
| timestamps | | created_at, updated_at |

### `task_attachments` - مرفقات المهام
| الحقل | النوع | الوصف |
|-------|-------|-------|
| id | bigint (PK) | المعرف |
| task_id | bigint (FK → tasks) | المهمة |
| uploaded_by | bigint (FK → users) | الرافع |
| file_name / file_path / file_type | string | بيانات الملف |
| file_size | integer | الحجم (bytes) |
| timestamps | | created_at, updated_at |

### `task_time_logs` - سجلات الوقت
| الحقل | النوع | الوصف |
|-------|-------|-------|
| id | bigint (PK) | المعرف |
| task_id | bigint (FK → tasks) | المهمة |
| user_id | bigint (FK → users) | المستخدم |
| started_at / ended_at | timestamp | بداية/نهاية |
| duration_seconds | integer | المدة بالثواني |
| note | text | ملاحظة |
| timestamps | | created_at, updated_at |

### `time_extension_requests` - طلبات تمديد الوقت
| الحقل | النوع | الوصف |
|-------|-------|-------|
| id | bigint (PK) | المعرف |
| task_id | bigint (FK → tasks) | المهمة |
| user_id | bigint (FK → users) | مقدم الطلب |
| requested_hours | decimal(5,2) | الساعات المطلوبة |
| reason | text | السبب |
| status | enum(pending/approved/rejected) | الحالة |
| reviewed_by | bigint (FK → users) | المراجع |
| reviewed_at | timestamp | تاريخ المراجعة |
| review_notes | text | ملاحظات المراجعة |
| timestamps | | created_at, updated_at |

---

## 📋 الوحدة 5: التواصل (Communication) - 4 جداول

### `chat_messages` - الرسائل
| الحقل | النوع | الوصف |
|-------|-------|-------|
| id | bigint (PK) | المعرف |
| user_id | bigint (FK → users) | المرسل |
| receiver_id | bigint (FK → users) | المستقبل |
| message | text | نص الرسالة |
| attachment_path | string | مسار المرفق |
| attachment_type | string | نوع المرفق |
| attachment_name | string | اسم المرفق |
| attachment_size | integer | حجم المرفق |
| is_read | boolean | مقروءة؟ |
| read_at | timestamp | تاريخ القراءة |
| timestamps | | created_at, updated_at |

### `notifications` - الإشعارات
| الحقل | النوع | الوصف |
|-------|-------|-------|
| id | bigint (PK) | المعرف |
| user_id | bigint (FK → users) | المستخدم |
| type | string | النوع (info/success/warning/error) |
| title | string | العنوان |
| message | text | الرسالة |
| icon | string | الأيقونة |
| link | string | الرابط |
| is_read | boolean | مقروء؟ |
| read_at | timestamp | تاريخ القراءة |
| timestamps | | created_at, updated_at |

### `calendar_events` - أحداث التقويم
| الحقل | النوع | الوصف |
|-------|-------|-------|
| id | bigint (PK) | المعرف |
| title | string | العنوان |
| type | string | النوع |
| description | text | الوصف |
| date | date | التاريخ |
| start_time / end_time | time | أوقات البداية/النهاية |
| location | string | المكان |
| is_online | boolean | اجتماع أونلاين؟ |
| meeting_link | string | رابط الاجتماع |
| color | string | اللون |
| created_by | bigint (FK → users) | المنشئ |
| timestamps + softDeletes | | created_at, updated_at, deleted_at |

### `calendar_event_user` - حضور الأحداث (Pivot)
| الحقل | النوع | الوصف |
|-------|-------|-------|
| id | bigint (PK) | المعرف |
| calendar_event_id | bigint (FK → calendar_events) | الحدث |
| user_id | bigint (FK → users) | المستخدم |
| **Unique** | calendar_event_id + user_id | حضور واحد لكل مستخدم |

---

## 📋 الوحدة 6: الرواتب (Payroll) - 16 جدول

### `salary_templates` - قوالب الرواتب
| الحقل | النوع | الوصف |
|-------|-------|-------|
| id | bigint (PK) | المعرف |
| name | string | اسم القالب |
| job_title | string | المسمى الوظيفي |
| department | string | القسم |
| country_code | string(2) | كود الدولة (EG/SA/AE) |
| basic_salary | decimal(10,2) | الراتب الأساسي |
| description | text | الوصف |
| is_active | boolean | نشط؟ |

### `salary_allowances` / `salary_deductions` - بدلات وخصومات القوالب
| الحقل | النوع | الوصف |
|-------|-------|-------|
| template_id | bigint (FK → salary_templates) | القالب |
| name | string | الاسم |
| type | string | النوع (fixed/percentage) |
| amount | decimal(10,2) | المبلغ/النسبة |
| is_taxable | boolean | خاضع للضريبة؟ (allowances فقط) |
| is_social_insurance | boolean | خاضع للتأمينات؟ (allowances فقط) |
| is_mandatory | boolean | إلزامي؟ (deductions فقط) |

### `country_tax_rules` - قواعد الضرائب (7 دول)
| الحقل | النوع | الوصف |
|-------|-------|-------|
| country_code | string(2) | كود الدولة |
| country_name | string | اسم الدولة |
| tax_threshold | decimal(10,2) | الحد المعفى |
| tax_brackets | json | شرائح الضريبة |
| social_insurance_employee / social_insurance_employer | decimal(5,2) | نسب التأمينات |
| has_wps / has_gosi | boolean | دعم WPS/GOSI |

### `employee_salaries` - رواتب الموظفين
| الحقل | النوع | الوصف |
|-------|-------|-------|
| user_id | bigint (FK → users) | الموظف |
| template_id | bigint (FK → salary_templates) | القالب |
| basic_salary / gross_salary / net_salary | decimal(10,2) | الرواتب |
| total_allowances / total_deductions | decimal(10,2) | الإجماليات |
| income_tax / social_insurance | decimal(10,2) | الضرائب/التأمينات |
| currency | string(3) | العملة |
| payment_method | string | طريقة الدفع |
| bank_name / bank_account / iban | string | البيانات البنكية |
| effective_date | date | تاريخ السريان |

### `employee_allowances` / `employee_deductions` - بدلات وخصومات الموظف
| الحقل | النوع | الوصف |
|-------|-------|-------|
| employee_salary_id | bigint (FK → employee_salaries) | راتب الموظف |
| name / type / amount | | نفس هيكل القوالب |

### `payroll_runs` - دورات الرواتب الشهرية
| الحقل | النوع | الوصف |
|-------|-------|-------|
| period | string | الفترة (2026-02) |
| branch / department | string | الفرع/القسم |
| start_date / end_date / payment_date | date | التواريخ |
| status | string | الحالة (draft/processing/approved/paid) |
| total_gross / total_net / total_tax / total_insurance | decimal(12,2) | الإجماليات |
| employee_count | integer | عدد الموظفين |
| include_pending_transactions | boolean | تضمين المعلقة؟ |
| calculation_summary | json | ملخص الحسابات |
| approved_by / calculated_by | bigint (FK → users) | |

### `payslips` - كشوف الرواتب
| الحقل | النوع | الوصف |
|-------|-------|-------|
| payroll_run_id | bigint (FK → payroll_runs) | دورة الرواتب |
| user_id | bigint (FK → users) | الموظف |
| employee_salary_id | bigint (FK → employee_salaries) | الراتب |
| payslip_number | string (unique) | رقم الكشف |
| basic_salary / gross_salary / net_salary | decimal(10,2) | الرواتب |
| allowances_breakdown / deductions_breakdown / financial_transactions | json | التفاصيل |
| working_days / absent_days / late_days | integer | أيام العمل |
| overtime_hours / overtime_amount | decimal | الوقت الإضافي |
| late_deduction / absent_deduction | decimal(10,2) | خصومات التأخير/الغياب |
| total_bonuses / total_penalties | decimal(10,2) | المكافآت/الجزاءات |
| status | string | الحالة (pending/sent/viewed) |
| is_approved / is_locked | boolean | معتمد؟/مقفل؟ |

### `financial_transactions` - المعاملات المالية
| الحقل | النوع | الوصف |
|-------|-------|-------|
| user_id | bigint (FK → users) | الموظف |
| payroll_run_id | bigint (FK → payroll_runs) | دورة الرواتب |
| type | string | النوع (allowance/deduction/bonus/penalty) |
| category | string | الفئة (housing/transport/food/overtime) |
| name | string | الاسم |
| amount | decimal(10,2) | المبلغ |
| calculation_type | string | inside_payroll/outside_payroll |
| is_taxable / is_social_insurance / is_recurring | boolean | خصائص |
| status | string | الحالة (pending/approved/processed/cancelled) |
| effective_date / end_date | date | التواريخ |
| source | string | المصدر (manual/imported/system) |
| created_by / approved_by | bigint (FK → users) | |

### `overtime_records` - سجلات الوقت الإضافي
| الحقل | النوع | الوصف |
|-------|-------|-------|
| user_id | bigint (FK → users) | الموظف |
| payroll_run_id | bigint (FK → payroll_runs) | دورة الرواتب |
| overtime_date | date | التاريخ |
| start_time / end_time | time | الأوقات |
| hours | decimal(5,2) | عدد الساعات |
| overtime_type | string | النوع (regular/holiday/weekend) |
| rate_multiplier | decimal(3,2) | المضاعف (1.5x/2x) |
| hourly_rate / total_amount | decimal(10,2) | الأسعار |
| status | string | الحالة |
| created_by / approved_by | bigint (FK → users) | |

### `payroll_calculations` - حسابات الرواتب المفصلة
| الحقل | النوع | الوصف |
|-------|-------|-------|
| payroll_run_id | bigint (FK → payroll_runs) | دورة الرواتب |
| user_id | bigint (FK → users) | الموظف |
| calculation_step | string | الخطوة (basic/allowances/deductions/tax/insurance/net) |
| calculation_data | json | تفاصيل الحساب |
| amount | decimal(10,2) | المبلغ |

### `payslip_approvals` - اعتمادات كشوف الرواتب
| الحقل | النوع | الوصف |
|-------|-------|-------|
| payslip_id | bigint (FK → payslips) | الكشف |
| approved_by | bigint (FK → users) | المعتمد |
| action | string | الإجراء (approved/rejected/sent) |
| notes | text | ملاحظات |

### `payroll_adjustments` - تعديلات الرواتب
| الحقل | النوع | الوصف |
|-------|-------|-------|
| user_id | bigint (FK → users) | الموظف |
| payroll_run_id | bigint (FK → payroll_runs) | دورة الرواتب |
| type | string | النوع (bonus/deduction/adjustment) |
| reason | string | السبب |
| amount | decimal(10,2) | المبلغ |
| is_recurring | boolean | متكررة؟ |
| effective_date | date | تاريخ السريان |
| created_by | bigint (FK → users) | المنشئ |

### `payroll_imports` - سجل الاستيراد من Excel
| الحقل | النوع | الوصف |
|-------|-------|-------|
| file_name / file_path | string | بيانات الملف |
| import_type | string | النوع (financial_transactions/overtime/adjustments) |
| total_rows / successful_rows / failed_rows | integer | الإحصائيات |
| errors | json | الأخطاء |
| status | string | الحالة (processing/completed/failed) |
| imported_by | bigint (FK → users) | المستورد |

### `payroll_settings` - إعدادات الرواتب
| الحقل | النوع | الوصف |
|-------|-------|-------|
| key | string (unique) | المفتاح |
| value | text | القيمة |
| type | string | النوع (string/number/boolean/json) |
| description | text | الوصف |

---

## 📋 الوحدة 7: التوظيف ATS و N8n - 5 جداول

### `applicants` - المتقدمين للوظائف
| الحقل | النوع | الوصف |
|-------|-------|-------|
| id | bigint (PK) | المعرف |
| company_id | bigint (FK → companies) | الشركة |
| name | string | الاسم |
| email | string | البريد |
| phone | string | الهاتف |
| position | string | الوظيفة |
| resume_path | string | مسار السيرة الذاتية |
| cover_letter | text | خطاب التقديم |
| status | enum(new/reviewing/shortlisted/interview/rejected/hired) | الحالة |
| source | string | المصدر (automation) |
| notes | text | ملاحظات |
| applied_at / reviewed_at | timestamp | التواريخ |
| reviewed_by | bigint (FK → users) | المراجع |
| ai_score | decimal(5,2) | تقييم AI |
| match_percentage | decimal(5,2) | نسبة التطابق |
| ai_analysis | json | تحليل AI |
| skills | json | المهارات |
| experience_years | integer | سنوات الخبرة |
| education | string | مستوى التعليم |
| ranking_score | decimal(8,2) | درجة الترتيب |

### `n8n_candidates` - المرشحين (N8n)
| الحقل | النوع | الوصف |
|-------|-------|-------|
| id | bigint (PK) | المعرف |
| full_name | string(255) | الاسم الكامل |
| phone | string(30) (unique) | رقم الهاتف |
| created_at | timestamp | تاريخ الإنشاء |

### `n8n_jobs` - الوظائف (N8n)
| الحقل | النوع | الوصف |
|-------|-------|-------|
| id | bigint (PK) | المعرف |
| title | string(255) | المسمى الوظيفي |
| description | text | الوصف |
| requirements | text | المتطلبات |
| created_at | timestamp | تاريخ الإنشاء |

### `n8n_applications` - التقديمات (N8n)
| الحقل | النوع | الوصف |
|-------|-------|-------|
| id | bigint (PK) | المعرف |
| candidate_id | bigint (FK → n8n_candidates) | المرشح |
| job_id | bigint (FK → n8n_jobs) | الوظيفة |
| resume_text | longText | نص السيرة الذاتية |
| ats_status | string(50) | حالة ATS |
| overall_score | integer | الدرجة الكلية |
| recommendation | string(20) | التوصية |
| ats_score | integer | درجة ATS |
| status | string(50) | الحالة |

### `n8n_ats_evaluations` - تقييمات ATS (N8n)
| الحقل | النوع | الوصف |
|-------|-------|-------|
| id | bigint (PK) | المعرف |
| application_id | bigint (FK → n8n_applications) | التقديم |
| candidate_id | bigint (FK → n8n_candidates) | المرشح |
| job_id | bigint (FK → n8n_jobs) | الوظيفة |
| model | string(120) | نموذج AI المستخدم |
| overall_score | integer | الدرجة الكلية |
| skills_score / experience_score / education_score / language_score | integer | الدرجات الفرعية |
| recommendation | string(20) | التوصية |
| strengths / gaps | text | نقاط القوة/الضعف |
| suggested_questions | text | أسئلة مقترحة للمقابلة |
| summary | text | الملخص |
| raw_json | json | نتيجة AI الخام |

---

## 📋 الوحدة 8: جداول Laravel النظامية - 5 جداول

### `cache` / `cache_locks` - التخزين المؤقت
### `jobs` - طوابير العمل
### `job_batches` - دُفعات العمل
### `failed_jobs` - الوظائف الفاشلة

---

## 📊 ملخص العلاقات الرئيسية (Foreign Keys)

| من (Table) | الحقل | إلى (Table) | نوع العلاقة | On Delete |
|------------|-------|-------------|-------------|-----------|
| users | company_id | companies | ManyToOne | CASCADE |
| users | manager_id | users | Self-ref | SET NULL |
| documents | user_id | users | ManyToOne | CASCADE |
| documents | folder_id | document_folders | ManyToOne | SET NULL |
| documents | parent_version_id | documents | Self-ref | SET NULL |
| document_folders | parent_id | document_folders | Self-ref | CASCADE |
| document_access | user_id, folder_id, document_id | users, folders, docs | ManyToOne | CASCADE |
| attendances | user_id | users | ManyToOne | CASCADE |
| leave_requests | user_id, approved_by | users | ManyToOne | CASCADE/SET NULL |
| tasks | assigned_to, assigned_by | users | ManyToOne | CASCADE |
| subtasks/comments/attachments/time_logs | task_id | tasks | ManyToOne | CASCADE |
| chat_messages | user_id, receiver_id | users | ManyToOne | CASCADE |
| calendar_events | created_by | users | ManyToOne | CASCADE |
| calendar_event_user | calendar_event_id, user_id | events, users | Pivot | CASCADE |
| employee_salaries | user_id, template_id | users, templates | ManyToOne | CASCADE/SET NULL |
| employee_allowances/deductions | employee_salary_id | employee_salaries | ManyToOne | CASCADE |
| salary_allowances/deductions | template_id | salary_templates | ManyToOne | CASCADE |
| payroll_runs | approved_by, calculated_by | users | ManyToOne | SET NULL |
| payslips | payroll_run_id, user_id, employee_salary_id | runs, users, salaries | ManyToOne | CASCADE |
| financial_transactions | user_id, payroll_run_id | users, runs | ManyToOne | CASCADE/SET NULL |
| overtime_records | user_id, payroll_run_id | users, runs | ManyToOne | CASCADE/SET NULL |
| applicants | company_id, reviewed_by | companies, users | ManyToOne | CASCADE/SET NULL |
| n8n_applications | candidate_id, job_id | candidates, jobs | ManyToOne | CASCADE |
| n8n_ats_evaluations | application_id, candidate_id, job_id | apps, candidates, jobs | ManyToOne | CASCADE |

## أداء قاعدة البيانات:
- **نوع**: MySQL 8.0+
- **الحد الأقصى للسجلات**: 10 مليون سجل
- **معدل الاستجابة**: أقل من 200ms للاستعلامات البسيطة
- **النسخ الاحتياطي**: يومي تلقائي
- **Indexes**: مُحسّنة على جميع الحقول المستخدمة في البحث والفلترة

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
نظام إدارة الشركات، Corewise، إدارة الموظفين، نظام الرواتب، الحضور والانصراف، نظام مصري لإدارة الشركات، برنامج إدارة شركات، ATS، Company Management Egypt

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
MAIL_FROM_NAME="Corewise"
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
- ما هو Corewise؟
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
