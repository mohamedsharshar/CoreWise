# Corewise — Complete System Documentation

> **Version:** 2.0 | **Built with:** Laravel 12 + Livewire 4.1 | **Database:** MySQL  
> **License:** MIT | **Default Locale:** Arabic | **Time Zone:** Africa/Cairo

---

## Table of Contents

1. [Project Overview](#1-project-overview)
2. [Tech Stack](#2-tech-stack)
3. [System Architecture](#3-system-architecture)
4. [Features Documentation](#4-features-documentation)
5. [Detailed File & Folder Explanation](#5-detailed-file--folder-explanation)
6. [Database Documentation](#6-database-documentation)
7. [API Documentation](#7-api-documentation)
8. [Authentication & Authorization](#8-authentication--authorization)
9. [Frontend Documentation](#9-frontend-documentation)
10. [Backend Documentation](#10-backend-documentation)
11. [Environment & Configuration](#11-environment--configuration)
12. [Installation Guide](#12-installation-guide)
13. [Deployment Documentation](#13-deployment-documentation)
14. [Security Analysis](#14-security-analysis)
15. [Performance Analysis](#15-performance-analysis)
16. [Known Issues & Improvements](#16-known-issues--improvements)
17. [Developer Notes](#17-developer-notes)
18. [Architecture Diagrams](#18-architecture-diagrams)
19. [README.md](#19-readme)
20. [Final Summary](#20-final-summary)

---

## 1. Project Overview

### 1.1 Identity

| Field | Value |
|-------|-------|
| **Project Name** | Corewise (نظام إدارة الشركات) |
| **Type** | Comprehensive Company Management System |
| **Domain** | Company Management, Payroll, ATS, Workforce Management |
| **Target Market** | Middle East & North Africa (MENA) — primary focus Egypt, Saudi Arabia, UAE, Kuwait, Qatar, Bahrain, Oman |
| **Languages** | Arabic (primary), English, French |
| **Multi-tenant** | Yes — company-based data isolation |

### 1.2 Purpose & Business Goal

Corewise is an end-to-end company management platform designed to digitize and automate every aspect of business operations for organizations in the MENA region. It replaces fragmented spreadsheets, manual processes, and multiple disconnected tools with a unified, multi-company system.

**Core Business Goals:**
- Eliminate manual HR paperwork and spreadsheets
- Automate attendance tracking with GPS geo-fencing
- Provide multi-country payroll with compliant tax calculations (Egypt, Saudi Arabia, UAE, Kuwait, Qatar, Bahrain, Oman)
- Enable AI-powered candidate screening and resume analysis
- Streamline employee onboarding, document management, and disciplinary workflows
- Deliver real-time communication via chat and notifications

### 1.3 Target Users

| User Type | Role | Access Level |
|-----------|------|-------------|
| **Super Admin** | System owner | Full access across all modules |
| **Admin** | HR Director / CEO | All administrative modules |
| **HR Manager** | HR team | HR operations, employee documents, ATS, reports |
| **File Manager** | Document controller | Employee document management |
| **Employee** | Staff member | Self-service: attendance, tasks, payslips, documents, chat |
| **Applicant** | External job seeker | Public careers page, job applications |

### 1.4 Core Problems Solved

| Problem | Corewise Solution |
|---------|------------------|
| Manual attendance tracking | GPS check-in/out with automated late/absent/overtime calculations |
| Spreadsheet payroll | Multi-country payroll with progressive tax brackets, social insurance, automated payslips |
| Paper document trails | Digital document management with versioning, audit logs, expiry tracking |
| Slow recruitment | AI-powered ATS with automated resume scoring via n8n |
| Disconnected HR tools | Unified platform: attendance, tasks, chat, calendar, payroll, documents |
| Multi-company management | Tenant-isolated company system with unique join codes |
| Regional compliance | Country-specific tax rules for 7 MENA countries |

---

## 2. Tech Stack

### 2.1 Backend

| Technology | Version | Purpose |
|-----------|---------|---------|
| **PHP** | ^8.3 | Core language |
| **Laravel** | ^12.0 | Full-stack MVC framework |
| **Laravel Reverb** | ^1.0 | WebSocket server (real-time) |
| **Laravel Sanctum** | ^4.3 | API token authentication |
| **Laravel Socialite** | ^5.25 | Social OAuth login |
| **Laravel Breeze** | ^2.3 (dev) | Authentication scaffolding |
| **Spatie Permission** | ^6.24 | Role-based access control (RBAC) |
| **Spatie Translatable** | ^6.12 | Multi-language model support |
| **barryvdh/laravel-dompdf** | ^3.1 | PDF generation (payslips, HR letters) |
| **smalot/pdfparser** | ^2.12 | PDF text extraction (OCR) |

### 2.2 Frontend

| Technology | Version | Purpose |
|-----------|---------|---------|
| **Livewire** | ^4.1 | Reactive UI components (server-rendered) |
| **Tailwind CSS** | ^3.1 | Utility-first CSS framework |
| **Alpine.js** | (via Livewire) | Client-side interactivity |
| **Laravel Echo** | ^2.3 | WebSocket client |
| **Pusher JS** | ^8.4 | WebSocket protocol adapter |
| **Axios** | ^1.11 | HTTP client |
| **Vite** | ^7.0 | Build tool & asset bundler |
| **Blade** | (Laravel) | Server-side templating engine |

### 2.3 Infrastructure & DevOps

| Technology | Purpose |
|-----------|---------|
| **MySQL** | Primary database |
| **Redis** | Optional caching & queues (prepared but database-default) |
| **n8n** | AI workflow automation (resume analysis, attendance reports) |
| **Railway** | Deployment platform (nixpacks + Procfile) |
| **Laravel Cloud** | Alternative deployment |
| **Git** | Version control |
| **Vite** | Asset bundling |
| **PHPUnit + Pest** | Testing framework |

### 2.4 Third-Party Services

| Service | Purpose |
|---------|---------|
| **Hugging Face Spaces** | RAG chatbot API hosting |
| **n8n (self-hosted)** | AI workflow automation |
| **Google Fonts** | Almarai (Arabic), Inter, Figtree |
| **FontAwesome 6** | Icon library |
| **ui-avatars.com** | Default avatar generation |

### 2.5 AI / ML Stack

| Asset | Purpose |
|-------|---------|
| **Llama 3.1 Fine-tune** | HR-specific LLM (`ai/HR_Fine_tuning_Llama31.ipynb`) |
| **DeepSeek Model** | Smart assistant (`ai/HR_Genie_Smart_Assistant_DeepSeek.ipynb`) |
| **Qwen Model** | Smart assistant v3 (`ai/HR_Genie_Smart_Assistant_v3_Qwen_Fixed.ipynb`) |
| **OCR Pipeline** | Document text extraction (`ai/OCR.ipynb`) |
| **RAG System** | Knowledge retrieval for chatbot (`ai/DOC_RAG.json`) |
| **Hugging Face Space** | Live RAG API endpoint (`ai/hf_space_rag_api/`) |

---

## 3. System Architecture

### 3.1 Overall Architecture

Corewise follows a **Monolithic MVC architecture** with **Livewire-powered reactive frontend**, organized into three distinct session scopes:

```
┌─────────────────────────────────────────────────────────────────┐
│                        PUBLIC / GUEST                            │
│  / (welcome) │ /careers/* │ /pricing │ /solutions/* │ /demo     │
└───────────────────────────┬─────────────────────────────────────┘
                            │
┌───────────────────────────▼─────────────────────────────────────┐
│                     LARAVEL ROUTER (web.php)                      │
│                   Middleware: web → SetLocale                     │
│                   Global: SecurityHeaders + SanitizeInput         │
└───────────────────────────┬─────────────────────────────────────┘
                            │
              ┌─────────────┴─────────────┐
              │                           │
    ┌─────────▼─────────┐       ┌─────────▼─────────┐
    │  AUTH (session)   │       │  AUTH (sanctum)   │
    │  auth + verified  │       │  auth:sanctum     │
    └─────────┬─────────┘       └─────────┬─────────┘
              │                           │
    ┌─────────▼─────────┐       ┌─────────▼─────────┐
    │  Session Router   │       │   API Routes      │
    │  (role-based)     │       │  /api/*           │
    └─────────┬─────────┘       └───────────────────┘
              │
    ┌─────────┴─────────────────────────────┐
    │        SESSION MIDDLEWARE              │
    │  employee.session                     │
    │  hr.session                           │
    │  admin.session                        │
    └─────────┬─────────────────────────────┘
              │
    ┌─────────▼─────────────────────────────┐
    │       DASHBOARD CONTROLLERS            │
    │  DashboardController                   │
    │  AdminDashboardController              │
    │  HrDashboardController                 │
    └─────────┬─────────────────────────────┘
              │
    ┌─────────▼─────────────────────────────┐
    │       MODULE CONTROLLERS               │
    │  Attendance │ Task │ Payroll │ Chat    │
    │  Document │ ATS │ Calendar │ OCR      │
    │  Asset │ Onboarding │ Disciplinary    │
    └─────────┬─────────────────────────────┘
              │
    ┌─────────▼─────────────────────────────┐
    │       MODELS / ELOQUENT ORM           │
    │  51 Models, 60+ Tables, 87+ Relations │
    └─────────┬─────────────────────────────┘
              │
    ┌─────────▼─────────────────────────────┐
    │       DATABASE (MySQL)                │
    │       hr_genie                        │
    └───────────────────────────────────────┘
```

### 3.2 Request Lifecycle

```
Browser → Nginx/Apache → public/index.php → Laravel Bootstrap
    → Global Middleware (SecurityHeaders, SanitizeInput)
    → Route Matching (web/api/auth/console)
    → Web Middleware (SetLocale, StartSession, VerifyCsrfToken)
    → Route-specific Middleware (role, admin.session, hr.session, etc.)
    → Controller Method
    → Business Logic (Models/Services/Helpers)
    → Database Query (Eloquent)
    → Response (Blade View / JSON / File / PDF)
    → Livewire JavaScript Interactivity (if Livewire component)
```

### 3.3 Design Patterns

| Pattern | Usage |
|---------|-------|
| **MVC** | Core architecture: Models, Views (Blade), Controllers |
| **Service Layer** | `AiResumeAnalyzer`, `FileSecurityService`, `CodeExecutionService` |
| **Repository (implicit)** | Eloquent ORM as data access layer |
| **Observer / Hook** | Model `boot()` methods for auto-calculations (Attendance) |
| **Broadcasting / Pub-Sub** | Laravel Reverb for real-time chat, tasks, attendance |
| **Middleware Pipeline** | Role-based access, session isolation, input sanitization |
| **Fire-and-Forget** | n8n async webhook calls (AI analysis) |
| **Strategy (implicit)** | Multiple tax calculation strategies per country |
| **Template Method** | HR letter generation with placeholder replacement |

### 3.4 Folder Structure

```
web/
├── app/
│   ├── Http/
│   │   ├── Controllers/      # 32 controllers (Web + API + Auth)
│   │   ├── Middleware/        # 14 custom middleware
│   │   └── Requests/          # Form request validation classes
│   ├── Livewire/              # 13 Livewire components
│   ├── Models/                # 51 Eloquent models
│   ├── Providers/             # AppServiceProvider
│   ├── Policies/              # AssetPolicy (authorization)
│   ├── Services/              # AiResumeAnalyzer, FileSecurityService, CodeExecutionService
│   ├── Helpers/               # ImageOptimizer, NotificationHelper
│   └── Console/Commands/      # 16 Artisan commands
├── bootstrap/                 # app.php (Laravel 11 bootstrap)
├── config/                    # 18 configuration files
├── database/
│   ├── migrations/            # 67 migration files
│   └── seeders/               # 13 seeder classes
├── resources/
│   ├── views/                 # 29 Blade view directories
│   ├── css/                   # app.css, home.css
│   └── js/                    # app.js, bootstrap.js, echo.js
├── routes/
│   ├── web.php                # 100+ web routes
│   ├── api.php                # 16 API endpoints
│   ├── auth.php               # 25 auth routes
│   ├── channels.php           # 5 broadcasting channels
│   └── console.php            # 7 scheduled tasks
├── lang/                      # Translations (ar, en, fr)
├── n8n/                       # 8 n8n workflow JSON files
├── ai/                        # Jupyter notebooks + OCR + RAG
├── public/                    # Web server root
├── tests/                     # 23 test files
└── docs/                      # 39 documentation files
```

---

## 4. Features Documentation

### 4.1 Attendance Management

**Purpose:** Track employee check-in/check-out with GPS verification, automatic late/absent/overtime calculations, and leave management.

**User Flow:**
1. Employee opens attendance page → sees today's status, monthly stats, history
2. Clicks "Check In" → GPS captured (optional) → record created
3. Clicks "Check Out" → total hours calculated → record updated
4. Can view history, monthly stats, and logged time from tasks
5. Can submit leave requests (annual/sick/personal/travel)

**Backend Logic:**
- `AttendanceController@checkIn` — Validates no duplicate check-in, optionally resolves nearest work location from GPS, uses `updateOrCreate` with composite key `[user_id, date]`
- `AttendanceController@checkOut` — Validates active check-in, calculates duration
- Model `boot()` method auto-calculates metrics on save:
  - `calculateAttendanceMetrics()` — absence, lateness, early leave, overtime, status
  - `calculateTotalHours()` — from check-in/check-out diff
  - `calculateTaskHours()` — sums TaskTimeLog duration_seconds for the day
- `auto-checkout` Artisan commands handle forgotten check-outs at end of day

**API Endpoints (Mobile):**
- `POST /api/attendance/check-in` — with GPS
- `POST /api/attendance/check-out`
- `GET /api/attendance/today`
- `GET /api/attendance/history` — filtered by date range, status, month
- `GET /api/attendance/monthly-stats`

**Validation:**
- GPS: numeric, latitude -90..90, longitude -180..180
- Leave: type in annual/sick/personal/travel, dates >= today, reason 10-500 chars
- Attachment: pdf/jpg/jpeg/png, 5MB max

**Database Tables:** `attendances`, `leave_requests`, `leave_balances`, `work_schedules`, `attendance_settings`, `work_locations`

**Key Files:**
- `app/Http/Controllers/AttendanceController.php`
- `app/Http/Controllers/Api/AttendanceController.php`
- `app/Models/Attendance.php`
- `app/Models/LeaveRequest.php`
- `app/Livewire/AttendanceManager.php`
- `resources/views/attendance/`

---

### 4.2 Payroll Management

**Purpose:** Full payroll cycle from salary definition through multi-country tax calculation, payslip generation, and approval workflow.

**User Flow (Admin):**
1. Define salary templates (allowances + deductions structures)
2. Assign salaries to employees manually or via templates
3. Manage overtime records (single or batch)
4. Manage financial transactions (bonuses, penalties, deductions)
5. Run payroll calculation for a period → system computes payslips
6. Review draft payslips → approve → send to employees
7. Export accounting summary as CSV

**Backend Logic:**
- `PayrollController@processCalculation` — Core engine:
  1. Creates `PayrollRun` with status `draft`
  2. For each employee: collects attendance (present/absent/late days), overtime, transactions
  3. Computes gross salary: basic + allowances + overtime + additional income
  4. Computes tax via `calculateIncomeTax()` — progressive bracket system from `CountryTaxRule`
  5. Computes social insurance via `calculateSocialInsurance()` — country-specific (Egypt cap at 10,900 EGP)
  6. Net = gross - tax - insurance - deductions
  7. Creates `Payslip` with full breakdown (JSON columns for itemized allowances/deductions)
  8. Marks processed overtime/transactions as processed
- `approveRun` / `sendPayslips` — Approval workflow
- `exportAccountingSheet` — Generates CSV with debit/credit accounting entries

**Multi-Country Tax Rules:**
- Egypt (EG), Saudi Arabia (SA), UAE (AE), Kuwait (KW), Qatar (QA), Bahrain (BH), Oman (OM)
- Each country has: `tax_brackets` (JSON array of `{from, to, rate}`), `social_insurance_employee` rate, optional cap

**Key Files:**
- `app/Http/Controllers/PayrollController.php`
- `app/Models/PayrollRun.php`
- `app/Models/Payslip.php`
- `app/Models/EmployeeSalary.php`
- `app/Models/CountryTaxRule.php`
- `database/migrations/*payroll*`
- `resources/views/payroll/`

---

### 4.3 Applicant Tracking System (ATS)

**Purpose:** Full recruitment pipeline with AI-powered resume scoring via n8n integration.

**User Flow:**
1. Public careers page → candidates browse jobs and apply (web form + file upload)
2. Applications appear in ATS dashboard with `new` status
3. HR/Admin triggers AI analysis → resume sent to n8n → async processing
4. n8n calls back with `updateScores` webhook → AI score + match percentage + recommendation
5. Composite ranking score = (AI score × 0.6) + (match percentage × 0.4)
6. HR can review, shortlist, schedule interviews, hire/reject

**Internal Employee Flow:**
- Employees can apply to internal jobs via `/dashboard/employee/ats/apply`
- Applications tracked separately with status checking

**n8n Integration:**
- `POST /webhook/ats/apply` — External webhook for automated applications
- `POST /webhook/ats/update-scores` — n8n callbacks with AI analysis results
- Workflows in `n8n/`: CV analysis, simple import, AI scoring

**Key Files:**
- `app/Http/Controllers/AtsController.php`
- `app/Http/Controllers/PublicJobApplicationController.php`
- `app/Http/Controllers/EmployeeAtsController.php`
- `app/Models/Applicant.php`
- `app/Models/N8nJob.php`, `N8nCandidate.php`, `N8nApplication.php`
- `n8n/ATS - HR-Genie CV.json`

---

### 4.4 Document Management

**Purpose:** Two-tier document system — personal employee documents and HR-managed employee documents with access control, versioning, and audit trails.

**Personal Documents (`/documents`):**
- Upload, categorize, replace, download
- File type restriction and size limits (10MB)
- No approval workflow

**HR-Managed Documents (`/dashboard/employee-documents`):**
- HR/File Manager/Admin upload documents to employee profiles
- Approval workflow: pending → approved/rejected (with reason)
- Expiry tracking: documents with expiry dates trigger "expiring soon" flags
- Per-document access control: grant/revoke view/edit/delete permissions
- Full audit log: every action captured with before/after snapshots
- AI resume analysis integration (sends employee CV to n8n)

**File Manager (`/dashboard/file-manager`):**
- Hierarchical folder structure (self-referencing `parent_id`)
- In-browser code editor: create/edit/save code files (txt, html, css, js, php, py, etc.)
- Code execution: sandboxed to local environment via `CodeExecutionService`
- File/folder sharing: grant access to other users with view/edit/full permissions
- Folder operations: move (circular reference detection), ZIP download, recursive delete
- Access management per folder (recursively applied to children)

**Key Files:**
- `app/Http/Controllers/DocumentController.php`
- `app/Http/Controllers/DocumentFolderController.php`
- `app/Http/Controllers/EmployeeDocumentController.php`
- `app/Models/Document.php`, `DocumentFolder.php`, `EmployeeDocument.php`
- `app/Services/FileSecurityService.php`
- `app/Services/CodeExecutionService.php`

---

### 4.5 Task Management

**Purpose:** Full task lifecycle with assignment, priority, timer tracking, subtasks, and time extension requests.

**User Flow:**
1. Admin creates task → assigns to employee with priority, due date, estimated hours
2. Employee sees tasks on dashboard, can start/stop timer
3. Timer tracks precise duration via `TaskTimeLog` records
4. Employee can add subtasks (auto-computed progress %)
5. If more time needed → requests time extension → admin approves/rejects
6. Task statuses: todo → in_progress → review → done
7. Kanban board view or list view with grouping

**Timer System:**
- Start → creates `TaskTimeLog` with `started_at`, sets `timer_running = true`
- Pause → sets `ended_at`, calculates `duration_seconds`, updates `total_time_seconds`
- Auto-pause stale timers (running > estimated hours or > 12h, every 15 min via cron)
- Auto-pause all timers at end of day (23:59 via cron)
- Remaining seconds computed as `estimated_hours × 3600 - total_time_seconds`

**Livewire Component:** `TaskManager.php` — 30+ properties, full CRUD, timer, subtasks, extensions, multiple views

**Key Files:**
- `app/Http/Controllers/TaskController.php`
- `app/Livewire/TaskManager.php`
- `app/Models/Task.php`, `Subtask.php`, `TaskComment.php`, `TaskTimeLog.php`
- `app/Console/Commands/AutoPauseStaleTaskTimers.php`
- `app/Console/Commands/AutoPauseEndOfDayTaskTimers.php`
- `config/tasks.php` — Timer configuration

---

### 4.6 Real-Time Chat

**Purpose:** 1-on-1 instant messaging with file attachments, voice notes, message forwarding, and multi-level soft deletion.

**User Flow:**
1. Open chat page → list of colleagues in same company
2. Select a user → conversation loads (paginated)
3. Send text message, file attachment (extensive MIME whitelist), or voice note
4. Reply to specific messages
5. Forward messages with attachments
6. Delete for me (soft delete) or delete for everyone (sender only, within time limit)
7. Real-time updates via Laravel Reverb

**Key Features:**
- File attachments: 10MB max, validated via `FileSecurityService`
- Voice notes: detected via filename convention `voice-note-*.webm`
- Message visibility: three-layer soft delete (`deleted_by_sender_at`, `deleted_by_receiver_at`, `deleted_for_everyone_at`)
- Unread count with real-time badge updates
- Notification sounds (`public/sounds/notification.mp3`)

**Key Files:**
- `app/Http/Controllers/ChatController.php`
- `app/Models/ChatMessage.php`
- `app/Events/MessageSent.php`
- `resources/views/chat/`

---

### 4.7 Calendar & Events

**Purpose:** Company-wide calendar with meeting scheduling, attendee management, and event archiving.

**Features:**
- Create events with title, description, date/time, optional meeting link
- Add attendees (other company users)
- Edit, delete, archive old events
- Scheduled archive at 3 AM daily via cron
- Soft deletes with restore/force-delete

**Key Files:**
- `app/Http/Controllers/CalendarController.php`
- `app/Models/CalendarEvent.php`
- `app/Mail/MeetingScheduledMail.php`

---

### 4.8 Employee Onboarding/Offboarding

**Purpose:** Standardized onboarding/offboarding templates with trackable tasks.

**Flow:**
1. Admin creates onboarding templates with checklist items
2. Assigns template to an employee upon hire
3. Employee (or HR) marks tasks as complete
4. Progress tracked until all tasks done → onboarding marked complete
5. Cancel/abort option available

**Key Files:**
- `app/Http/Controllers/OnboardingController.php`
- `app/Models/OnboardingTemplate.php`, `OnboardingTemplateItem.php`
- `app/Models/EmployeeOnboarding.php`, `EmployeeOnboardingTask.php`

---

### 4.9 Disciplinary Actions

**Purpose:** Progressive discipline workflow from verbal warning through termination.

**Action Types (escalating):**
1. Verbal Warning (`verbal_warning`)
2. Written Warning (`written_warning`)
3. Final Warning (`final_warning`)
4. Suspension (`suspension`) — with configurable days and dates
5. Termination (`termination`)

**Violation Types:** late_attendance, unauthorized_absence, misconduct, insubordination, performance_issue, policy_violation, harassment, discrimination, confidentiality_breach, attendance_violation, productivity_issue, other

**Flow:**
1. Admin records action → employee is notified
2. Employee acknowledges receipt (optional, tracked via `acknowledged_at`)
3. Immediate actions flagged for urgent response
4. Soft-deleted for record retention

**Key Files:**
- `app/Http/Controllers/DisciplinaryActionController.php`
- `app/Models/DisciplinaryAction.php`

---

### 4.10 HR Letters

**Purpose:** Generate official HR letters (employment certificates, salary letters, experience letters) as PDF.

**Letter Types:**
- Introduction letter (`introduction`)
- Salary letter (`salary`)
- Experience letter (`experience`)

**Flow:**
1. Admin selects employee and letter type
2. Content auto-generated via template with placeholders:
   - `{employee_name}`, `{job_title}`, `{salary}`, `{currency}`, `{hire_date}`, `{today}`
3. Admin can edit content before issuing
4. Status: draft → issued (irreversible)
5. PDF generation via `barryvdh/laravel-dompdf`
6. Preview + download

**Key Files:**
- `app/Http/Controllers/HrLetterController.php`
- `app/Models/HrLetter.php`
- `resources/views/hr/letters/`

---

### 4.11 Asset Management

**Purpose:** Track company assets (laptops, phones, equipment) with assignment history.

**Features:**
- CRUD with asset type categorization
- Assign/Unassign to employees
- Warranty tracking
- Assignment history via `AssetAssignment` model
- Policy-based authorization (`AssetPolicy`)
- Soft deletes

**Key Files:**
- `app/Http/Controllers/AssetController.php`
- `app/Models/Asset.php`, `AssetAssignment.php`
- `app/Policies/AssetPolicy.php`

---

### 4.12 OCR Processing

**Purpose:** Extract text from uploaded images and PDFs.

**Flow:**
1. Upload image or PDF → OCR processing extracts text
2. History stored in `ocr_history` table
3. Paginated history view with delete
4. Cleanup old records daily at 2 AM via cron

**Key Files:**
- `app/Http/Controllers/OcrController.php`
- `app/Models/OcrHistory.php`
- `app/Console/Commands/CleanupOldOcrHistory.php`

---

### 4.13 AI Chatbot

**Purpose:** HR support assistant powered by RAG (Retrieval-Augmented Generation).

**Features:**
- Standalone chatbot page (`/chatbot`)
- Proxy to Hugging Face Spaces RAG API (`HR_GENIE_RAG_API_URL`)
- Rate limited (60 requests per minute)
- Knowledge base for HR-related queries

**Key Files:**
- `app/Http/Controllers/ChatbotProxyController.php`
- `resources/views/chatbot/`
- `ai/hf_space_rag_api/`

---

### 4.14 Notifications

**Purpose:** In-app notification system for system events.

**Types:**
- Chat messages
- Task assignments
- Leave request approvals/rejections
- Document approvals
- Calendar event invites
- General system notifications

**Key Files:**
- `app/Http/Controllers/NotificationController.php`
- `app/Models/Notification.php`
- `app/Helpers/NotificationHelper.php`
- `app/Livewire/NotificationDropdown.php`

---

### 4.15 Marketing Pages

**Purpose:** Public-facing marketing website with SEO optimization.

**Pages:**
- **Solutions:** hr-system, payroll, attendance, ats, mobile, performance
- **Resources:** blog, guides, videos, regulations
- **Company:** about, team, contact, partners
- **Markets:** mena, saudi, egypt, uae, kuwait, iraq, jordan
- **Other:** pricing, demo, help, terms, privacy, security

**Technical:**
- SEO: sitemap.xml, robots.txt, meta tags, Open Graph, Twitter Cards
- Multi-language: all pages have ar/en/fr translations
- Components: `<x-navbar />` with mega-menus, `<x-public-footer />`

**Key Files:**
- `app/Http/Controllers/PortalPageController.php`
- `resources/views/pages/`
- `resources/views/components/navbar.blade.php`
- `resources/views/components/public-footer.blade.php`

---

### 4.16 Company Settings

**Purpose:** Multi-company management with unique join codes.

**Features:**
- Company profile: name, logo, contact info, industry
- Unique 8-character join code for employee registration
- Code regeneration
- Active employees count auto-update
- Settings stored in `attendance_settings` key-value table

**Key Files:**
- `app/Http/Controllers/CompanyController.php`
- `app/Models/Company.php`

---

### 4.17 Profile Management

**Purpose:** Employee self-service profile management.

**Fields:** name, email, avatar, birth_date, nationality, gender, marital status, national ID, phone(s), address (multi-field), LinkedIn, job details, skills, bio

**Features:**
- Avatar upload with ImageOptimizer helper
- Skills management (JSON array)
- Edit/view/profile destruction
- Security: admin/HR cannot delete own profile

**Key Files:**
- `app/Http/Controllers/ProfileController.php`
- `app/Helpers/ImageOptimizer.php`
- `resources/views/profile/`

---

## 5. Detailed File & Folder Explanation

### 5.1 `app/Models/` — Eloquent Models (51 Models)

| Model | Table | Key Purpose |
|-------|-------|-------------|
| `User.php` | `users` | Core employee profile, 40+ fields, manager hierarchy, company scoping |
| `Company.php` | `companies` | Multi-tenant company with join_code generation |
| `Attendance.php` | `attendances` | Daily attendance with GPS, auto-calculation on save |
| `AttendanceSetting.php` | `attendance_settings` | Key-value configuration store |
| `LeaveRequest.php` | `leave_requests` | Leave applications with approval workflow |
| `LeaveBalance.php` | `leave_balances` | Annual leave tracking per user/year |
| `WorkSchedule.php` | `work_schedules` | Per-user day-of-week work schedules |
| `WorkLocation.php` | `work_locations` | Geo-fenced locations with GPS coordinates |
| `Task.php` | `tasks` | Full task management with timer, priority, status, progress |
| `Subtask.php` | `subtasks` | Ordered sub-tasks for task breakdown |
| `TaskComment.php` | `task_comments` | Comments on tasks |
| `TaskAttachment.php` | `task_attachments` | File attachments for tasks |
| `TaskTimeLog.php` | `task_time_logs` | Precise timer tracking with start/end/duration |
| `TimeExtensionRequest.php` | `time_extension_requests` | Manager-approved time extensions |
| `Document.php` | `documents` | Versioned personal documents with MIME tracking |
| `DocumentFolder.php` | `document_folders` | Hierarchical folder structure (self-referencing parent_id) |
| `DocumentAccess.php` | `document_access` | Per-user access control (polymorphic: folder/document) |
| `DocumentLog.php` | `document_logs` | Full audit trail for documents |
| `EmployeeDocument.php` | `employee_documents` | HR-managed employee documents with approval workflow |
| `OcrHistory.php` | `ocr_history` | OCR processing records |
| `ChatMessage.php` | `chat_messages` | 1-on-1 messages with multi-level soft delete |
| `Notification.php` | `notifications` | In-app notification system |
| `CalendarEvent.php` | `calendar_events` | Company calendar events with attendees |
| `PayrollRun.php` | `payroll_runs` | Monthly payroll cycles (draft/approved/paid) |
| `Payslip.php` | `payslips` | Detailed payslips with full breakdown |
| `EmployeeSalary.php` | `employee_salaries` | Per-employee salary with effective dating |
| `EmployeeAllowance.php` | `employee_allowances` | Per-employee allowances |
| `EmployeeDeduction.php` | `employee_deductions` | Per-employee deductions |
| `SalaryTemplate.php` | `salary_templates` | Salary structure templates |
| `SalaryAllowance.php` | `salary_allowances` | Template allowances |
| `SalaryDeduction.php` | `salary_deductions` | Template deductions |
| `CountryTaxRule.php` | `country_tax_rules` | Tax laws for 7 countries |
| `FinancialTransaction.php` | `financial_transactions` | Bonuses, deductions, penalties |
| `OvertimeRecord.php` | `overtime_records` | OT with rate multipliers |
| `PayrollAdjustment.php` | `payroll_adjustments` | Bonus/deduction adjustments |
| `Applicant.php` | `applicants` | Job applicants with AI scores |
| `N8nJob.php` | `n8n_jobs` | ATS job listings |
| `N8nCandidate.php` | `n8n_candidates` | ATS candidates |
| `N8nApplication.php` | `n8n_applications` | ATS applications |
| `N8nAtsEvaluation.php` | `n8n_ats_evaluations` | AI evaluation scores |
| `Asset.php` | `assets` | Company assets (SoftDeletes) |
| `AssetAssignment.php` | `asset_assignments` | Asset assignment history |
| `OnboardingTemplate.php` | `onboarding_templates` | Onboarding templates (SoftDeletes) |
| `OnboardingTemplateItem.php` | `onboarding_template_items` | Template checklist items |
| `EmployeeOnboarding.php` | `employee_onboardings` | Employee onboarding tracking (SoftDeletes) |
| `EmployeeOnboardingTask.php` | `employee_onboarding_tasks` | Onboarding task status |
| `DisciplinaryAction.php` | `disciplinary_actions` | Disciplinary records (SoftDeletes) |
| `HrLetter.php` | `hr_letters` | Official HR letters |
| `Otp.php` | `otps` | Email verification codes |
| `CalendarEventUser.php` | `calendar_event_user` | Event attendee pivot |

### 5.2 `app/Http/Controllers/` — Application Logic (32 Controllers)

| Controller | Module | Key Methods |
|-----------|--------|-------------|
| `DashboardController` | Employee Dashboard | `index()` — aggregates leave, attendance, tasks, notifications, messages |
| `AdminDashboardController` | Admin Dashboard | `index()` — company-wide stats, recent activities, pending items |
| `HrDashboardController` | HR Dashboard | `index()`, `attendanceManagement()`, `monthlyReport()`, `exportMonthlyReport()` |
| `AttendanceController` | Attendance | `checkIn()`, `checkOut()`, `cancelCheckOut()`, `history()`, `submitLeaveRequest()`, `manualCheckOut()` |
| `TaskController` | Tasks | `store()`, `update()`, `destroy()` — admin CRUD with broadcasting |
| `PayrollController` | Payroll | `salaries()`, `calculate()`, `processCalculation()`, `runs()`, `approveRun()`, `sendPayslips()` |
| `DocumentController` | Personal Documents | `index()`, `store()`, `show()`, `download()`, `replace()`, `destroy()` |
| `DocumentFolderController` | File Manager | `index()`, `uploadDocument()`, `createDocument()`, `executeCode()`, `moveDocument()`, `shareFolderDocuments()` |
| `EmployeeDocumentController` | HR Documents | `index()`, `store()`, `approve()`, `reject()`, `grantAccess()`, `analyzeResume()`, `logs()` |
| `ChatController` | Chat | `sendMessage()`, `getMessages()`, `getUsers()`, `forwardMessage()`, `deleteForMe()`, `deleteForEveryone()` |
| `AtsController` | ATS | `index()`, `webhookApply()`, `updateStatus()`, `analyzeResume()`, `updateScores()` |
| `CandidatesController` | Candidates | `index()` — candidate listing and search |
| `CalendarController` | Calendar | `index()`, `store()`, `update()`, `destroy()`, `archived()`, `restore()` |
| `OcrController` | OCR | `index()`, `store()`, `paginate()`, `destroy()` |
| `NotificationController` | Notifications | `index()`, `markAsRead()`, `markAllAsRead()`, `destroy()` |
| `ProfileController` | Profile | `index()`, `edit()`, `update()`, `updateAvatar()`, `updateSkills()`, `destroy()` |
| `AssetController` | Assets | `index()`, `store()`, `show()`, `update()`, `destroy()`, `assign()`, `unassign()` |
| `OnboardingController` | Onboarding | `index()`, `storeTemplate()`, `assignOnboarding()`, `toggleTask()`, `completeOnboarding()` |
| `DisciplinaryActionController` | Disciplinary | `index()`, `store()`, `show()`, `acknowledge()`, `destroy()` |
| `HrLetterController` | HR Letters | `index()`, `create()`, `store()`, `issue()`, `downloadPdf()`, `previewPdf()` |
| `CompanyController` | Company | `index()`, `settings()`, `update()`, `regenerateCode()` |
| `PortalPageController` | Marketing | `help()`, `terms()`, `solution()`, `resource()`, `company()`, `market()`, `demo()` |
| `ChatbotProxyController` | Chatbot | `message()` — proxies to RAG API |
| `Api\AuthController` | API Auth | `login()`, `me()`, `logout()` |
| `Api\AttendanceController` | API Attendance | `checkIn()`, `checkOut()`, `today()`, `history()`, `monthlyStats()` |
| `Api\TaskController` | API Tasks | `index()`, `store()`, `show()`, `update()`, `destroy()` |

### 5.3 `app/Livewire/` — Reactive Components (13)

| Component | Purpose | Key Features |
|-----------|---------|-------------|
| `Sidebar` | Navigation sidebar | Role-based menu rendering, glassmorphism styling |
| `HeaderDropdowns` | Top bar dropdowns | Language switcher, profile menu |
| `NotificationDropdown` | Notifications | Real-time unread count |
| `AttendanceManager` | Attendance widget | Check-in/out, logged time from tasks |
| `TaskManager` | Full task UI | CRUD, timer, subtasks, extensions, Kanban/list views, 30+ properties |
| `DocumentManager` | Document list | Upload, categorize, manage documents |
| `FileManager` | File browser | Folder navigation, file operations |
| `FileUpload` | Upload handler | File selection, progress, drag-drop |
| `FileEditor` | Code editor | Create/edit code files in browser |
| `Modal` | Reusable modal | Dynamic content, multiple sizes |
| `Dropdown` | Reusable dropdown | Align-aware positioning |
| `AvatarUpload` | Avatar component | Image crop, upload, preview |
| `OcrProcessor` | OCR processing | Text extraction from images |

### 5.4 `app/Http/Middleware/` — Request Pipeline (14)

| Middleware | Scope | Purpose |
|-----------|-------|---------|
| `SecurityHeaders` | Global | CSP, HSTS, X-Frame-Options, X-Content-Type-Options, Permissions-Policy |
| `SanitizeInput` | Global | Strip HTML from all input except password fields (XSS prevention) |
| `SetLocale` | Web group | Set locale from cookie, default `ar` |
| `CheckAdminRole` | Alias `admin` | Verify admin/super-admin role |
| `CheckHrRole` | Alias `hr` | Verify HR role, redirect admin to admin dashboard |
| `EnsureUserIsHR` | Alias `ensure.hr` | Same as HR check + unauthorized access logging |
| `EnsureAdminSession` | Alias `admin.session` | Set session flag, 403 if not admin |
| `EnsureHrSession` | Alias `hr.session` | Set session flag, redirect admin |
| `EnsureEmployeeSession` | Alias `employee.session` | Set session flag, redirect HR/Admin to their dashboards |
| `BlockAdminFromEmployeeTools` | Alias `block.admin.employee-tools` | Redirect admin away from employee file manager |
| `MonitorFileUploads` | Alias `monitor.uploads` | Rate-limit: 50 files/hour, 100MB/hour |
| `CacheResponse` | Response cache | ETag-based caching for static/page/api responses |
| `ThrottleRequests` | Rate limiter | JSON 429 with X-RateLimit headers |
| `VerifyCsrfToken` | CSRF | Custom, excludes webhook/* and webhook-test/* |

### 5.5 `app/Console/Commands/` — Scheduled Tasks (16)

| Command | Schedule | Purpose |
|---------|----------|---------|
| `AutoCheckOutMissing` | Daily 1 AM | Auto checkout forgotten users |
| `AutoCheckOutMissing` (--force) | Work end time | Force close attendance at end of day |
| `CalculateMissingAttendance` | Daily 1:30 AM | Calculate attendance from task hours |
| `AutoPauseStaleTaskTimers` | Every 15 min | Pause timers exceeding estimates |
| `AutoPauseEndOfDayTaskTimers` | Daily 23:59 | Pause all timers at end of day |
| `CleanupOldOcrHistory` | Daily 2 AM | Remove old OCR records |
| `ArchiveOldCalendarEvents` | Daily 3 AM | Archive past calendar events |
| `SetupAdminPermissions` | Manual | Initialize role/permission system |
| `AddReportsPermission` | Manual | Add report permissions |
| `AssignRolesToUsers` | Manual | Batch role assignment |
| `AssignAdminRole` | Manual | Assign admin role to user |
| `SetupDemoData` | Manual | Generate demo data |
| `CreateCompany` | Manual | Create new company |
| `CreateHrUser` | Manual | Create HR user |
| `GenerateCompanyJoinCode` | Manual | Generate join codes |
| `ScanUploadedFiles` | Manual | Scan files for malware |
| `ApplyHrDocumentsTranslations` | Manual | Apply translation updates |

### 5.6 `app/Services/` — Business Logic Services

| Service | Purpose | Key Methods |
|---------|---------|-------------|
| `FileSecurityService` | File upload security | `validateFile()`, `validateImage()`, `sanitizeFilename()`, `secureStore()` |
| `AiResumeAnalyzer` | AI resume analysis | Integration with AI/n8n resume scoring |
| `CodeExecutionService` | Sandboxed code execution | Execute code in local environment only |

### 5.7 `app/Helpers/` — Utility Helpers

| Helper | Purpose |
|--------|---------|
| `ImageOptimizer` | Compresses/resizes uploaded images |
| `NotificationHelper` | Dispatches in-app notifications with consistent formatting |

### 5.8 `app/Policies/` — Authorization Policies

| Policy | Model | Methods |
|--------|-------|---------|
| `AssetPolicy` | `Asset` | `viewAny`, `create`, `view`, `update`, `delete`, `assign`, `unassign` |

### 5.9 `routes/` — Route Definitions

**web.php (100+ routes):**
- Public: welcome, careers, pricing, marketing pages, webhooks
- Authenticated: profile, chatbot, documents, employee documents
- Employee dashboard: `/dashboard`, `/dashboard/attendance`, `/dashboard/chat`, `/dashboard/payroll`
- Admin dashboard: `/dashboard/admin/*` — ATS, attendance management, reports, tasks, payroll, assets, onboarding, disciplinary, HR letters
- HR dashboard: `/dashboard/hr/*` — ATS, candidates, documents, reports
- File manager, folders, company settings, notifications, calendar, OCR, jobs

**api.php (16 routes):**
- Auth: login, me, logout (Sanctum)
- Tasks: full CRUD
- Attendance: check-in, check-out, cancel, today, today-info, history, monthly-stats, leave-balance, settings

**auth.php (25 routes):**
- Guest: register (3-step OTP), login, hidden admin portal, password reset
- Authenticated: email verification, password confirmation, password update, logout

### 5.10 `config/` — Configuration Files (18)

| File | Key Settings |
|------|-------------|
| `app.php` | Name: Laravel, timezone: Africa/Cairo, locale: ar, fallback: en |
| `auth.php` | Guards: web/sanctum, provider: users (Eloquent) |
| `sanctum.php` | Stateful domains, token expiration, SPA auth |
| `database.php` | MySQL default, Redis config |
| `broadcasting.php` | Reverb default, Pusher fallback |
| `cache.php` | Database default, Redis optional |
| `queue.php` | Database default |
| `session.php` | Database driver, 120 min lifetime |
| `mail.php` | SMTP config, SES/Postmark alternatives |
| `filesystems.php` | Local (public/private), S3 configured |
| `permission.php` | Spatie RBAC configuration |
| `livewire.php` | Livewire 4.1 config |
| `reverb.php` | WebSocket port 8080, app ID/Key/Secret |
| `n8n.php` | n8n webhook URLs, timeout, token |
| `tasks.php` | Max timer: 12h, end-of-day pause config |
| `file_security.php` | Antivirus scanning config |
| `services.php` | Socialite providers, RAG API config |
| `logging.php` | Log channels (stack, daily, slack) |

### 5.11 `database/migrations/` — Schema Definitions (67)

Key migration groups:
- **Users:** `users`, `companies`, `otps`
- **Permissions:** Spatie tables (`permissions`, `roles`, `model_has_*`)
- **Attendance:** `attendances`, `leave_requests`, `leave_balances`, `work_schedules`, `attendance_settings`, `work_locations`
- **Tasks:** `tasks`, `subtasks`, `task_comments`, `task_attachments`, `task_time_logs`, `time_extension_requests`
- **Documents:** `document_folders`, `documents`, `document_access`, `document_logs`, `employee_documents`, `employee_document_access`, `employee_document_logs`
- **Payroll:** `salary_templates`, `salary_allowances`, `salary_deductions`, `country_tax_rules`, `employee_salaries`, `employee_allowances`, `employee_deductions`, `payroll_runs`, `payslips`, `payroll_adjustments`, `financial_transactions`, `overtime_records`, `payslip_approvals`, `payroll_imports`, `payroll_settings`
- **ATS:** `applicants`, `n8n_candidates`, `n8n_jobs`, `n8n_applications`, `n8n_ats_evaluations`
- **Communication:** `chat_messages`, `notifications`, `calendar_events`, `calendar_event_user`
- **New Modules:** `assets`, `asset_assignments`, `onboarding_templates`, `onboarding_template_items`, `employee_onboardings`, `employee_onboarding_tasks`, `disciplinary_actions`, `hr_letters`
- **System:** `sessions`, `cache`, `cache_locks`, `jobs`, `job_batches`, `failed_jobs`, `personal_access_tokens`

### 5.12 `database/seeders/` — Demo Data (13)

| Seeder | Data |
|--------|------|
| `CompanySeeder` | 2 demo companies |
| `RolePermissionSeeder` | Roles: super-admin, admin, hr, employee, file_manager |
| `AdminUserSeeder` | admin@hrgenie.com / password |
| `HrUserSeeder` | hr@hrgenie.com / password |
| `CountryTaxRulesSeeder` | Tax rules for EG, SA, AE, KW, QA, BH, OM |
| `PayrollDemoDataSeeder` | Sample salaries, allowances, deductions |
| `DocumentFolderSeeder` | Default folder structure |
| `N8nJobSeeder` | Sample job listings |
| `ApplicantSeeder` | Demo applicants |
| `TaskSeeder` | Demo tasks |
| `NotificationSeeder` | Demo notifications |
| `EmployeeSalarySeeder` | Sample employee salaries |

---

## 6. Database Documentation

### 6.1 Entity Relationship Overview

The database consists of 60+ tables organized into 8 functional modules. Here is the module-level ERD:

```
┌─────────────────────────────────────────────────────────────────────────────┐
│                           COMPANY (multi-tenant root)                        │
│  id │ name │ name_en │ join_code │ email │ phone │ is_active │ logo │ ...   │
└────────────────────────────────┬────────────────────────────────────────────┘
         │                        │                     │
         ▼                        ▼                     ▼
   ┌──────────┐          ┌──────────────┐      ┌──────────────┐
   │  USERS   │          │  APPLICANTS  │      │  N8N_JOBS    │
   │ (module) │          │              │      │              │
   └────┬─────┘          └──────────────┘      └──────────────┘
        │
        ├──────────────────┬──────────────────┬──────────────────┐
        ▼                  ▼                  ▼                  ▼
   ┌──────────┐      ┌──────────┐      ┌──────────┐        ┌──────────┐
   │ATTENDANCE│      │  TASKS   │      │ PAYROLL  │        │DOCUMENTS │
   │ (module) │      │ (module) │      │ (module) │        │ (module) │
   │6 tables  │      │6 tables  │      │16 tables │        │8 tables  │
   └──────────┘      └──────────┘      └──────────┘        └──────────┘
        │                  │                  │                  │
        ▼                  ▼                  ▼                  ▼
   ┌──────────┐      ┌──────────┐      ┌──────────┐        ┌──────────┐
   │   CHAT   │      │CALENDAR  │      │   ATS    │        │  NEW     │
   │1 table   │      │2 tables  │      │5 tables  │        │ MODULES  │
   └──────────┘      └──────────┘      └──────────┘        │Assets,   │
                                                            │Onboard.  │
                                                            │Discipl.  │
                                                            │HR Letters│
                                                            │(8 tables)│
                                                            └──────────┘
```

### 6.2 Core Tables & Relationships

#### users (Core Employee Profile)
```
users
├── id (PK, auto-increment)
├── company_id (FK → companies.id)        # Multi-tenant isolation
├── manager_id (FK → users.id, nullable)  # Self-referencing hierarchy
├── name, name_en                          # Bilingual names
├── email (unique)
├── password (bcrypt, 12 rounds)
├── role (string: employee/admin/hr/super-admin)
├── avatar
├── birth_date, nationality, gender, marital_status
├── national_id
├── phone, phone_secondary
├── city, district, street, building_number, zip_code, country
├── job_title, job_title_en
├── department, employee_id
├── hire_date
├── employment_type (full_time/part_time/contract/freelance)
├── employment_status (active/onboarding/terminated/suspended/resigned)
├── salary (decimal:2, hidden)
├── salary_currency
├── vacation_balance (int)
├── skills (JSON array)
├── bio
├── email_verified_at (datetime, nullable)
└── remember_token
```

#### attendances (Daily Attendance Records)
```
attendances
├── id (PK)
├── user_id (FK → users.id)
├── date (date, composite unique with user_id)
├── check_in_time (datetime)
├── check_out_time (datetime, nullable)
├── total_hours (decimal:2, auto-calculated)
├── status (present/late/absent/partial/half_day/full_day/vacation/weekend)
├── check_in_ip, check_out_ip
├── check_in_location, check_out_location (text)
├── check_in_latitude, check_in_longitude (decimal:8)
├── check_out_latitude, check_out_longitude (decimal:8)
├── work_location_id (FK → work_locations.id, nullable)
├── notes (text)
├── late_minutes, early_leave_minutes, overtime_hours
├── is_absent, is_late, is_early_leave, has_overtime (booleans)
└── timestamps
```

#### tasks (Task Management)
```
tasks
├── id (PK)
├── title, description
├── assigned_to (FK → users.id)
├── assigned_by (FK → users.id)
├── priority (low/medium/high/urgent)
├── status (todo/in_progress/review/done/cancelled)
├── due_date (date)
├── estimated_hours, actual_hours (decimal:2)
├── progress (integer 0-100)
├── category, tags (JSON)
├── started_at, completed_at (datetime, nullable)
├── timer_running (boolean)
├── timer_started_at (datetime, nullable)
├── total_time_seconds (integer)
└── order (integer, drag-and-drop position)
```

#### payroll_runs (Payroll Cycles)
```
payroll_runs
├── id (PK)
├── period (Y-m format)
├── branch, department (nullable)
├── start_date, end_date, payment_date (dates)
├── status (draft/approved/paid/cancelled)
├── include_pending_transactions, move_pending_to_next_month (booleans)
├── total_gross, total_net, total_tax, total_insurance (decimal:2)
├── employee_count (int)
├── approved_by (FK → users.id, nullable)
├── approved_at, calculated_at (datetime, nullable)
├── calculated_by (FK → users.id, nullable)
├── notes (text)
├── calculation_summary (JSON)
└── timestamps
```

#### payslips (Individual Payslips)
```
payslips
├── id (PK)
├── payroll_run_id (FK → payroll_runs.id)
├── user_id (FK → users.id)
├── employee_salary_id (FK → employee_salaries.id)
├── payslip_number (unique, format: PS-{period}-{seq})
├── basic_salary, total_allowances, total_deductions (decimal:2)
├── gross_salary, income_tax, social_insurance, net_salary (decimal:2)
├── allowances_breakdown (JSON array)
├── deductions_breakdown (JSON array)
├── financial_transactions (JSON array)
├── working_days, absent_days, late_days (int)
├── overtime_hours, overtime_amount (decimal:2)
├── total_bonuses, total_penalties (decimal:2)
├── late_deduction, absent_deduction (decimal:2)
├── status (draft/sent/paid)
├── is_approved, is_locked (booleans)
├── sent_at, viewed_at (datetime, nullable)
└── timestamps
```

#### chat_messages (Real-Time Messaging)
```
chat_messages
├── id (PK)
├── sender_id (FK → users.id)
├── receiver_id (FK → users.id)
├── message (text, nullable — null if only attachment)
├── attachment (text — file path, nullable)
├── attachment_name (text, nullable)
├── attachment_size (int, nullable)
├── attachment_mime (text, nullable)
├── is_voice_note (boolean)
├── reply_to_id (FK → chat_messages.id, nullable)
├── forwarded_from_message_id (FK → chat_messages.id, nullable)
├── is_read (boolean, default: false)
├── read_at (datetime, nullable)
├── deleted_by_sender_at (datetime, nullable)
├── deleted_by_receiver_at (datetime, nullable)
├── deleted_for_everyone_at (datetime, nullable)
└── timestamps
```

### 6.3 Key Indexes

| Table | Index | Type | Columns |
|-------|-------|------|---------|
| `attendances` | unique_attendance | UNIQUE | `user_id`, `date` |
| `chat_messages` | conversation | INDEX | `sender_id`, `receiver_id` |
| `chat_messages` | unread | INDEX | `receiver_id`, `is_read` |
| `tasks` | assigned_status | INDEX | `assigned_to`, `status` |
| `payslips` | payslip_number | UNIQUE | `payslip_number` |
| `users` | company_employees | INDEX | `company_id`, `employment_status` |
| `notifications` | user_notifications | INDEX | `user_id`, `is_read` |
| `employee_salaries` | active_salary | INDEX | `user_id`, `is_active` |
| `companies` | join_code | UNIQUE | `join_code` |

### 6.4 Foreign Key Constraints

All foreign keys use:
- `ON DELETE CASCADE` for ownership relationships (user → documents, user → chat messages)
- `ON DELETE SET NULL` for optional references (manager_id, approved_by)
- `RESTRICT` for critical financial records (payroll_run_id on payslips)

---

## 7. API Documentation

### 7.1 Authentication

All API endpoints (except login) require `Authorization: Bearer {token}` header. Tokens are issued via Sanctum.

```
POST /api/auth/login
```
**Request:**
```json
{
  "email": "employee@company.com",
  "password": "secret",
  "device_name": "Android Pixel 8"
}
```
**Response (200):**
```json
{
  "token": "1|abc123...",
  "user": {
    "id": 1,
    "name": "محمد أحمد",
    "email": "employee@company.com",
    "company_id": 1,
    "role": "employee"
  }
}
```
**Error (401):**
```json
{
  "message": "The provided credentials are incorrect."
}
```

```
GET /api/auth/me
```
**Response (200):**
```json
{
  "id": 1,
  "name": "محمد أحمد",
  "email": "employee@company.com",
  "company_id": 1,
  "job_title": "Software Engineer",
  "department": "Engineering",
  "avatar_url": "https://ui-avatars.com/api/...",
  "has_checked_in_today": true,
  "has_active_timer": false
}
```

```
POST /api/auth/logout
```
**Response (200):**
```json
{
  "message": "Logged out successfully"
}
```

### 7.2 Attendance API

```
POST /api/attendance/check-in
```
**Request:**
```json
{
  "latitude": 30.0444,
  "longitude": 31.2357,
  "location_name": "Office - Cairo"
}
```
**Response (200):**
```json
{
  "message": "Checked in successfully",
  "is_late": false,
  "minutes_late": 0,
  "location_verified": true,
  "nearest_location": "Main Office"
}
```

```
POST /api/attendance/check-out
```
**Request:**
```json
{
  "latitude": 30.0444,
  "longitude": 31.2357,
  "location_name": "Office - Cairo"
}
```
**Response (200):**
```json
{
  "message": "Checked out successfully",
  "total_hours": "8.50"
}
```

```
GET /api/attendance/today
```
**Response (200):**
```json
{
  "attendance": {
    "id": 42,
    "date": "2026-05-18",
    "check_in_time": "2026-05-18 09:00:00",
    "check_out_time": null,
    "total_hours": null,
    "status": "present",
    "is_late": false,
    "is_absent": false
  }
}
```

```
GET /api/attendance/history?from=2026-01-01&to=2026-05-18&status=present
```
**Response (200):**
```json
{
  "data": [
    {
      "id": 42,
      "date": "2026-05-18",
      "check_in_time": "09:00",
      "check_out_time": "17:30",
      "total_hours": "8.50",
      "status": "present"
    }
  ],
  "meta": {
    "current_page": 1,
    "last_page": 5,
    "total": 85
  }
}
```

```
GET /api/attendance/monthly-stats?month=5&year=2026
```
**Response (200):**
```json
{
  "stats": {
    "present_days": 15,
    "late_days": 2,
    "absent_days": 1,
    "partial_days": 1,
    "total_hours": 136.5,
    "total_overtime_hours": 4.5,
    "working_days": 22
  }
}
```

```
GET /api/attendance/leave-balance
```
**Response (200):**
```json
{
  "annual": { "total": 21, "used": 5, "remaining": 16 },
  "sick": { "total": 30, "used": 2, "remaining": 28 },
  "personal": { "total": 7, "used": 1, "remaining": 6 }
}
```

### 7.3 Tasks API

```
GET /api/tasks?status=todo&priority=high&assigned_to=1
```
**Response (200):**
```json
{
  "data": [
    {
      "id": 10,
      "title": "Complete Q2 report",
      "description": "Finalize quarterly report",
      "priority": "high",
      "status": "in_progress",
      "due_date": "2026-05-25",
      "estimated_hours": 8,
      "progress": 50,
      "assigned_to": { "id": 1, "name": "محمد أحمد" },
      "timer_running": true,
      "total_time_seconds": 3600
    }
  ]
}
```

```
POST /api/tasks
```
**Request:**
```json
{
  "title": "New task",
  "description": "Task description",
  "assigned_to": 5,
  "priority": "medium",
  "due_date": "2026-06-01",
  "estimated_hours": 4
}
```

```
PATCH /api/tasks/{id}
```
**Request:**
```json
{
  "status": "done",
  "progress": 100
}
```

```
DELETE /api/tasks/{id}
```
**Response (200):**
```json
{
  "message": "Task deleted successfully"
}
```

### 7.4 Full API Route Map

| Method | Endpoint | Auth | Purpose |
|--------|----------|------|---------|
| POST | `/api/auth/login` | None | Get Sanctum token |
| GET | `/api/auth/me` | Sanctum | Current user details |
| POST | `/api/auth/logout` | Sanctum | Revoke token |
| POST | `/api/attendance/check-in` | Sanctum | Check in with optional GPS |
| POST | `/api/attendance/check-out` | Sanctum | Check out |
| POST | `/api/attendance/cancel-checkout` | Sanctum | Cancel today's checkout |
| GET | `/api/attendance/today` | Sanctum | Today's attendance |
| GET | `/api/attendance/today-info` | Sanctum | Today + active timer info |
| GET | `/api/attendance/history` | Sanctum | Filtered history |
| GET | `/api/attendance/monthly-stats` | Sanctum | Monthly statistics |
| GET | `/api/attendance/leave-balance` | Sanctum | Leave balances |
| GET | `/api/attendance/settings` | Sanctum | Attendance configuration |
| GET | `/api/tasks` | Sanctum | List tasks (filtered) |
| POST | `/api/tasks` | Sanctum | Create task |
| GET | `/api/tasks/{id}` | Sanctum | Task details |
| PATCH | `/api/tasks/{id}` | Sanctum | Update task |
| DELETE | `/api/tasks/{id}` | Sanctum | Delete task |

---

## 8. Authentication & Authorization

### 8.1 Authentication System

Corewise uses a **three-tier authentication system**:

```
                  ┌─────────────────────────────────────┐
                  │        AUTHENTICATION GATE           │
                  │                                     │
                  │  ┌──────────┐  ┌──────────┐         │
                  │  │  SESSION  │  │  SANCTUM │         │
                  │  │  (Web)    │  │  (API)   │         │
                  │  └──────────┘  └──────────┘         │
                  └─────────────────────────────────────┘
                           │
              ┌────────────┴────────────┐
              │                         │
     ┌────────▼────────┐      ┌─────────▼────────┐
     │  GUEST ROUTES   │      │  AUTH ROUTES      │
     │  (no session)   │      │  (session/token)  │
     │                 │      │                   │
     │  /login         │      │  /profile/*       │
     │  /register      │      │  /dashboard/*     │
     │  /careers/*     │      │  /chat/*          │
     │  /pricing       │      │  /documents/*     │
     │  /solutions/*   │      │  /api/*           │
     └─────────────────┘      └───────────────────┘
```

**Web Session Authentication:**
- Standard Laravel session-based auth via `web` guard
- Login: `POST /login` → `AuthenticatedSessionController@store`
- Registration: 3-step OTP flow:
  1. `POST /register/send-otp` — Send verification code to email
  2. `POST /register/verify` — Verify OTP code
  3. `POST /register/complete` — Complete profile
- Hidden admin portal: `/secure-admin-portal-2026-hrgenie`
- Separate logout for HR/admin: `POST /hr-logout`

**API Token Authentication:**
- Laravel Sanctum token-based
- `POST /api/auth/login` returns Bearer token
- Token sent via `Authorization: Bearer {token}` header
- Used by mobile app integration

### 8.2 Role-Based Access Control

Uses Spatie Laravel Permission with 5 roles:

| Role | Level | Access |
|------|-------|--------|
| `super-admin` | System | Full access across all companies and modules |
| `admin` | Company | All administrative modules, payroll, ATS, attendance management |
| `hr` | Company | HR operations, employee documents, candidates, ATS, reports |
| `file_manager` | Company | Employee document management |
| `employee` | Self | Self-service: own profile, attendance, tasks, payslips, chat |

**Permission example:**
```php
// Check role
$user->hasRole('admin');

// Check permission (if using Spatie permissions)
$user->hasPermissionTo('edit documents');

// Middleware alias
Route::middleware('role:admin|super-admin')->group(...);
Route::middleware('permission:edit documents')->group(...);
```

### 8.3 Session Isolation

Three session middleware flags ensure users cannot access the wrong dashboard:

| Middleware | Sets | Redirects |
|-----------|------|-----------|
| `employee.session` | `session(['is_employee_session' => true])` | HR → HR dashboard, Admin → Admin dashboard |
| `hr.session` | `session(['is_hr_session' => true])` | Admin → Admin dashboard |
| `admin.session` | `session(['is_admin_session' => true])` | Non-Admin → 403 |

### 8.4 Authorization Flow Diagram

```
Request → Route → Middleware Pipeline
                    │
     ┌──────────────┴──────────────┐
     │         Is Authenticated?    │
     │         (auth middleware)    │
     └──────────────┬──────────────┘
                    │ Yes
     ┌──────────────▼──────────────┐
     │         Is Verified?        │
     │    (verified middleware)    │
     └──────────────┬──────────────┘
                    │ Yes
     ┌──────────────▼──────────────┐
     │      Session Middleware     │
     │  (employee/hr/admin.session)│
     └──────────────┬──────────────┘
                    │
     ┌──────────────▼──────────────┐
     │     Role Middleware         │
     │  (admin/hr/file_manager)    │
     └──────────────┬──────────────┘
                    │
     ┌──────────────▼──────────────┐
     │        Controller           │
     │   (company-scoped queries)  │
     └─────────────────────────────┘
```

### 8.5 Security Flow Details

```
Registration Request
    │
    ▼
[1] Validate email format & uniqueness
    │
    ▼
[2] Generate OTP (6-digit code)
    │
    ▼
[3] Store OTP in `otps` table with expiry
    │
    ▼
[4] Send OTP to email
    │
    ▼
[5] User submits OTP → Verify match + not expired
    │
    ▼
[6] Mark email as verified
    │
    ▼
[7] Complete profile (name, password, join_code)
    │
    ▼
[8] Join company via join_code (or create new)
    │
    ▼
[9] Login automatically → Session created

Login Request
    │
    ▼
[1] Validate credentials (email + password)
    │
    ▼
[2] Check if HR/Admin → check hidden portal
    │
    ▼
[3] Regenerate session ID (prevent session fixation)
    │
    ▼
[4] Store session with user context
    │
    ▼
[5] Redirect to role-appropriate dashboard
```

---

## 9. Frontend Documentation

### 9.1 Layout Hierarchy

```
layouts/
├── guest.blade.php           # Login/Register (centered card)
├── app.blade.php             # Legacy layout (not actively used)
├── dashboard.blade.php       # MAIN authenticated layout
│   ├── @livewire('sidebar')  # Role-based navigation
│   ├── @livewire('header-dropdowns')
│   │   └── @livewire('notification-dropdown')
│   ├── @yield('content')     # Page-specific content
│   └── <x-toast />           # Toast notifications
├── chatbot.blade.php         # Minimal chatbot layout
└── public.blade.php          # Public marketing pages
    ├── <x-navbar />          # Mega-menu navigation
    └── <x-public-footer />   # Dark footer
```

### 9.2 Sidebar Navigation (Livewire Component)

The sidebar (`livewire/sidebar.blade.php`) is a 506-line component featuring:

- **Glassmorphism design:** `backdrop-filter: blur()`, gradient backgrounds
- **Role-based menu rendering:** Uses `@php` block to detect roles and conditionally render sections
- **Mobile responsive:** Fixed overlay on mobile, sticky on desktop
- **Unread badges:** Chat badge (`#sidebar-chat-badge`) updated via Echo
- **Language switcher:** AR/EN/FR inline toggle
- **Scrollable menu:** Custom cyan-themed scrollbar

**Menu sections by role:**

| Section | Employee | HR | Admin | File Manager |
|---------|----------|----|-------|-------------|
| Home | ✓ | ✓ | ✓ | ✓ |
| Dashboard | ✓ | ✓ | ✓ | ✓ |
| Attendance | ✓ | ✓ | ✓ | — |
| Attendance Management | — | — | ✓ | — |
| Tasks / Jobs | ✓ | ✓ | ✓ | — |
| Candidates | — | ✓ | ✓ | — |
| ATS | — | ✓ | ✓ | — |
| Chat | ✓ | ✓ | ✓ | ✓ |
| Calendar | ✓ | ✓ | ✓ | ✓ |
| File Manager | ✓ | — | — | — |
| My Documents | ✓ | — | — | — |
| Employee Documents | — | ✓ | ✓ | ✓ |
| Assets | — | — | ✓ | — |
| Onboarding | — | — | ✓ | — |
| Disciplinary | — | — | ✓ | — |
| HR Letters | — | — | ✓ | — |
| Payroll (My) | ✓ | — | — | — |
| Payroll (Admin) | — | — | ✓ | — |
| OCR | ✓ | ✓ | ✓ | ✓ |
| Reports | — | ✓ | ✓ | — |

### 9.3 Employee Dashboard View

Layout: 4-column responsive grid (`xl:grid-cols-4`)

```
┌───────────────┬──────────────────────┬──────────────┐
│  Leave Cards  │   Today's Tasks      │ Mini Calendar │
│  (xl:span-1)  │   (xl:span-2)        │ (xl:span-1)   │
│               │                      │               │
│  sick: 25/30  │  ● Finish report     │   M  T  W     │
│  annual: 16/21│  ● Team meeting      │   1  2  3     │
│  personal:6/7 │  ● Code review       │   4  5  6     │
│               │                      │               │
│  Quick Actions│                      │  Quick Stats  │
│  ├─ Jobs      │                      │  Active: 3    │
│  └─ Chat      │                      │  Notif: 2     │
│               │                      │  Msgs: 5      │
│  Attendance   │                      │               │
│  Check-in: 9AM│                      │               │
│  Check-out: --│                      │               │
└───────────────┴──────────────────────┴──────────────┘
```

### 9.4 Admin Dashboard View

```
┌──────────────┬──────────────┬──────────────┬──────────────┐
│ Total Emp    │ Present Today│ Payroll Month│ Pending Req  │
│     85       │     72       │   EGP 450K   │      12      │
└──────────────┴──────────────┴──────────────┴──────────────┘
┌───────────────────────────────────────┬─────────────────────┐
│  Manager Shortcuts                    │  Needs Review       │
│  ┌──────┐ ┌──────┐ ┌──────┐          │                     │
│  │Attend│ │Payrl │ │Salary│          │  Leave: 5 pending   │
│  └──────┘ └──────┘ └──────┘          │  Docs: 3 pending    │
│  ┌──────┐ ┌──────┐ ┌──────┐          │  Trans: 2 pending   │
│  │OT    │ │Calc  │ │Runs  │          │                     │
│  └──────┘ └──────┘ └──────┘          │  Quick Summary      │
│                                       │  Runs: 12           │
│  Recent Activities Feed               │  Rate: 95%          │
│  ● John checked in (9:01 AM)          │  Trans: 58          │
│  ● Leave approved for Sarah           │                     │
│  ● Payroll run #12 created            │                     │
└───────────────────────────────────────┴─────────────────────┘
```

### 9.5 CSS Architecture

- **Tailwind CSS 3** as the primary framework
- **Custom CSS** in `resources/css/app.css`:
  - Dashboard layout fixes (flexbox row on `lg:` breakpoint)
  - Animations: `float`, `blob`, `fadeIn`, `slideUp`, `fadeInUp`
  - Custom scrollbar: cyan-themed (`--scrollbar-size: 12px`)
  - Home page hero sections, trust badges, CTA buttons with shimmer effects
  - CSS Variables for theming:
    ```css
    --color-bg-body: #f3f6fc;
    --color-card-bg: #ffffff;
    --color-accent: #00cba9;
    --color-primary: #00838f;
    --sidebar-width: 16rem;
    ```
- **RTL Support:** `html` tag direction set dynamically via `{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}`
- **Responsive breakpoints:** sm:576px, md:768px, lg:992px, xl:1200px

### 9.6 JavaScript Architecture

```
resources/js/
├── app.js           # Entry point: imports bootstrap + Space-bar physics scroll
├── bootstrap.js     # Axios setup + CSRF + 419 error handler
└── echo.js          # Laravel Echo + Reverb WebSocket client config
```

**WebSocket Integration (`echo.js`):**
```javascript
window.Echo = new Echo({
    broadcaster: 'reverb',
    key: serverConfig.key,
    wsHost: serverConfig.host,
    wsPort: serverConfig.port,
    forceTLS: serverConfig.scheme === 'https',
    authEndpoint: '/broadcasting/auth',
    auth: {
        headers: { 'X-CSRF-TOKEN': csrfToken, 'Accept': 'application/json' }
    }
});

// Real-time examples:
Echo.private(`chat.${userId}`)
    .listen('MessageSent', (e) => { /* show notification */ });

Echo.private(`tasks.${userId}`)
    .listen('TaskChanged', (e) => { /* refresh tasks */ });

Echo.private(`attendance.${userId}`)
    .listen('AttendanceChanged', (e) => { /* refresh status */ });
```

**Echo Mock (in `dashboard.blade.php`):**
A sophisticated `window.Echo` mock that ensures `socketId` is always a function (prevents Livewire errors when WebSockets aren't ready). Uses `Object.defineProperty` to intercept assignments.

**CSRF Auto-Refresh (in `dashboard.blade.php`):**
- Token refreshed every 30 minutes
- On user activity every 15 minutes
- Global 419 session expired error handler shows toast → reloads after 2s

**Chat Notification System (in `dashboard.blade.php`):**
- Loads unread count on page load
- Sets up Echo listeners for `chat.{userId}` private channel
- Plays notification sound on new message
- Updates sidebar badge in real-time

### 9.7 Toast Notification Component

**`x-toast` Blade Component:**
```javascript
// Usage:
showToast('Saved successfully', 'success', 3000);
showToast('Error occurred', 'error');
showToast('Warning message', 'warning');
showInfo('Information');

// Confirmation dialog:
showConfirm(
    'Are you sure?',
    function() { /* on confirm */ },
    { confirmText: 'Delete', cancelText: 'Cancel' }
);
```

Features:
- 4 types: success (green), error (red), warning (yellow), info (blue)
- Auto-removal with progress bar animation
- Confirmation modal with callback
- Stacking support

---

## 10. Backend Documentation

### 10.1 Controller Architecture

Controllers follow Laravel's standard resourceful pattern with additional AJAX endpoints:

**Standard CRUD Pattern:**
```php
class AssetController extends Controller
{
    public function index()  { /* list with pagination/filters */ }
    public function store()  { /* validate + create */ }
    public function show()   { /* single record */ }
    public function update() { /* validate + update */ }
    public function destroy() { /* delete with checks */ }
}
```

**AJAX-Driven Pattern (most modules):**
```php
class AttendanceController extends Controller
{
    public function index()      { /* Blade view */ }
    public function checkIn()    { /* JSON response */ }
    public function checkOut()   { /* JSON response */ }
    public function history()    { /* JSON paginated */ }
    public function submitLeaveRequest() { /* JSON response */ }
}
```

### 10.2 Business Logic & Services

**Service Layer** isolates complex logic:

| Service | Complexity | Key Operations |
|---------|-----------|---------------|
| `FileSecurityService` | Medium | Validate file content, scan for malware, sanitize filenames, secure storage on private disk |
| `AiResumeAnalyzer` | Medium | Send resume to n8n, parse analysis results, compute composite scores |
| `CodeExecutionService` | Low | Execute code in local environment with security restrictions |
| `NotificationHelper` | Low | Consistent notification creation and dispatch |

**Model-Level Logic:**
- **`Attendance` model:** `boot()` method auto-calculates metrics on `saving` event
- **`Task` model:** Timer management (start, pause, auto-stop), progress calculation
- **`PayrollRun` model:** Accounting summary generation, approve workflow
- **`Payslip` model:** Send and mark-as-viewed methods

### 10.3 Validation

| Layer | Method | Example |
|-------|--------|---------|
| **Form Request** | Custom request classes | `FileUploadRequest` for employee documents |
| **Inline Controller** | `$request->validate()` | Most controllers |
| **Livewire** | `$this->validate()` | `TaskManager`, `AttendanceManager` |
| **Model** | Casts + accessors | Date casting, JSON casting |
| **Database** | Migrations with constraints | Unique indexes, foreign keys |

### 10.4 Error Handling

- **Global:** `bootstrap/app.php` configures exception handling
- **419 (Session Expired):** Caught by Axios interceptor → toast + reload
- **403 (Forbidden):** Returned by middleware or policies
- **400 (Bad Request):** Validation errors returned as JSON
- **Failed Jobs:** Recorded in `failed_jobs` table for retry
- **n8n Timeout:** Fire-and-forget with 10s timeout, async callback
- **File Upload:** Rate-limited (50/hr, 100MB/hr) via `MonitorFileUploads`
- **Throttle:** `ThrottleRequests` middleware returns JSON 429 with headers

### 10.5 Background Jobs & Scheduling

All scheduled commands defined in `routes/console.php`:

| Time | Command | Purpose |
|------|---------|---------|
| 01:00 daily | `attendance:auto-checkout` | Auto checkout forgotten users |
| Work end | `attendance:auto-checkout --force` | Close attendance at end of day |
| 01:30 daily | `attendance:calculate-missing` | Calculate from task hours |
| Every 15 min | `tasks:auto-pause-stale-timers` | Pause over-running timers |
| 23:59 daily | `tasks:auto-pause-end-of-day` | End-of-day timer pause |
| 02:00 daily | `ocr:cleanup` | Clean old OCR records |
| 03:00 daily | `calendar:archive-old-events` | Archive past events |

### 10.6 Broadcasting Events

| Event | Channel | Payload |
|-------|---------|---------|
| `AttendanceChanged` | `attendance.{userId}` | `{ attendance_id, user_id, status }` |
| `TaskChanged` | `tasks.{userId}` | `{ task_id, action, title }` |
| `MessageSent` | `chat.{userId}` | `{ message_id, sender_id, preview }` |

---

## 11. Environment & Configuration

### 11.1 Environment Variables

```env
# Application
APP_NAME=Laravel
APP_ENV=local
APP_KEY=base64:...              # Generate via: php artisan key:generate
APP_DEBUG=true                  # Set false in production
APP_URL=http://127.0.0.1:8000   # Your app URL
APP_LOCALE=ar                   # Default language
APP_FALLBACK_LOCALE=en
APP_MAINTENANCE_DRIVER=file

# Security
BCRYPT_ROUNDS=12                # Password hashing rounds

# Database
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=hr_genie
DB_USERNAME=root
DB_PASSWORD=

# Session
SESSION_DRIVER=database         # Or file, redis
SESSION_LIFETIME=120            # Minutes
SESSION_ENCRYPT=false           # Set true in production
SESSION_SECURE_COOKIE=false     # Set true in production (HTTPS)

# Broadcasting (WebSocket)
BROADCAST_CONNECTION=reverb     # Use Laravel Reverb
REVERB_APP_ID=208191
REVERB_APP_KEY=your-key
REVERB_APP_SECRET=your-secret
REVERB_HOST=127.0.0.1
REVERB_PORT=8080
REVERB_SCHEME=http              # Use https in production

# Queue
QUEUE_CONNECTION=database       # Or redis

# Cache
CACHE_STORE=database            # Or redis

# Redis (optional)
REDIS_HOST=127.0.0.1
REDIS_PASSWORD=null
REDIS_PORT=6379

# Mail
MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=your-email@gmail.com
MAIL_PASSWORD=your-app-password
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=your-email@gmail.com
MAIL_FROM_NAME="Corewise"

# AI Services
HR_GENIE_RAG_API_URL=https://your-rag-api.hf.space
HR_GENIE_RAG_API_TOKEN=your-token
HR_GENIE_RAG_API_TIMEOUT=45

# n8n Automation
N8N_WEBHOOK_URL=http://localhost:5678/webhook/ats/apply
N8N_RETURN_URL=http://127.0.0.1:8000/webhook/ats/update-scores
N8N_TIMEOUT=60
N8N_ATTENDANCE_REPORT_WEBHOOK=http://localhost:5678/webhook/attendance/monthly-report
N8N_AUTOMATION_TOKEN=your-token
```

### 11.2 Configuration Files Reference

| File | Key Responsibilities |
|------|---------------------|
| `config/app.php` | App name, environment, debug, URL, timezone (Africa/Cairo), locale settings |
| `config/auth.php` | Authentication guards (web, sanctum), user provider, password reset config |
| `config/sanctum.php` | API token settings, stateful domains, SPA configuration |
| `config/database.php` | MySQL connection, Redis connection, migrations config |
| `config/broadcasting.php` | Broadcasting driver (reverb default), Pusher fallback |
| `config/cache.php` | Cache driver (database default), Redis store |
| `config/queue.php` | Queue driver (database default), failed jobs config |
| `config/session.php` | Session driver (database), lifetime, encryption |
| `config/mail.php` | Mail driver (smtp), SES/Postmark/Log fallbacks |
| `config/filesystems.php` | Local disks (public, private), S3 disk |
| `config/permission.php` | Spatie RBAC: models, table names, cache settings |
| `config/livewire.php` | Livewire component paths, asset URL |
| `config/reverb.php` | WebSocket server: app ID, key, secret, port, host |
| `config/n8n.php` | n8n webhook configuration |
| `config/tasks.php` | Task timer limits, auto-pause settings |
| `config/file_security.php` | File upload security scanning settings |
| `config/services.php` | Socialite providers, RAG API, n8n services config |
| `config/logging.php` | Log channels, levels, Slack integration |

---

## 12. Installation Guide

### 12.1 Requirements

| Requirement | Version |
|-------------|---------|
| PHP | ^8.3 |
| Composer | Latest |
| Node.js | ^20 |
| NPM | Latest |
| MySQL | ^8.0 |
| Redis | Optional (for caching/queues) |
| Web Server | Nginx or Apache |
| SSL | Required for production (HTTPS) |

### 12.2 Local Setup Steps

```bash
# 1. Clone the repository
git clone <repository-url> hr-genie
cd hr-genie

# 2. Install PHP dependencies
composer install

# 3. Install Node dependencies
npm install

# 4. Copy environment file
copy .env.example .env
# Edit .env with your database credentials and other settings

# 5. Generate application key
php artisan key:generate

# 6. Create database
mysql -u root -p -e "CREATE DATABASE hr_genie CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"

# 7. Run migrations and seeders
php artisan migrate --seed

# 8. Create storage link
php artisan storage:link

# 9. Build frontend assets
npm run build

# 10. Start development server
php artisan serve

# 11. (Optional) Start WebSocket server
php artisan reverb:start

# 12. (Optional) Start queue worker
php artisan queue:work
```

### 12.3 Default Credentials

| Role | Email | Password |
|------|-------|----------|
| Admin | `admin@hrgenie.com` | `password` |
| HR | `hr@hrgenie.com` | `password` |
| Employee | Register via `/register` | User-set |

### 12.4 Production Build

```bash
# Build optimized assets
npm run build

# Cache Laravel configurations
php artisan config:cache
php artisan route:cache
php artisan view:cache
php artisan event:cache

# Production environment settings
# .env: APP_ENV=production, APP_DEBUG=false
# .env: SESSION_ENCRYPT=true, SESSION_SECURE_COOKIE=true
```

### 12.5 Services to Run in Production

| Service | Command | Port |
|---------|---------|------|
| PHP-FPM | System service | 9000 |
| Nginx/Apache | System service | 80/443 |
| Queue Worker | `php artisan queue:work --daemon` | — |
| WebSocket (Reverb) | `php artisan reverb:start` | 8080 |
| Scheduler | `* * * * * php artisan schedule:run` | — |
| n8n (optional) | `n8n start` | 5678 |

---

## 13. Deployment Documentation

### 13.1 Railway Deployment

The project includes Railway configuration files:

**`Procfile`:**
```
web: vendor/bin/heroku-php-nginx public/
queue: php artisan queue:work
reverb: php artisan reverb:start
cron: php artisan schedule:work
```

**`nixpacks.toml`:**
```toml
[phases.setup]
nixPkgs = ['...']

[phases.install]
cmds = ['composer install --no-dev', 'npm ci --production']

[phases.build]
cmds = ['npm run build', 'php artisan storage:link']

[deployment]
startCommand = 'php artisan serve --host=0.0.0.0 --port=$PORT'
```

### 13.2 Laravel Cloud

`.env.laravel-cloud.example` provides a template with Laravel Cloud-specific environment variables.

### 13.3 VPS / Traditional Deployment

```bash
# Server requirements
# - PHP 8.3+ (extensions: bcmath, ctype, fileinfo, json, mbstring, openssl, PDO, tokenxml, xml, gd, curl, zip)
# - Composer, Node 20+, Nginx/Apache, MySQL 8.0+, Redis (optional)

# Nginx configuration (public/ directory as web root)
server {
    listen 443 ssl;
    server_name hrgenie.com;
    root /var/www/hr-genie/web/public;

    add_header X-Frame-Options "SAMEORIGIN";
    add_header X-Content-Type-Options "nosniff";

    index index.php;

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location ~ \.php$ {
        fastcgi_pass unix:/var/run/php/php8.3-fpm.sock;
        fastcgi_param SCRIPT_FILENAME $document_root$fastcgi_script_name;
        include fastcgi_params;
    }

    location ~ /\.(?!well-known).* {
        deny all;
    }
}
```

### 13.4 Production Checklist

- [ ] `APP_ENV=production` and `APP_DEBUG=false`
- [ ] `SESSION_ENCRYPT=true`, `SESSION_SECURE_COOKIE=true`
- [ ] Force HTTPS: `URL::forceScheme('https')` in AppServiceProvider
- [ ] Config/route/view/event caching
- [ ] Queue worker running
- [ ] Reverb WebSocket server running (with supervisor/PM2)
- [ ] Cron entry: `* * * * * php artisan schedule:run`
- [ ] SSL certificate configured
- [ ] Database backups configured
- [ ] Monitoring and logging configured
- [ ] File permissions: `storage/`, `bootstrap/cache/` writable

---

## 14. Security Analysis

### 14.1 Security Mechanisms

| Layer | Mechanism | Implementation |
|-------|-----------|----------------|
| **Transport** | HTTPS | Forced in production via `URL::forceScheme('https')` |
| **Authentication** | Bcrypt (12 rounds) | Password hashing via Laravel's `hashed` cast |
| **Session** | Regeneration on login | `session()->regenerate()` after authentication |
| **CSRF** | Token verification | Custom `VerifyCsrfToken` middleware, excludes webhooks |
| **XSS** | Input sanitization | `SanitizeInput` middleware strips HTML tags (except password fields) |
| **SQL Injection** | Eloquent ORM | Parameterized queries via Eloquent |
| **Headers** | Security headers | CSP, HSTS, X-Frame-Options, X-Content-Type-Options, Referrer-Policy, Permissions-Policy |
| **Rate Limiting** | Throttle requests | Custom `ThrottleRequests` middleware, 60/min on chatbot, 50/hr on uploads |
| **File Upload** | Security scanning | `FileSecurityService` validates content type, sanitizes filenames |
| **API Auth** | Sanctum tokens | Bearer token authentication for mobile app |
| **Multi-tenant** | Company isolation | All queries scoped by `company_id` |
| **Role-based** | Spatie RBAC | 5 roles with granular permissions |
| **Hidden Portal** | Security by obscurity | HR/Admin login at `/secure-admin-portal-2026-hrgenie` |
| **Soft Delete** | Data retention | Critical records use `SoftDeletes` trait |
| **Audit Trail** | Action logging | `EmployeeDocumentLog` captures before/after values |

### 14.2 Vulnerabilities Handled

| Vulnerability | Mitigation |
|---------------|-----------|
| **XSS (Cross-Site Scripting)** | `SanitizeInput` strips all HTML from request input; Content Security Policy headers |
| **CSRF (Cross-Site Request Forgery)** | Token verification on all state-changing requests (except webhooks) |
| **SQL Injection** | Eloquent ORM parameterized queries |
| **Session Fixation** | Session ID regenerated after login |
| **Session Hijacking** | Optional session encryption, HTTP-only cookies, secure flag in production |
| **Clickjacking** | `X-Frame-Options: SAMEORIGIN` header |
| **MIME Sniffing** | `X-Content-Type-Options: nosniff` header |
| **HSTS** | `Strict-Transport-Security` header in production |
| **Brute Force** | Rate limiting middleware |
| **File Upload Abuse** | Size limits (10MB), MIME validation, filename sanitization, rate limiting |
| **Privilege Escalation** | Role-based middleware, company-scoped queries |
| **API Token Theft** | Sanctum token authentication, HTTPS enforcement |
| **OTP Replay** | OTPs are single-use with expiry |
| **Cross-Company Data Access** | Every query filtered by `company_id` |

### 14.3 Security Headers Applied (SecurityHeaders Middleware)

```
Content-Security-Policy: default-src 'self'; script-src 'self' 'unsafe-inline' https://cdnjs.cloudflare.com; 
    style-src 'self' 'unsafe-inline' https://fonts.bunny.net https://cdnjs.cloudflare.com; 
    font-src 'self' https://fonts.bunny.net https://cdnjs.cloudflare.com; 
    img-src 'self' data: https://ui-avatars.com https://cdnjs.cloudflare.com; 
    connect-src 'self' ws://127.0.0.1:8080 wss://*;
Strict-Transport-Security: max-age=31536000; includeSubDomains
X-Frame-Options: SAMEORIGIN
X-Content-Type-Options: nosniff
Referrer-Policy: strict-origin-when-cross-origin
Permissions-Policy: geolocation=(), microphone=(), camera=()
Cache-Control: no-cache, private (for authenticated pages)
```

---

## 15. Performance Analysis

### 15.1 Current Optimizations

| Area | Optimization | Implementation |
|------|-------------|----------------|
| **Frontend** | Vite bundling | CSS/JS minification and versioning |
| **Frontend** | Lazy Livewire | Components load on demand |
| **Database** | Eloquent eager loading | `with()` on all relationship queries in controllers |
| **Database** | Indexes | Composite indexes on frequent query patterns |
| **Database** | Pagination | All list endpoints use pagination (15-20 per page) |
| **Caching** | Response cache | `CacheResponse` middleware with ETag |
| **Caching** | Config cache | `php artisan config:cache` in production |
| **Caching** | Route cache | `php artisan route:cache` in production |
| **Caching** | View cache | `php artisan view:cache` in production |
| **Queue** | Async processing | Queue worker for background jobs |
| **Broadcasting** | Reverb WebSocket | Real-time updates without polling |

### 15.2 Optimization Opportunities

| Issue | Impact | Suggested Fix |
|-------|--------|---------------|
| No Redis for cache/queue | Medium | Switch `CACHE_STORE` and `QUEUE_CONNECTION` to Redis |
| No database read replicas | Low | Implement read/write splitting in `config/database.php` |
| Eager loading gaps | Low | Audit all queries for N+1 issues (some views may load relations lazily) |
| No model caching | Medium | Cache frequently-accessed data (settings, tax rules) in Redis |
| No query result caching | Low | Cache dashboard aggregation results |
| No CDN for static assets | Medium | Move images, fonts, and built assets to CDN |
| Livewire full-page rendering | Medium | Use `#[Lazy]` attribute for non-critical Livewire components |
| Payroll calculation CPU | Low | Consider queueing payroll processing for large companies |
| No database partitioning | Low | Partition `attendances` and `chat_messages` by date for large datasets |
| n8n synchronous calls | Medium | Make AI analysis fully async with queue jobs |

### 15.3 Scalability Considerations

- **Horizontal scaling:** Stateless Laravel (session in database/Redis) allows multiple app servers
- **WebSocket scaling:** Laravel Reverb supports Redis-based horizontal scaling
- **Database scaling:** Read replicas for reporting queries
- **Queue scaling:** Multiple queue workers can be added
- **File storage:** Currently local disk; S3-compatible storage for distributed deployments
- **n8n scaling:** n8n can be deployed as a separate scalable service

---

## 16. Known Issues & Improvements

### 16.1 Current Limitations

| Issue | Module | Description |
|-------|--------|-------------|
| Attendance geofencing disabled | Attendance | GPS-based geofence enforcement is commented out (`enforce_geofence` check commented) |
| n8n synchronous timeout | ATS | AI analysis uses fire-and-forget with 10s timeout; no retry mechanism |
| No email notification on payslip send | Payroll | Payslips are marked as "sent" but no actual email is dispatched |
| No leave balance auto-reset | Attendance | Annual leave balances must be manually managed |
| Chat attachment disk resolution | Chat | Falls back through multiple disks (private → local → public) indicates inconsistent storage |
| No rate limiting on webhooks | ATS | `/webhook/ats/*` endpoints have no rate limiting |
| Soft delete on chat messages | Chat | Multi-level soft delete is complex; may lead to orphaned records |
| No file type restriction for code execution | File Manager | Code execution is only sandboxed by environment check (local only) |
| No search functionality for chat | Chat | Cannot search message history |
| No bulk operations for documents | Documents | Cannot approve/reject multiple documents at once |
| Hardcoded weekend days | Attendance | Friday/Saturday weekend is hardcoded for Egypt |
| No reporting dashboard | Reports | Basic report views with limited customization |

### 16.2 Technical Debt

| Area | Debt | Priority |
|------|------|----------|
| `ensureRegularAttendanceAccess()` | No-op method in AttendanceController | Low |
| Inline styles in Blade views | Some views have hardcoded Tailwind classes rather than extracted components | Medium |
| Dual view merging in EmployeeDocumentController | Merges two model collections with manual pagination | Medium |
| Hardcoded Egypt weekend | Attendance calculations assume Fri/Sat weekend | Medium |
| Config duplication | Some settings in both DB (`attendance_settings`) and config files | Low |
| Test coverage gaps | Only 23 tests for a complex system; no payroll calculation tests | High |
| `redirectAdminToAttendanceManagement()` | Method that always returns null (unimplemented) | Low |

### 16.3 Suggested Improvements

| Improvement | Effort | Impact |
|-------------|--------|--------|
| Implement Redis for cache and queues | 1 day | High |
| Add comprehensive test coverage for payroll, ATS, attendance | 3-5 days | High |
| Implement email notification for payslip distribution | 1 day | Medium |
| Add employee self-service leave balance carryover | 2 days | Medium |
| Implement geofence enforcement with configurable radius | 2 days | Medium |
| Add n8n retry mechanism with exponential backoff | 1 day | High |
| Implement chat message search | 3 days | Medium |
| Add bulk document operations | 2 days | Medium |
| Build customizable reporting dashboard with charts | 5 days | High |
| Implement database read replicas | 1 day | Medium |
| Add CDN for static assets | 1 day | Low |
| Extract repeated UI patterns into Blade components | 3 days | Medium |
| Add WebSocket reconnection with exponential backoff | 1 day | Medium |
| Implement activity log for all models (not just documents) | 3 days | Medium |
| Add batch payroll processing with progress tracking | 3 days | Medium |

---

## 17. Developer Notes

### 17.1 Important Logic Notes

**Attendance Auto-Calculation:**
The `Attendance` model's `boot()` method registers a `saving` event that automatically calls `calculateAttendanceMetrics()`. This means any save operation on an attendance record triggers:
- Total hours calculation (from check-in/check-out diff)
- Late/early/overtime evaluation (compared to work schedule)
- Status assignment (present/late/absent/partial/half_day/full_day)
- Boolean flags (is_absent, is_late, is_early_leave, has_overtime)

```php
// app/Models/Attendance.php
protected static function boot(): void
{
    parent::boot();
    static::saving(function (self $attendance) {
        $attendance->calculateAttendanceMetrics();
    });
}
```

**Payroll Processing Flow:**
The payroll engine (`PayrollController@processCalculation`) is the most complex business logic. It:
1. Creates a `PayrollRun` with `draft` status
2. Iterates all eligible employees (same company, active salary)
3. For each employee: computes attendance stats, overtime, financial transactions
4. Applies progressive tax brackets from `CountryTaxRule`
5. Applies social insurance with country-specific caps
6. Creates `Payslip` with JSON breakdown of allowances and deductions
7. Marks processed records to prevent double-counting

**Warning:** Deleting a payroll run resets `payroll_run_id` on overtime and transaction records, making them available for reprocessing.

**Soft Delete Strategy:**
Three different soft delete patterns are used across the system:
1. **Laravel SoftDeletes:** `EmployeeOnboarding`, `DisciplinaryAction`, `Asset` — standard `deleted_at` column
2. **Chat Multi-Level:** Three nullable datetime columns (`deleted_by_sender_at`, `deleted_by_receiver_at`, `deleted_for_everyone_at`)
3. **Document Access Revocation:** Physical deletion from `document_access` pivot table

**Company Scoping Pattern:**
All multi-tenant queries follow this pattern:
```php
$user = Auth::user();
$companyId = $user->company_id;

// Direct company_id query
$employees = User::where('company_id', $companyId)->get();

// Through relationship
$attendance = Attendance::whereHas('user', fn($q) => 
    $q->where('company_id', $companyId)
)->get();

// Helper method in controllers
$data = Model::where('company_id', auth()->user()->company_id)->get();
```

### 17.2 Best Practices Used

| Practice | Implementation |
|----------|---------------|
| **PSR-4 Autoloading** | Standard Laravel namespace convention |
| **Single Responsibility** | Controllers handle HTTP concerns; Models handle data; Services handle logic |
| **Eager Loading** | `with()` on all relationship queries to prevent N+1 |
| **Mass Assignment Protection** | `$fillable` defined on all models |
| **Query Scoping** | Reusable scopes on models (`scopeToday()`, `scopeForUser()`, etc.) |
| **Type Safety** | PHP 8.3 type hints on all methods |
| **DTO via Casts** | JSON casting for complex data (allowances_breakdown, skills, tags) |
| **Session Isolation** | Separate session types prevent cross-role access |
| **Environment Separation** | Separate .env files for local, cloud, railway |
| **i18n Ready** | All UI strings use `__()` helper with ar/en/fr translations |

### 17.3 Warnings for Future Developers

1. **Do not remove the Echo mock** in `dashboard.blade.php` (lines 10-91). It prevents Livewire errors when WebSocket connection is delayed.

2. **Attendance auto-calculation** happens on every save. If you update an attendance record programmatically without `check_in_time` or `check_out_time`, set them to null explicitly to avoid calculation errors.

3. **Payroll deletion** resets processed records. Always check `status !== 'approved'` before deleting a payroll run.

4. **Chat soft delete** has three layers. When querying messages, always use the `visibleTo()` scope to filter deleted messages.

5. **Company join codes** must be unique. The `generateJoinCode()` method handles this, but if you manually set a code, ensure uniqueness.

6. **Session middleware order matters.** Always apply `employee.session`, `hr.session`, or `admin.session` before role-specific middleware.

7. **File storage paths** are inconsistent: some use `public` disk, some use `private` disk. The `resolveAttachmentDisk()` method in ChatController handles fallback, but new features should explicitly define storage disk.

8. **RTL/LTR handling** is done via HTML `dir` attribute. New Blade components must respect `$app->getLocale() === 'ar'` for layout direction.

9. **n8n webhooks** have no authentication. The `updateScores` endpoint accepts data from any source. Consider adding a webhook secret/token verification.

10. **The `checkIn()` method** uses `updateOrCreate()` with composite key `[user_id, date]`. This means if you call check-in twice on the same day, it updates the existing record rather than creating a duplicate.

---

## 18. Architecture Diagrams

### 18.1 System Component Diagram

```
┌─────────────────────────────────────────────────────────────────────────────┐
│                           COREWISE SYSTEM                                     │
│                                                                               │
│  ┌──────────────────────────────────────────────────────────────────────┐    │
│  │                        PRESENTATION LAYER                             │    │
│  │                                                                        │    │
│  │  ┌──────────┐  ┌──────────┐  ┌──────────┐  ┌─────────────────────┐   │    │
│  │  │  Blade   │  │ Livewire │  │Alpine.js │  │   Tailwind CSS 3    │   │    │
│  │  │ Templates│  │Components│  │Interact. │  │   (RTL Support)     │   │    │
│  │  └──────────┘  └──────────┘  └──────────┘  └─────────────────────┘   │    │
│  │                                                                        │    │
│  │  ┌──────────────────────────────────────────────────────────────────┐  │    │
│  │  │              LARAVEL ECHO (WebSocket Client)                      │  │    │
│  │  └──────────────────────────────────────────────────────────────────┘  │    │
│  └──────────────────────────────────────────────────────────────────────┘    │
│                                    │                                          │
│  ┌──────────────────────────────────────────────────────────────────────┐    │
│  │                      APPLICATION LAYER                                │    │
│  │                                                                        │    │
│  │  ┌─────────────────┐  ┌─────────────────┐  ┌──────────────────────┐   │    │
│  │  │  Controllers    │  │   Middleware     │  │  Form Requests       │   │    │
│  │  │  (32 files)     │  │   (14 files)     │  │  (Validation)        │   │    │
│  │  └─────────────────┘  └─────────────────┘  └──────────────────────┘   │    │
│  │                                                                        │    │
│  │  ┌─────────────────┐  ┌─────────────────┐  ┌──────────────────────┐   │    │
│  │  │  Livewire       │  │  Services        │  │  Policies            │   │    │
│  │  │  (13 comp.)     │  │  (3 files)       │  │  (AssetPolicy)       │   │    │
│  │  └─────────────────┘  └─────────────────┘  └──────────────────────┘   │    │
│  │                                                                        │    │
│  │  ┌──────────────────────────────────────────────────────────────────┐  │    │
│  │  │              CONSOLE COMMANDS (16 Artisan commands)               │  │    │
│  │  └──────────────────────────────────────────────────────────────────┘  │    │
│  └──────────────────────────────────────────────────────────────────────┘    │
│                                    │                                          │
│  ┌──────────────────────────────────────────────────────────────────────┐    │
│  │                      DATA LAYER                                       │    │
│  │                                                                        │    │
│  │  ┌─────────────────┐  ┌─────────────────┐  ┌──────────────────────┐   │    │
│  │  │  Models (51)    │  │  Eloquent ORM   │  │  Relationships       │   │    │
│  │  │  w/ Scopes      │  │  (Auto-calc)    │  │  (87+ relations)     │   │    │
│  │  └─────────────────┘  └─────────────────┘  └──────────────────────┘   │    │
│  │                                                                        │    │
│  │  ┌─────────────────┐  ┌─────────────────┐  ┌──────────────────────┐   │    │
│  │  │  MySQL          │  │  Redis (opt)    │  │  File Storage         │   │    │
│  │  │  hr_genie DB    │  │  Cache/Queue    │  │  public + private     │   │    │
│  │  └─────────────────┘  └─────────────────┘  └──────────────────────┘   │    │
│  └──────────────────────────────────────────────────────────────────────┘    │
│                                    │                                          │
│  ┌──────────────────────────────────────────────────────────────────────┐    │
│  │                     EXTERNAL INTEGRATIONS                              │    │
│  │                                                                        │    │
│  │  ┌──────────────┐  ┌──────────────┐  ┌──────────────┐  ┌──────────┐  │    │
│  │  │    n8n       │  │  Hugging Face│  │  SMTP Mail   │  │ Socialite│  │    │
│  │  │  Workflows   │  │  RAG Chatbot │  │  (Gmail/SES) │  │  OAuth   │  │    │
│  │  └──────────────┘  └──────────────┘  └──────────────┘  └──────────┘  │    │
│  │                                                                        │    │
│  │  ┌──────────────────────────────────────────────────────────────────┐  │    │
│  │  │              LARAVEL REVERB (WebSocket Server)                    │  │    │
│  │  └──────────────────────────────────────────────────────────────────┘  │    │
│  └──────────────────────────────────────────────────────────────────────┘    │
└─────────────────────────────────────────────────────────────────────────────┘
```

### 18.2 Database Relationship Diagram (Mermaid)

```mermaid
erDiagram
    COMPANIES ||--o{ USERS : "has many"
    USERS ||--o| USERS : "managed by (manager_id)"
    USERS ||--o{ ATTENDANCES : "has many"
    USERS ||--o{ LEAVE_REQUESTS : "has many"
    USERS ||--o| LEAVE_BALANCES : "has one"
    USERS ||--o{ TASKS : "assigned to"
    USERS ||--o{ TASKS : "assigned by"
    USERS ||--o{ TASK_TIME_LOGS : "has many"
    USERS ||--o{ DOCUMENTS : "owns"
    USERS ||--o{ EMPLOYEE_DOCUMENTS : "subject of"
    USERS ||--o{ CHAT_MESSAGES : "sends"
    USERS ||--o{ CHAT_MESSAGES : "receives"
    USERS ||--o{ PAYSLIPS : "has many"
    USERS ||--o| EMPLOYEE_SALARIES : "has active"
    USERS ||--o{ EMPLOYEE_SALARIES : "has history"
    USERS ||--o{ FINANCIAL_TRANSACTIONS : "has many"
    USERS ||--o{ OVERTIME_RECORDS : "has many"
    USERS ||--o{ CALENDAR_EVENTS : "creates"
    USERS }o--o{ CALENDAR_EVENTS : "attends"
    USERS ||--o{ NOTIFICATIONS : "receives"
    USERS ||--o{ EMPLOYEE_ONBOARDINGS : "subject of"
    USERS ||--o{ DISCIPLINARY_ACTIONS : "subject of"
    USERS ||--o{ HR_LETTERS : "subject of"
    USERS ||--o{ ASSETS : "assigned to"
    
    ATTENDANCES }o--|| WORK_LOCATIONS : "located at"
    
    TASKS ||--o{ SUBTASKS : "has many"
    TASKS ||--o{ TASK_COMMENTS : "has many"
    TASKS ||--o{ TASK_ATTACHMENTS : "has many"
    TASKS ||--o{ TIME_EXTENSION_REQUESTS : "has many"
    
    DOCUMENTS }o--|| DOCUMENT_FOLDERS : "in folder"
    DOCUMENTS ||--o{ DOCUMENT_LOGS : "has audit"
    DOCUMENTS ||--o{ DOCUMENT_ACCESS : "has permissions"
    
    EMPLOYEE_DOCUMENTS ||--o{ EMPLOYEE_DOCUMENT_ACCESS : "has permissions"
    EMPLOYEE_DOCUMENTS ||--o{ EMPLOYEE_DOCUMENT_LOGS : "has audit"
    
    PAYROLL_RUNS ||--o{ PAYSLIPS : "contains"
    PAYROLL_RUNS ||--o{ FINANCIAL_TRANSACTIONS : "includes"
    PAYROLL_RUNS ||--o{ OVERTIME_RECORDS : "includes"
    
    PAYSLIPS }o--|| EMPLOYEE_SALARIES : "based on"
    
    SALARY_TEMPLATES ||--o{ SALARY_ALLOWANCES : "has many"
    SALARY_TEMPLATES ||--o{ SALARY_DEDUCTIONS : "has many"
    SALARY_TEMPLATES ||--o{ EMPLOYEE_SALARIES : "used by"
    
    EMPLOYEE_SALARIES ||--o{ EMPLOYEE_ALLOWANCES : "has many"
    EMPLOYEE_SALARIES ||--o{ EMPLOYEE_DEDUCTIONS : "has many"
    
    COMPANIES ||--o{ APPLICANTS : "receives"
    COMPANIES ||--o{ N8N_JOBS : "has jobs"
    
    N8N_JOBS ||--o{ N8N_APPLICATIONS : "has applications"
    N8N_CANDIDATES ||--o{ N8N_APPLICATIONS : "applies to"
    N8N_APPLICATIONS ||--o{ N8N_ATS_EVALUATIONS : "evaluated by"
    
    COMPANIES ||--o{ ASSETS : "owns"
    ASSETS ||--o{ ASSET_ASSIGNMENTS : "has history"
    
    ONBOARDING_TEMPLATES ||--o{ ONBOARDING_TEMPLATE_ITEMS : "has items"
    ONBOARDING_TEMPLATES ||--o{ EMPLOYEE_ONBOARDINGS : "assigned to"
    EMPLOYEE_ONBOARDINGS ||--o{ EMPLOYEE_ONBOARDING_TASKS : "has tasks"
```

### 18.3 Attendance Check-In/Out Flow

```
┌─────────┐     ┌──────────┐     ┌──────────┐     ┌─────────┐     ┌──────────┐
│ Employee │     │ Livewire │     │  HTTP    │     │   DB    │     │  Reverb  │
│  Browser │     │Component │     │Controller│     │(MySQL)  │     │WebSocket │
└────┬─────┘     └────┬─────┘     └────┬─────┘     └────┬────┘     └────┬─────┘
     │                 │                │                │               │
     │ Click "Check In"│                │                │               │
     │────────────────▶│                │                │               │
     │                 │                │                │               │
     │           ┌─────┴──────┐         │                │               │
     │           │ Check GPS  │         │                │               │
     │           │ permission │         │                │               │
     │           └─────┬──────┘         │                │               │
     │                 │                │                │               │
     │            ┌────▼────┐           │                │               │
     │            │ Send req│           │                │               │
     │            │ to server           │                │               │
     │            └────┬────┘           │                │               │
     │                 │                │                │               │
     │                 │  POST check-in │                │               │
     │                 │───────────────▶│                │               │
     │                 │                │                │               │
     │                 │          ┌─────┴──────┐         │               │
     │                 │          │ Duplicate? │         │               │
     │                 │          │ Already in?│         │               │
     │                 │          └─────┬──────┘         │               │
     │                 │                │ no             │               │
     │                 │          ┌─────▼──────┐         │               │
     │                 │          │ Find nearest│        │               │
     │                 │          │ work loc.  │         │               │
     │                 │          └─────┬──────┘         │               │
     │                 │                │                │               │
     │                 │          ┌─────▼──────┐         │               │
     │                 │          │ Create/     │         │               │
     │                 │          │ Update      │         │               │
     │                 │          │ Attendance  │         │               │
     │                 │          └─────┬──────┘         │               │
     │                 │                │                │               │
     │                 │                │   INSERT INTO  │               │
     │                 │                │   attendances  │               │
     │                 │                │───────────────▶│               │
     │                 │                │                │               │
     │                 │                │          ┌─────┴──────┐        │
     │                 │                │          │ Auto-calc  │        │
     │                 │                │          │ metrics    │        │
     │                 │                │          │ (on saving)│        │
     │                 │                │          └─────┬──────┘        │
     │                 │                │                │               │
     │                 │                │  Response JSON │               │
     │                 │                │◀───────────────│               │
     │                 │                │                │               │
     │                 │          ┌─────┴──────┐         │               │
     │                 │          │ Broadcast  │         │               │
     │                 │          │ Attend-    │         │               │
     │                 │          │ anceChanged│         │               │
     │                 │          └─────┬──────┘         │               │
     │                 │                │                │               │
     │                 │                │   Event Fired   │               │
     │                 │                │────────────────────────────────▶│
     │                 │                │                │               │
     │     Update UI   │                │                │               │
     │◀────────────────│                │                │               │
     │                 │                │                │               │
     │  Show "Checked  │                │                │               │
     │  in at 9:00 AM" │                │                │               │
     │                 │                │                │               │
```

### 18.4 Component Hierarchy (TaskManager Livewire)

```
TaskManager (Livewire Component)
│
├── Properties (30+)
│   ├── taskId, selectedTaskId
│   ├── title, description, priority, status
│   ├── assigned_to, estimated_hours
│   ├── subtasks (array), search
│   ├── showModal, showTaskPanel, showDeleteConfirm
│   ├── timer_running, timer_display
│   └── tab (active/inactive)
│
├── Event Listeners
│   ├── timerStarted
│   ├── refreshTasks
│   └── taskUpdated
│
├── Methods
│   ├── mount()              → restore session preferences
│   ├── render()             → query builder + filters
│   │
│   ├── CRUD
│   │   ├── quickCreateTask()
│   │   ├── createTask()
│   │   ├── openEditModal() / updateTask()
│   │   ├── confirmDeleteTask() / deleteTask()
│   │   └── toggleComplete()
│   │
│   ├── Timer
│   │   ├── startTimer()
│   │   ├── pauseTimer()
│   │   ├── pauseTaskById()
│   │   └── updateTimerDisplay() [polling]
│   │
│   ├── Subtasks
│   │   ├── addSubtask()
│   │   ├── toggleSubtask()
│   │   └── deleteSubtask()
│   │
│   ├── Extensions
│   │   ├── requestTimeExtension()
│   │   ├── approveExtensionRequest()
│   │   └── rejectExtensionRequest()
│   │
│   └── View
│       ├── setScope() / setFilter()
│       ├── toggleViewMode()
│       ├── openTask() / closeTaskModal()
│       ├── moveTaskToStatus() [drag & drop]
│       └── reorderTasks()
│
├── Blade View
│   ├── List View (tasks list)
│   ├── Board View (Kanban columns by status)
│   ├── Grouped View (by status/priority/due_date)
│   ├── Task Modal (details + subtasks)
│   ├── Task Panel (right slide-out)
│   ├── Timer Controls
│   ├── Extension Request Form
│   └── Sidebar Stats
│
└── Broadcasting
    └── Echo.private('tasks.{userId}')
        └── .listen('TaskChanged', ...) → refreshTasks()
```

---

## 19. README

The generated `README.md` will be written as a separate file alongside this documentation. See [README.md](./README.md) in the project root.

---

## 20. Final Summary

### 20.1 Full Project Evaluation

| Criterion | Rating | Notes |
|-----------|--------|-------|
| **Architecture** | 9/10 | Clean MVC with service layer; role-based session isolation is well-designed |
| **Code Quality** | 8/10 | Consistent Laravel conventions; some inline styles and dead code methods |
| **Feature Completeness** | 9/10 | 22+ features across all major HR domains |
| **Database Design** | 9/10 | Well-normalized with proper indexes, foreign keys, and relationships |
| **Security** | 8/10 | Strong foundation; webhook authentication and geofencing need attention |
| **Testing** | 4/10 | Only 23 tests for a complex system; critical payroll/ATS logic untested |
| **Performance** | 7/10 | Good foundation; Redis adoption and query optimization would improve |
| **Documentation** | 9/10 | Extensive docs in both Arabic and English; 39 documentation files |
| **Localization** | 9/10 | Full Arabic/English/French support; RTL layout handling |
| **Maintainability** | 8/10 | Clean structure; some technical debt in dead code and duplicate styling |

### 20.2 Architecture Quality Assessment

**Strengths:**
- Clean separation of concerns (MVC + Service Layer)
- Well-designed role-based session isolation
- Comprehensive multi-tenant data isolation via company_id
- Strong real-time integration via Laravel Reverb
- Flexible multi-country payroll with extensible tax rules
- Excellent localization support with RTL handling

**Weaknesses:**
- No formal API versioning strategy
- No event-driven architecture for cross-module communication (uses direct method calls)
- Chat multi-level soft delete is overly complex
- Some controllers have too many responsibilities (e.g., PayrollController)

### 20.3 Code Quality Observations

**Well-Implemented:**
- Models with proper casts, fillable fields, and named scopes
- Controllers with consistent validation patterns
- Livewire components with clean separation of concerns
- Middleware pipeline with clear role-based isolation
- Service layer for complex operations (FileSecurity, CodeExecution)

**Areas for Improvement:**
- Dead code: `ensureRegularAttendanceAccess()`, `redirectAdminToAttendanceManagement()` are no-ops
- Inline Blade CSS: Some views mix Tailwind classes without extracted components
- Dual model merging in EmployeeDocumentController for unified view
- Payroll controller is very large (should be split into multiple controllers/services)

### 20.4 Scalability Assessment

| Aspect | Current | Potential |
|--------|---------|-----------|
| **Users** | 1,000s (single DB) | 100,000s (with read replicas, Redis) |
| **Companies** | 100s (single DB) | 10,000s (with sharding) |
| **Attendance Records** | 100K/month | 10M/month (with partitioning) |
| **Chat Messages** | 10K/day | 1M/day (with Redis/NoSQL) |
| **Payroll Runs** | 100/month | 10,000/month (with queue workers) |
| **Concurrent Users** | 100 (single server) | 10,000 (with horizontal scaling) |

### 20.5 Maintainability Assessment

**Maintainable Aspects:**
- Well-structured Laravel project layout
- Clear naming conventions
- Comprehensive documentation (39 files)
- Translation files separated by module
- Migration files with clear timestamps

**Challenges:**
- Large controllers (PayrollController ≈ 800+ lines)
- Dual view system (merged Document/EmployeeDocument collections)
- Complex Blade views with inline JavaScript
- No TypeScript or CSS modules for frontend code organization

### 20.6 Final Verdict

Corewise is a **production-ready, comprehensive company management platform** with exceptional feature breadth. The architecture follows modern Laravel best practices with clean separation of concerns, robust security, and excellent localization. The system's multi-company, multi-country, and multi-language capabilities make it uniquely suited for the MENA region market.

The primary areas requiring attention are:
1. **Test coverage** — Critical payroll and ATS logic needs automated tests
2. **Redis adoption** — Would significantly improve performance
3. **Webhook authentication** — n8n endpoints should be secured
4. **Controller refactoring** — Payroll controller should be split
5. **Chat system** — Multi-level soft delete could be simplified

Overall, Corewise represents a sophisticated, well-architected enterprise application that successfully addresses the full spectrum of company management needs with modern technology and thoughtful design.
