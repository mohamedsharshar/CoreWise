<p align="center">
  <img src="https://ui-avatars.com/api/?name=Corewise&background=00838f&color=fff&size=200" alt="Corewise Logo" width="200">
</p>

<h1 align="center">Corewise — نظام إدارة الشركات</h1>

<p align="center">
  <strong>Comprehensive Company Management System for the MENA Region</strong>
  <br>
  Multi-Company · Multi-Country Payroll · Multi-Language · AI-Powered
</p>

<p align="center">
  <img src="https://img.shields.io/badge/PHP-8.3-777BB4?style=flat-square&logo=php" alt="PHP 8.3">
  <img src="https://img.shields.io/badge/Laravel-12-FF2D20?style=flat-square&logo=laravel" alt="Laravel 12">
  <img src="https://img.shields.io/badge/Livewire-4.1-FB70A9?style=flat-square&logo=livewire" alt="Livewire 4.1">
  <img src="https://img.shields.io/badge/Tailwind_CSS-3-06B6D4?style=flat-square&logo=tailwind-css" alt="Tailwind CSS 3">
  <img src="https://img.shields.io/badge/MySQL-8-4479A1?style=flat-square&logo=mysql" alt="MySQL 8">
  <img src="https://img.shields.io/badge/License-MIT-green?style=flat-square" alt="MIT License">
</p>

<hr>

## 📋 Overview

**Corewise** is an end-to-end company management system designed for organizations in the Middle East and North Africa (MENA) region. It digitizes and automates every aspect of business operations — from recruitment and attendance tracking to multi-country payroll and employee self-service — in a single, unified platform.

### ✨ Key Capabilities

| Capability                      | Description                                                                      |
| ------------------------------- | -------------------------------------------------------------------------------- |
| **Multi-Company**         | Tenant-isolated architecture with unique join codes                              |
| **Multi-Country Payroll** | Tax-compliant payroll for Egypt, Saudi Arabia, UAE, Kuwait, Qatar, Bahrain, Oman |
| **AI-Powered ATS**        | Automated resume scoring via n8n AI workflows                                    |
| **Real-Time Everything**  | Live chat, instant notifications, live attendance updates                        |
| **GPS Attendance**        | Geo-fenced check-in/out with automatic calculations                              |
| **Multi-Language**        | Arabic (RTL), English, French — full interface translation                      |
| **Document Management**   | Versioned documents with access control and audit trails                         |

---

## 🚀 Features

### Core HR Modules

- **📊 Dashboard** — Role-specific dashboards for employees, HR managers, and administrators
- **⏱️ Attendance** — GPS check-in/out, late/absent/overtime auto-calculation, leave management
- **💰 Payroll** — Salary templates, multi-country tax, social insurance, detailed payslips (PDF)
- **📄 Documents** — Personal docs + HR-managed employee docs with approval workflow
- **✅ Tasks** — Assignment, priorities, timer tracking, subtasks, time extensions, Kanban board
- **💬 Chat** — Real-time 1-on-1 messaging, file attachments, voice notes, message forwarding
- **📅 Calendar** — Company events with attendees and meeting links
- **🔔 Notifications** — In-app notification system

### Recruitment & Talent

- **🎯 ATS (Applicant Tracking System)** — Full recruitment pipeline with AI resume scoring
- **🤖 n8n Automation** — AI-powered resume analysis, automated scoring, attendance insights
- **🌐 Public Careers** — Public job listings with online application forms

### HR Administration

- **👤 Employee Onboarding** — Customizable templates with checklist tasks
- **⚖️ Disciplinary Actions** — Progressive discipline: verbal warning → termination
- **📝 HR Letters** — Auto-generated official letters (employment, salary, experience) as PDF
- **💻 Asset Management** — Track company assets with assignment history
- **🔍 OCR Processing** — Text extraction from images and PDFs
- **🤖 AI Chatbot** — RAG-powered HR assistant

### Additional

- **🗂️ File Manager** — Hierarchical folders, in-browser code editor, sharing with permissions
- **🌍 Marketing Pages** — SEO-optimized public pages: solutions, resources, company info, markets
- **📱 Mobile API** — RESTful Sanctum API for mobile app integration
- **🔐 Hidden Admin Portal** — Separate secure login URL for HR/Admin

