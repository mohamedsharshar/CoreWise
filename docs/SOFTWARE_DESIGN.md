# 🏗️ HR Genie - Software Design Document

# مستند التصميم البرمجي الشامل

> جميع الرسومات مكتوبة بلغة **Mermaid** — يمكن عرضها على [mermaid.live](https://mermaid.live/) أو [mermaidchart.com](https://www.mermaidchart.com/)

---

## 📑 جدول المحتويات

1. [System Architecture - البنية المعمارية](#1-system-architecture)
2. [Component Diagram - مخطط المكونات](#2-component-diagram)
3. [Deployment Diagram - مخطط النشر](#3-deployment-diagram)
4. [Use Case Diagrams - مخططات حالات الاستخدام](#4-use-case-diagrams)
5. [Class Diagram - مخطط الفئات](#5-class-diagram)
6. [ERD - مخطط العلاقات](#6-erd)
7. [Sequence Diagrams - مخططات التسلسل](#7-sequence-diagrams)
8. [State Diagrams - مخططات الحالة](#8-state-diagrams)
9. [Activity Diagrams - مخططات النشاط](#9-activity-diagrams)
10. [Data Flow Diagram - مخطط تدفق البيانات](#10-data-flow-diagram)

---

# 1. System Architecture

# البنية المعمارية العامة

```mermaid
graph TB
    subgraph Client["🖥️ Client Layer - طبقة العميل"]
        Browser["🌐 Web Browser"]
        PWA["📱 PWA"]
    end

    subgraph Frontend["🎨 Frontend Layer - طبقة الواجهة"]
        Blade["📄 Blade Templates"]
        Livewire["⚡ Livewire 4.1 Components"]
        Tailwind["🎨 Tailwind CSS 3.1"]
        AlpineJS["🏔️ Alpine.js"]
        Vite["⚙️ Vite 7.0 Build Tool"]
    end

    subgraph Backend["⚙️ Backend Layer - طبقة الخادم"]
        Laravel["🔴 Laravel 12.x / PHP 8.3+"]
        Controllers["📋 Controllers"]
        Middleware["🛡️ Middleware Stack"]
        Services["🔧 Service Layer"]
        Models["📦 Eloquent Models"]
        Events["📡 Events & Broadcasting"]
        Queue["📬 Queue Jobs"]
    end

    subgraph Data["💾 Data Layer - طبقة البيانات"]
        MySQL["🗄️ MySQL 8.0+"]
        FileStorage["📁 Laravel Storage"]
        Cache["⚡ Cache (Database)"]
    end

    subgraph External["🌍 External Services - خدمات خارجية"]
        N8n["🤖 N8n AI Automation"]
        Reverb["📡 Laravel Reverb WebSocket"]
        HuggingFace["🧠 HuggingFace RAG Chatbot"]
        SMTP["📧 SMTP Mail Server"]
    end

    Browser --> Blade
    PWA --> Blade
    Blade --> Livewire
    Livewire --> Controllers
    Blade --> Tailwind
    Blade --> AlpineJS
    Vite --> Blade
    Controllers --> Middleware
    Middleware --> Services
    Services --> Models
    Models --> MySQL
    Services --> FileStorage
    Services --> Cache
    Events --> Reverb
    Queue --> N8n
    Queue --> SMTP
    Services --> HuggingFace
    Reverb --> Browser
```

---

# 2. Component Diagram

# مخطط المكونات

```mermaid
graph LR
    subgraph AUTH["🔐 Authentication Module"]
        Login["Login Controller"]
        Register["Registration (OTP)"]
        RBAC["Spatie Permissions"]
    end

    subgraph ATS["🎯 ATS Module - نظام التوظيف"]
        JobListings["Job Listings"]
        Applications["Applications"]
        AIEval["AI Evaluation (N8n)"]
        CareerPortal["Career Portal"]
    end

    subgraph ATT["⏰ Attendance Module - الحضور"]
        CheckInOut["Check In/Out (GPS)"]
        LeaveManagement["Leave Management"]
        WorkSchedules["Work Schedules"]
        GeoFencing["Geo-Fencing"]
    end

    subgraph PAY["💰 Payroll Module - الرواتب"]
        Templates["Salary Templates"]
        TaxEngine["Tax Engine (7 Countries)"]
        PayrollRun["Payroll Processing"]
        Payslips["Payslip Generation"]
        Overtime["Overtime Management"]
        FinTransactions["Financial Transactions"]
    end

    subgraph DOC["📄 Document Module - المستندات"]
        FolderMgmt["Folder Management"]
        DocUpload["Document Upload"]
        DocACL["Access Control (ACL)"]
        OCR["OCR Text Extraction"]
        AuditLog["Audit Logging"]
    end

    subgraph TASK["✅ Task Module - المهام"]
        TaskMgmt["Task Management"]
        TimeTracker["Time Tracker"]
        Subtasks["Subtasks"]
        TaskReports["Productivity Reports"]
    end

    subgraph COMM["💬 Communication Module - التواصل"]
        RealTimeChat["Real-time Chat (Reverb)"]
        Notifications["Notifications"]
        Calendar["Calendar & Events"]
    end

    subgraph COMPANY["🏢 Company Module - الشركات"]
        CompanyMgmt["Company Management"]
        JoinCode["Join Code System"]
        EmployeeMgmt["Employee Management"]
    end

    subgraph CHATBOT["🤖 AI Chatbot Module"]
        RAG["RAG Pipeline"]
        KnowledgeBase["Knowledge Base (JSON)"]
        FAISS["FAISS Vector Store"]
    end

    AUTH --> ATS
    AUTH --> ATT
    AUTH --> PAY
    AUTH --> DOC
    AUTH --> TASK
    AUTH --> COMM
    COMPANY --> AUTH
    ATT --> PAY
    ATS --> AIEval
    CHATBOT --> KnowledgeBase
```

---

# 3. Deployment Diagram

# مخطط النشر

```mermaid
graph TB
    subgraph Production["☁️ Production Server"]
        subgraph WebServer["🌐 Apache / Nginx"]
            PHP["PHP 8.3+ FPM"]
            Laravel_App["Laravel 12 Application"]
        end

        subgraph Services["🔧 Background Services"]
            ReverbServer["Laravel Reverb (Port 8080)"]
            QueueWorker["Queue Worker (Supervisor)"]
            Scheduler["Task Scheduler (Cron)"]
        end

        subgraph Database_Server["🗄️ Database"]
            MySQL_DB["MySQL 8.0+"]
        end

        subgraph Storage_Server["📁 Storage"]
            Documents_Store["Documents Storage"]
            Avatars_Store["User Avatars"]
            Resumes_Store["Resumes (ATS)"]
        end
    end

    subgraph External_Services["🌍 External"]
        N8n_Server["N8n Automation Server"]
        HF_Spaces["HuggingFace Spaces (Chatbot)"]
        Mail_Server["SMTP Mail Server"]
    end

    subgraph Client_Devices["📱 Client Devices"]
        Desktop["🖥️ Desktop Browser"]
        Mobile["📱 Mobile Browser (PWA)"]
    end

    Desktop -->|"HTTPS"| WebServer
    Mobile -->|"HTTPS"| WebServer
    Desktop -->|"WSS (8080)"| ReverbServer
    Mobile -->|"WSS (8080)"| ReverbServer
    Laravel_App --> MySQL_DB
    Laravel_App --> Storage_Server
    Laravel_App --> N8n_Server
    Laravel_App --> HF_Spaces
    QueueWorker --> Mail_Server
    QueueWorker --> MySQL_DB
```

---

# 4. Use Case Diagrams

# مخططات حالات الاستخدام

```mermaid
graph LR
    Employee((👤 Employee<br/>موظف))
    HR((👔 HR<br/>موارد بشرية))
    Admin((🔑 Admin<br/>مسؤول))
    AI((🤖 AI/N8n))
    System((⚙️ System))

    Employee --> UC1["تسجيل حضور/انصراف GPS"]
    Employee --> UC2["طلب إجازة"]
    Employee --> UC3["عرض المهام والعمل عليها"]
    Employee --> UC4["إدارة المستندات الشخصية"]
    Employee --> UC5["الدردشة الفورية"]
    Employee --> UC6["عرض كشف الراتب"]
    Employee --> UC7["عرض التقويم والأحداث"]
    Employee --> UC8["التحدث مع Chatbot"]
    Employee --> UC9["تعديل الملف الشخصي"]

    HR --> UC10["إدارة الموظفين"]
    HR --> UC11["مراجعة طلبات الإجازة"]
    HR --> UC12["تشغيل دورة الرواتب"]
    HR --> UC13["إدارة المتقدمين ATS"]
    HR --> UC14["جدولة المقابلات"]
    HR --> UC15["عرض التقارير والإحصائيات"]
    HR --> UC16["إدارة المعاملات المالية"]
    HR --> UC17["إدارة الوقت الإضافي"]
    HR --> UC18["إعداد جداول العمل"]
    HR --> UC19["إدارة مستندات الموظفين"]

    Admin --> UC20["إدارة الشركات"]
    Admin --> UC21["إدارة الأدوار والصلاحيات"]
    Admin --> UC22["إعدادات النظام"]
    Admin --> UC23["النسخ الاحتياطي"]

    AI --> UC25["تحليل السير الذاتية"]
    AI --> UC26["ترتيب المتقدمين"]
    AI --> UC27["الإجابة على استفسارات HR"]

    System --> UC28["حساب الضرائب والتأمينات"]
    System --> UC29["إرسال الإشعارات"]
    System --> UC30["Auto Check-out"]
```

---

# 5. Class Diagram

# مخطط الفئات (Models)

```mermaid
classDiagram
    class User {
        +bigint id
        +string name
        +string email
        +string role
        +bigint company_id
        +bigint manager_id
        +string employment_status
        +json skills
        +attendances()
        +tasks()
        +documents()
        +leaveRequests()
        +salary()
        +company()
        +manager()
        +subordinates()
        +chatMessages()
        +notifications()
    }

    class Company {
        +bigint id
        +string name
        +string join_code
        +boolean is_active
        +int employee_count
        +employees()
        +applicants()
        +generateJoinCode()
    }

    class Attendance {
        +bigint id
        +bigint user_id
        +date date
        +time check_in_time
        +time check_out_time
        +decimal total_hours
        +enum status
        +decimal check_in_latitude
        +decimal check_in_longitude
        +calculateHours()
        +isLate()
        +hasOvertime()
    }

    class LeaveRequest {
        +bigint id
        +bigint user_id
        +enum leave_type
        +date start_date
        +date end_date
        +enum status
        +bigint approved_by
        +approve()
        +reject()
        +calculateDays()
    }

    class LeaveBalance {
        +bigint id
        +bigint user_id
        +int year
        +decimal annual_leave
        +decimal sick_leave
        +deductLeave()
        +getRemainingBalance()
    }

    class Task {
        +bigint id
        +string title
        +bigint assigned_to
        +bigint assigned_by
        +enum priority
        +enum status
        +int progress
        +boolean timer_running
        +int total_time_seconds
        +startTimer()
        +stopTimer()
        +updateProgress()
        +subtasks()
        +comments()
        +attachments()
        +timeLogs()
    }

    class Document {
        +bigint id
        +bigint user_id
        +bigint folder_id
        +string file_path
        +enum category
        +int version
        +upload()
        +download()
        +grantAccess()
        +revokeAccess()
    }

    class DocumentFolder {
        +bigint id
        +bigint user_id
        +bigint parent_id
        +string name
        +string slug
        +children()
        +documents()
        +accessList()
    }

    class SalaryTemplate {
        +bigint id
        +string name
        +string country_code
        +decimal basic_salary
        +allowances()
        +deductions()
        +applyToEmployee()
    }

    class EmployeeSalary {
        +bigint id
        +bigint user_id
        +decimal basic_salary
        +decimal gross_salary
        +decimal net_salary
        +decimal income_tax
        +decimal social_insurance
        +calculateGross()
        +calculateTax()
        +calculateNet()
    }

    class PayrollRun {
        +bigint id
        +string period
        +enum status
        +decimal total_gross
        +decimal total_net
        +int employee_count
        +process()
        +approve()
        +generatePayslips()
    }

    class Payslip {
        +bigint id
        +string payslip_number
        +bigint payroll_run_id
        +bigint user_id
        +decimal net_salary
        +json allowances_breakdown
        +json deductions_breakdown
        +generate()
        +send()
        +approve()
    }

    class ChatMessage {
        +bigint id
        +bigint user_id
        +bigint receiver_id
        +text message
        +boolean is_read
        +send()
        +markAsRead()
    }

    class CalendarEvent {
        +bigint id
        +string title
        +date date
        +bigint created_by
        +attendees()
        +addAttendee()
    }

    class Applicant {
        +bigint id
        +bigint company_id
        +string name
        +enum status
        +decimal ai_score
        +json ai_analysis
        +evaluate()
        +shortlist()
        +scheduleInterview()
    }

    class Notification {
        +bigint id
        +bigint user_id
        +string type
        +string title
        +boolean is_read
        +markAsRead()
    }

    class CountryTaxRule {
        +string country_code
        +decimal tax_threshold
        +json tax_brackets
        +calculateTax()
        +calculateInsurance()
    }

    Company "1" --> "*" User : employees
    User "1" --> "*" Attendance
    User "1" --> "*" LeaveRequest
    User "1" --> "1" LeaveBalance
    User "1" --> "*" Task : assigned
    User "1" --> "*" Document
    User "1" --> "0..1" EmployeeSalary
    User "1" --> "*" ChatMessage : sent
    User "1" --> "*" Notification
    User "0..1" --> "*" User : manager
    DocumentFolder "1" --> "*" Document
    DocumentFolder "0..1" --> "*" DocumentFolder : parent
    SalaryTemplate "1" --> "*" EmployeeSalary
    PayrollRun "1" --> "*" Payslip
    EmployeeSalary "1" --> "*" Payslip
    CalendarEvent "1" --> "*" User : attendees
    Company "1" --> "*" Applicant
    CountryTaxRule "1" --> "*" SalaryTemplate
    Task "1" --> "*" Task : subtasks
```

---

# 6. ERD

# مخطط العلاقات بين الكيانات

> **الرسم الكامل المفصل بكل الأعمدة موجود في ملف [ERD.md](./ERD.md)**

```mermaid
erDiagram
    companies ||--o{ users : "has employees"
    users }o--o| users : "manager_id"
    users ||--o{ documents : "owns"
    users ||--o{ document_folders : "owns"
    document_folders ||--o{ documents : "contains"
    document_folders }o--o| document_folders : "parent"
    documents ||--o{ document_access : "has"
    documents ||--o{ document_logs : "logged"
    documents }o--o| documents : "versioning"
    users ||--o{ employee_documents : "has"
    employee_documents ||--o{ employee_document_access : "has"
    employee_documents ||--o{ employee_document_logs : "logged"
    users ||--o{ ocr_history : "uses"
    users ||--o{ attendances : "records"
    attendances }o--o| work_locations : "at location"
    users ||--o{ leave_requests : "requests"
    users ||--o{ leave_balances : "has balance"
    users ||--o{ work_schedules : "has schedule"
    users ||--o{ tasks : "assigned"
    tasks ||--o{ subtasks : "has"
    tasks ||--o{ task_comments : "discussed"
    tasks ||--o{ task_attachments : "attached"
    tasks ||--o{ task_time_logs : "tracked"
    tasks ||--o{ time_extension_requests : "extended"
    users ||--o{ chat_messages : "sends"
    users ||--o{ notifications : "receives"
    users ||--o{ calendar_events : "creates"
    calendar_events ||--o{ calendar_event_user : "attendees"
    salary_templates ||--o{ salary_allowances : "has"
    salary_templates ||--o{ salary_deductions : "has"
    users ||--o{ employee_salaries : "has salary"
    salary_templates ||--o{ employee_salaries : "based on"
    employee_salaries ||--o{ employee_allowances : "has"
    employee_salaries ||--o{ employee_deductions : "has"
    payroll_runs ||--o{ payslips : "generates"
    payroll_runs ||--o{ payroll_adjustments : "adjusts"
    payroll_runs ||--o{ financial_transactions : "includes"
    payroll_runs ||--o{ overtime_records : "includes"
    payroll_runs ||--o{ payroll_calculations : "calculates"
    payslips ||--o{ payslip_approvals : "approved"
    employee_salaries ||--o{ payslips : "generates"
    companies ||--o{ applicants : "receives"
    n8n_candidates ||--o{ n8n_applications : "applies"
    n8n_jobs ||--o{ n8n_applications : "receives"
    n8n_applications ||--o{ n8n_ats_evaluations : "evaluated"
    roles ||--o{ role_has_permissions : "has"
    permissions ||--o{ role_has_permissions : "assigned"
    roles ||--o{ model_has_roles : "assigned to"
    permissions ||--o{ model_has_permissions : "assigned to"
```

---

# 7. Sequence Diagrams

# مخططات التسلسل

## 7.1 تسجيل مستخدم جديد (Registration with OTP)

```mermaid
sequenceDiagram
    actor User as 👤 المستخدم
    participant UI as 🖥️ Registration Page
    participant Controller as ⚙️ RegisterController
    participant Company as 🏢 Company Model
    participant OTP as 🔐 OTP Service
    participant Mail as 📧 Mail Server
    participant DB as 🗄️ Database

    User->>UI: إدخال الإيميل + كود الانضمام
    UI->>Controller: POST /register/send-otp
    Controller->>Company: البحث عن الشركة بالكود
    Company->>DB: SELECT WHERE join_code = ?
    DB-->>Company: ✅ الشركة موجودة
    Controller->>OTP: إنشاء OTP (6 أرقام، 10 دقائق)
    OTP->>DB: INSERT INTO otps
    OTP->>Mail: إرسال OTP بالإيميل
    Mail-->>User: 📧 OTP Code
    Controller-->>UI: redirect /register/verify

    User->>UI: إدخال OTP
    UI->>Controller: POST /register/verify
    Controller->>OTP: التحقق من OTP
    OTP->>DB: SELECT WHERE email AND otp AND NOT expired
    DB-->>OTP: ✅ Valid OTP
    Controller-->>UI: redirect /register/complete

    User->>UI: إدخال الاسم + كلمة المرور
    UI->>Controller: POST /register/complete
    Controller->>DB: INSERT INTO users (company_id = ?)
    Controller->>Company: INCREMENT employee_count
    Controller-->>UI: redirect /dashboard ✅
```

## 7.2 تسجيل الحضور (Check-in with GPS)

```mermaid
sequenceDiagram
    actor Emp as 👤 الموظف
    participant UI as 🖥️ Attendance Page
    participant Livewire as ⚡ Livewire Component
    participant Service as 🔧 Attendance Service
    participant Schedule as 📅 Work Schedule
    participant Location as 📍 Work Location
    participant DB as 🗄️ Database

    Emp->>UI: الضغط على تسجيل حضور
    UI->>Livewire: requestCheckIn()
    Livewire->>UI: طلب إذن الموقع GPS
    UI-->>Livewire: latitude, longitude
    Livewire->>Service: checkIn(user, lat, lng)

    Service->>Location: التحقق من Geo-fence
    Location->>DB: SELECT work_locations WHERE is_active
    DB-->>Location: قائمة المواقع + radius
    Location-->>Service: ✅ داخل النطاق

    Service->>Schedule: الحصول على جدول العمل
    Schedule->>DB: SELECT work_schedules WHERE user_id AND day
    DB-->>Schedule: start_time = 09:00

    Service->>Service: حساب التأخير
    Note over Service: check_in > 09:15 = متأخر

    Service->>DB: INSERT INTO attendances
    Service-->>Livewire: ✅ تم تسجيل الحضور
    Livewire-->>UI: تحديث الواجهة
    UI-->>Emp: ✅ تم التسجيل 09:05 AM
```

## 7.3 معالجة الرواتب (Payroll Processing)

```mermaid
sequenceDiagram
    actor HR as 👔 HR Manager
    participant UI as 🖥️ Payroll Page
    participant Controller as ⚙️ PayrollController
    participant Engine as 💰 Payroll Engine
    participant TaxService as 🏛️ Tax Service
    participant AttService as ⏰ Attendance Service
    participant DB as 🗄️ Database

    HR->>UI: إنشاء دورة رواتب جديدة
    UI->>Controller: POST /payroll/runs
    Controller->>DB: INSERT payroll_runs (status=draft)

    HR->>UI: حساب الرواتب
    UI->>Controller: POST /payroll/runs/calculate

    loop لكل موظف في الشركة
        Controller->>Engine: calculateForEmployee(user)
        Engine->>DB: SELECT employee_salaries
        Engine->>Engine: Gross = Basic + Allowances

        Engine->>AttService: getAttendanceReport(user, period)
        AttService-->>Engine: working_days, absent_days, late_days

        Engine->>Engine: حساب خصومات الحضور

        Engine->>TaxService: calculateTax(gross, country_code)
        TaxService->>DB: SELECT country_tax_rules
        TaxService-->>Engine: income_tax

        Engine->>TaxService: calculateInsurance(basic)
        TaxService-->>Engine: social_insurance

        Engine->>Engine: Net = Gross - Tax - Insurance - Deductions
        Engine->>DB: INSERT payslips
    end

    Controller->>DB: UPDATE payroll_runs SET status=processing
    Controller-->>UI: ✅ تم الحساب

    HR->>UI: اعتماد الرواتب
    Controller->>DB: UPDATE payroll_runs SET status=approved
```

## 7.4 التقدم لوظيفة مع تقييم AI

```mermaid
sequenceDiagram
    actor Candidate as 👤 المتقدم
    participant Portal as 🌐 Career Portal
    participant Controller as ⚙️ ATS Controller
    participant N8n as 🤖 N8n Automation
    participant AI as 🧠 AI Model
    participant DB as 🗄️ Database
    actor HR as 👔 HR

    Candidate->>Portal: تعبئة نموذج التقديم + رفع CV
    Portal->>Controller: POST /careers/apply
    Controller->>DB: INSERT INTO applicants (status=new)
    Controller-->>Portal: ✅ تم التقديم بنجاح

    Controller->>N8n: Webhook: New Application
    N8n->>N8n: استخراج نص CV
    N8n->>DB: INSERT INTO n8n_candidates
    N8n->>DB: INSERT INTO n8n_applications

    N8n->>AI: تحليل CV مقابل متطلبات الوظيفة
    AI-->>N8n: scores + recommendation

    N8n->>DB: INSERT INTO n8n_ats_evaluations
    N8n->>DB: UPDATE applicants SET ai_score, status=reviewing

    HR->>DB: عرض المتقدمين مرتبين حسب AI Score
    HR->>DB: UPDATE applicants SET status=shortlisted
    HR->>Candidate: 📧 دعوة للمقابلة
```

## 7.5 الدردشة الفورية (Real-time Chat)

```mermaid
sequenceDiagram
    actor Sender as 👤 المرسل
    participant UI_S as 🖥️ Sender Chat
    participant Livewire as ⚡ Livewire
    participant Event as 📡 MessageSent Event
    participant Reverb as 📡 Laravel Reverb
    participant UI_R as 🖥️ Receiver Chat
    actor Receiver as 👤 المستقبل
    participant DB as 🗄️ Database

    Sender->>UI_S: إرسال رسالة
    UI_S->>Livewire: sendMessage(receiver_id, text)
    Livewire->>DB: INSERT INTO chat_messages
    Livewire->>Event: dispatch MessageSent
    Event->>Reverb: broadcast on private channel
    Livewire-->>UI_S: ✅ تم الإرسال ✓

    Reverb->>UI_R: WebSocket Push
    UI_R->>UI_R: عرض الرسالة + صوت 🔔
    UI_R-->>Receiver: 💬 رسالة جديدة

    Receiver->>UI_R: فتح المحادثة
    UI_R->>DB: UPDATE chat_messages SET is_read=true
    UI_R->>Event: dispatch MessageRead
    Event->>Reverb: broadcast read receipt
    Reverb->>UI_S: ✓✓ مقروءة
```

## 7.6 طلب إجازة والموافقة

```mermaid
sequenceDiagram
    actor Emp as 👤 الموظف
    participant UI as 🖥️ Leave Page
    participant Controller as ⚙️ Leave Controller
    participant Balance as 📊 Leave Balance
    participant DB as 🗄️ Database
    participant Notif as 🔔 Notification
    actor HR as 👔 HR

    Emp->>UI: تعبئة طلب إجازة
    UI->>Controller: POST /leaves
    Controller->>Balance: checkBalance(user, type, days)
    Balance->>DB: SELECT leave_balances
    Balance-->>Controller: ✅ رصيد كافي

    Controller->>DB: INSERT leave_requests (status=pending)
    Controller->>Notif: إشعار HR
    Notif-->>HR: 🔔 طلب إجازة جديد

    HR->>Controller: POST /leaves/approve
    Controller->>DB: UPDATE leave_requests SET status=approved
    Controller->>Balance: deductLeave(user, type, days)
    Balance->>DB: UPDATE leave_balances
    Controller->>Notif: إشعار الموظف
    Notif-->>Emp: ✅ تمت الموافقة
```

---

# 8. State Diagrams

# مخططات الحالة

## 8.1 حالات طلب الإجازة

```mermaid
stateDiagram-v2
    [*] --> Pending : الموظف يقدم الطلب
    Pending --> Approved : HR يوافق
    Pending --> Rejected : HR يرفض
    Approved --> [*] : خصم من الرصيد
    Rejected --> [*] : إشعار الموظف

    note right of Pending
        إشعار HR
        في انتظار المراجعة
    end note

    note right of Approved
        خصم أيام من الرصيد
        تسجيل on_leave في الحضور
    end note
```

## 8.2 حالات المهمة

```mermaid
stateDiagram-v2
    [*] --> Todo : إنشاء مهمة جديدة
    Todo --> InProgress : بدء العمل
    InProgress --> Review : إرسال للمراجعة
    InProgress --> Todo : إعادة فتح
    Review --> Done : الموافقة
    Review --> InProgress : طلب تعديلات
    Done --> [*]
    InProgress --> Cancelled : إلغاء
    Todo --> Cancelled : إلغاء
    Cancelled --> [*]
```

## 8.3 حالات المتقدم للوظيفة (ATS)

```mermaid
stateDiagram-v2
    [*] --> New : تقديم طلب
    New --> Reviewing : بدء المراجعة + AI
    Reviewing --> Shortlisted : اختيار أولي
    Reviewing --> Rejected : رفض
    Shortlisted --> Interview : جدولة مقابلة
    Interview --> Hired : قبول
    Interview --> Rejected : رفض بعد المقابلة
    Hired --> [*]
    Rejected --> [*]
```

## 8.4 حالات دورة الرواتب

```mermaid
stateDiagram-v2
    [*] --> Draft : إنشاء دورة جديدة
    Draft --> Processing : بدء الحساب
    Processing --> Draft : خطأ في الحساب
    Processing --> Approved : HR يعتمد
    Approved --> Paid : تم الدفع
    Paid --> [*]

    note right of Processing
        حساب الإجمالي
        حساب الضرائب 7 دول
        حساب التأمينات
        خصم التأخير والغياب
        إنشاء كشوف الرواتب
    end note
```

## 8.5 حالات المستند

```mermaid
stateDiagram-v2
    [*] --> Pending : رفع مستند جديد
    Pending --> Approved : HR يوافق
    Pending --> Rejected : HR يرفض
    Approved --> Expired : تاريخ الانتهاء مر
    Expired --> Pending : تجديد المستند
    Rejected --> Pending : إعادة الرفع
```

## 8.6 حالات الحضور اليومي

```mermaid
stateDiagram-v2
    [*] --> NoRecord : بداية اليوم
    NoRecord --> Present : تسجيل حضور في الوقت
    NoRecord --> Late : تسجيل حضور متأخر
    NoRecord --> Absent : لم يسجل حضور
    NoRecord --> OnLeave : إجازة معتمدة

    Present --> HalfDay : انصراف بعد 4h وقبل 8h
    Present --> FullDay : انصراف بعد 8h+
    Late --> HalfDay : انصراف بعد 4h وقبل 8h
    Late --> FullDay : انصراف بعد 8h+

    HalfDay --> [*]
    FullDay --> [*]
    Absent --> [*]
    OnLeave --> [*]
```

---

# 9. Activity Diagrams

# مخططات النشاط

## 9.1 عملية التسجيل الكاملة

```mermaid
flowchart TD
    Start([بداية التسجيل]) --> Step1["إدخال الإيميل + كود الانضمام"]
    Step1 --> Check1{كود صحيح؟}
    Check1 -->|لا| Error1["كود غير صحيح"]
    Error1 --> Step1
    Check1 -->|نعم| Check2{الإيميل مسجل؟}
    Check2 -->|نعم| Error2["الإيميل موجود"]
    Error2 --> Step1
    Check2 -->|لا| SendOTP["إرسال OTP"]
    SendOTP --> Step2["إدخال OTP"]
    Step2 --> Check3{OTP صحيح؟}
    Check3 -->|لا| Check4{محاولات < 3؟}
    Check4 -->|نعم| Step2
    Check4 -->|لا| Error3["كثرة المحاولات"]
    Error3 --> Step1
    Check3 -->|نعم| Step3["إكمال البيانات"]
    Step3 --> CreateUser["إنشاء الحساب"]
    CreateUser --> LinkCompany["ربط بالشركة"]
    LinkCompany --> AssignRole["تعيين دور employee"]
    AssignRole --> CreateBalance["إنشاء رصيد إجازات"]
    CreateBalance --> Dashboard([لوحة التحكم ✅])
```

## 9.2 عملية حساب الراتب الشهري

```mermaid
flowchart TD
    Start([بداية حساب الراتب]) --> GetSalary["جلب بيانات الراتب"]
    GetSalary --> GetAllowances["جمع البدلات"]
    GetAllowances --> CalcGross["Gross = الأساسي + البدلات"]

    CalcGross --> GetAttendance["جلب تقرير الحضور"]
    GetAttendance --> CheckAbsent{أيام غياب؟}
    CheckAbsent -->|نعم| DeductAbsent["خصم الغياب"]
    CheckAbsent -->|لا| CheckLate{أيام تأخير؟}
    DeductAbsent --> CheckLate
    CheckLate -->|نعم| DeductLate["خصم التأخير"]
    CheckLate -->|لا| CheckOT{وقت إضافي؟}
    DeductLate --> CheckOT
    CheckOT -->|نعم| AddOT["إضافة بدل الوقت الإضافي"]
    CheckOT -->|لا| GetTransactions
    AddOT --> GetTransactions

    GetTransactions["جلب المعاملات المالية"]
    GetTransactions --> AddBonuses["إضافة المكافآت"]
    AddBonuses --> SubPenalties["خصم الجزاءات"]

    SubPenalties --> GetCountry["تحديد الدولة"]
    GetCountry --> CalcTax["حساب ضريبة الدخل"]
    CalcTax --> CalcInsurance["حساب التأمينات"]
    CalcInsurance --> CalcDeductions["حساب الخصومات"]
    CalcDeductions --> CalcNet["Net = Gross - Tax - Insurance - Deductions"]
    CalcNet --> GeneratePayslip["إنشاء كشف الراتب"]
    GeneratePayslip --> Done([تم ✅])
```

---

# 10. Data Flow Diagram

# مخطط تدفق البيانات

```mermaid
flowchart LR
    subgraph Users["👥 المستخدمون"]
        Employee["👤 موظف"]
        HR_User["👔 HR"]
        Admin_User["🔑 Admin"]
        Applicant_User["📝 متقدم"]
    end

    subgraph System["⚙️ HR Genie System"]
        Auth_Process["🔐 المصادقة"]
        Attendance_Process["⏰ الحضور"]
        Payroll_Process["💰 الرواتب"]
        ATS_Process["🎯 التوظيف"]
        Doc_Process["📄 المستندات"]
        Task_Process["✅ المهام"]
        Comm_Process["💬 التواصل"]
    end

    subgraph DataStores["🗄️ مخازن البيانات"]
        DB[(MySQL Database)]
        Files[(File Storage)]
        VectorDB[(FAISS Vector Store)]
    end

    subgraph ExternalSystems["🌍 أنظمة خارجية"]
        N8n_Ext["🤖 N8n AI"]
        Reverb_Ext["📡 Reverb WebSocket"]
        Mail_Ext["📧 Mail Server"]
        HF_Ext["🧠 HuggingFace Chatbot"]
    end

    Employee --> Auth_Process
    Employee --> Attendance_Process
    Employee --> Doc_Process
    Employee --> Task_Process
    Employee --> Comm_Process

    HR_User --> Payroll_Process
    HR_User --> ATS_Process
    HR_User --> Attendance_Process

    Admin_User --> Auth_Process
    Applicant_User --> ATS_Process

    Auth_Process --> DB
    Attendance_Process --> DB
    Payroll_Process --> DB
    ATS_Process --> DB
    Doc_Process --> DB
    Doc_Process --> Files
    Task_Process --> DB
    Comm_Process --> DB

    ATS_Process --> N8n_Ext
    Comm_Process --> Reverb_Ext
    Auth_Process --> Mail_Ext
    Comm_Process --> HF_Ext
    HF_Ext --> VectorDB
```

---

> **📌 ملاحظة**: لعرض أي رسم من الرسومات:
>
> 1. انسخ كود Mermaid (بين ` ```mermaid ` و ` ``` `)
> 2. الصقه في [mermaid.live](https://mermaid.live/) أو [mermaidchart.com](https://www.mermaidchart.com/)
> 3. يمكنك تصدير الصورة بصيغة PNG أو SVG