---

## 🛠️ Tech Stack

### Backend

| Technology                               | Purpose                |
| ---------------------------------------- | ---------------------- |
| **PHP 8.3** + **Laravel 12** | MVC framework          |
| **Livewire 4.1**                   | Reactive UI components |
| **Laravel Reverb**                 | WebSocket real-time    |
| **Laravel Sanctum**                | API token auth         |
| **Spatie Permission**              | RBAC (5 roles)         |
| **barryvdh/laravel-dompdf**        | PDF generation         |
| **smalot/pdfparser**               | PDF text extraction    |

### Frontend

| Technology                                | Purpose                   |
| ----------------------------------------- | ------------------------- |
| **Blade**                           | Server-side templating    |
| **Tailwind CSS 3**                  | Utility-first CSS         |
| **Alpine.js**                       | Client-side interactivity |
| **Laravel Echo** + **Pusher** | WebSocket client          |
| **Vite 7**                          | Asset bundling            |

### Infrastructure

| Technology                                  | Purpose                   |
| ------------------------------------------- | ------------------------- |
| **MySQL 8**                           | Database (60+ tables)     |
| **Redis**                             | Cache & queues (optional) |
| **n8n**                               | AI workflow automation    |
| **Railway** / **Laravel Cloud** | Deployment                |

---

## 📁 Project Structure

```
├── app/
│   ├── Console/Commands/          # 16 Artisan commands
│   ├── Http/
│   │   ├── Controllers/           # 32 controllers
│   │   ├── Middleware/            # 14 custom middleware
│   │   └── Requests/             # Form request validation
│   ├── Livewire/                  # 13 Livewire components
│   ├── Models/                    # 51 Eloquent models
│   ├── Policies/                 # Authorization policies
│   ├── Services/                 # Business logic services
│   └── Helpers/                  # Utility helpers
├── config/                        # 18 configuration files
├── database/
│   ├── migrations/                # 67 migration files
│   └── seeders/                   # 13 seeders
├── resources/
│   ├── views/                     # 29 Blade view directories
│   ├── css/                       # Tailwind stylesheets
│   └── js/                        # JavaScript entry points
├── routes/
│   ├── web.php                    # 100+ web routes
│   ├── api.php                    # 16 API endpoints
│   ├── auth.php                   # 25 auth routes
│   ├── channels.php               # 5 broadcasting channels
│   └── console.php                # 7 scheduled tasks
├── lang/                          # ar / en / fr translations
├── n8n/                           # 8 n8n workflow JSONs
├── ai/                            # ML notebooks + OCR + RAG
└── docs/                          # 39 documentation files
```

---

## 🏗️ Architecture

```
Browser ─► Blade/Livewire ─► Controllers ─► Services ─► Models ─► MySQL
    │                              │
    └── Echo ── Reverb ────────────┤
                                   │
                            n8n ───┘── Hugging Face RAG
```

**Key architectural decisions:**

- **Monolithic MVC** with Livewire reactive components (no SPA)
- **Three-tier session isolation:** Employee / HR / Admin dashboards via middleware
- **Company-scoped multi-tenancy** — all queries filtered by `company_id`
- **Event-driven real-time** via Laravel Reverb broadcasting
- **Fire-and-forget AI** — n8n processes asynchronously with callback webhooks

---

## 🔐 Authentication

Three authentication tiers:

| Type                      | Method                                                |
| ------------------------- | ----------------------------------------------------- |
| **Web (Employees)** | Session-based, 3-step OTP registration                |
| **Web (HR/Admin)**  | Hidden portal at`/secure-admin-portal-2026-hrgenie` |
| **API (Mobile)**    | Laravel Sanctum Bearer tokens                         |

**Roles:** `super-admin` › `admin` › `hr` › `file_manager` › `employee`

---

## 🚦 Quick Start

### Requirements

- PHP 8.3+, Composer, Node 20+, MySQL 8.0+

### Installation

```bash
# Clone & install
git clone <repo-url> corewise
cd Corewise
composer install
npm install

# Environment setup
cp .env.example .env
php artisan key:generate

# Database
mysql -u root -p -e "CREATE DATABASE corewise CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci"
php artisan migrate --seed

# Storage & build
php artisan storage:link
npm run build

# Run
php artisan serve
php artisan reverb:start    # (optional) real-time
php artisan queue:work      # (optional) background jobs
```

### Default Credentials

| Role  | Email              | Password |
| ----- | ------------------ | -------- |
| Admin | admin@corewise.com | password |
| HR    | hr@corewise.com    | password |

---

## 📚 Documentation

Comprehensive documentation is available in the `docs/` directory:

| Document                                   | Description                                       |
| ------------------------------------------ | ------------------------------------------------- |
| `COMPLETE_ARCHITECTURE_DOCUMENTATION.md` | Full system architecture, features, API, DB docs  |
| `ERD.md`                                 | Entity Relationship Diagram (Mermaid, 1125 lines) |
| `PAYROLL_SYSTEM_DOCUMENTATION.md`        | Payroll calculation engine docs                   |
| `SRS_DOCUMENT.md`                        | Software Requirements Specification               |
| `SECURITY.md`                            | Security measures and best practices              |
| `SEO-GUIDE.md`                           | SEO optimization guide                            |
| `PROJECT_DOCUMENTATION_AR.md`            | Arabic project documentation                      |
| `START_REVERB.md`                        | WebSocket server setup guide                      |

---

## 🧪 Testing

```bash
# Run all tests
php artisan test

# Run specific test
php artisan test --filter=AttendanceControllerTest
```

**Test files:** 23 tests in `tests/` directory covering attendance, tasks, chat, documents, payroll, OCR, security, and SEO.

---

## 🌐 Deployment

### Production Checklist

- [ ] `APP_ENV=production`, `APP_DEBUG=false`
- [ ] HTTPS enforced (SSL certificate)
- [ ] Session encryption enabled
- [ ] Config/route/view/event caching
- [ ] Queue worker running
- [ ] Reverb WebSocket server running (use Supervisord/PM2)
- [ ] Cron: `* * * * * php artisan schedule:run`
- [ ] Database backups configured

### Supported Platforms

- **Railway** — `nixpacks.toml` + `Procfile` configured
- **Laravel Cloud** — `.env.laravel-cloud.example` template
- **VPS** — Nginx/Apache with PHP 8.3-FPM
- **Shared Hosting** — PHP 8.3+ required

---

## 🔒 Security

- ✅ Bcrypt (12 rounds) password hashing
- ✅ CSRF protection (excludes webhooks)
- ✅ XSS prevention via SanitizeInput middleware
- ✅ SQL injection prevention (Eloquent ORM)
- ✅ Security headers: CSP, HSTS, X-Frame-Options
- ✅ Rate limiting on sensitive endpoints
- ✅ File upload validation & scanning
- ✅ Company-level data isolation
- ✅ Role-based access control (5 roles)
- ✅ Hidden admin login portal

---

## 🗺️ Roadmap

- [ ] Enhanced reporting dashboard with charts
- [ ] Chat message search
- [ ] Email notification on payslip dispatch
- [ ] Leave balance auto-reset & carryover
- [ ] GPS geofence enforcement
- [ ] n8n webhook authentication
- [ ] Bulk document operations
- [ ] Redis cache & queue adoption
- [ ] Comprehensive test suite (payroll, ATS)
- [ ] Mobile app (Android/iOS)

---

## 🤝 Contributing

1. Fork the repository
2. Create a feature branch (`git checkout -b feature/amazing-feature`)
3. Commit changes (`git commit -m 'Add amazing feature'`)
4. Push to branch (`git push origin feature/amazing-feature`)
5. Open a Pull Request

---

## 📄 License

MIT License — see [LICENSE](LICENSE) for details.

---

## 👥 Team

- **Product Owner & Lead Developer** — Mohamed SharShar
- **AI/ML Engineer** — n8n automation & RAG chatbot

---

<p align="center">
  <strong>Corewise</strong> — ذكاء إدارة شركتك
  <br>
  <sub>Built with ❤️ for the MENA region</sub>
</p>
