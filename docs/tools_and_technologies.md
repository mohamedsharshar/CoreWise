# Tools & Technologies — HR-Genie (Corewise)

> A comprehensive reference of every tool, library, service, and technology used across the project.

---

## 1. Backend

| Technology | Version | Purpose |
|---|---|---|
| **PHP** | ^8.3 | Core server-side language |
| **Laravel** | ^12.0 | MVC web framework |
| **Livewire** | ^4.1 | Full-stack reactive UI components (Blade + PHP) |
| **Laravel Sanctum** | ^4.3 | API token authentication & SPA session auth |
| **Laravel Breeze** | ^2.3 | Authentication scaffolding (login, register, password reset) |
| **Laravel Socialite** | ^5.25 | OAuth social login (Google, GitHub) |
| **Spatie Laravel Permission** | ^6.24 | Roles & permissions (RBAC) |
| **Spatie Laravel Translatable** | ^6.12 | Multi-language model translations (AR/EN) |
| **Laravel Cashier (Stripe)** | ^16.5 | Subscription billing & payment management |
| **Laravel Reverb** | ^1.0 | First-party WebSocket server for real-time broadcasting |
| **Laravel Echo** | ^2.3 | JavaScript WebSocket client for real-time events |
| **Pusher JS** | ^8.4 | WebSocket protocol client (used with Reverb) |
| **Laravel Pail** | ^1.2.2 | Real-time log viewer (dev tool) |
| **Laravel Pint** | ^1.24 | PHP code style fixer (PSR-12) |
| **Laravel Sail** | ^1.41 | Docker development environment |
| **Laravel Tinker** | ^2.10.1 | REPL for interacting with the application |
| **Laravel mPDF** | ^2.1 | PDF generation (payslips, reports, HR letters) |
| **Smalot PDF Parser** | ^2.12 | PDF text extraction (resume parsing) |
| **Composer** | Latest | PHP dependency manager |

---

## 2. Frontend

| Technology | Version | Purpose |
|---|---|---|
| **Blade** | (Laravel built-in) | Server-side templating engine |
| **Livewire** | ^4.1 | Reactive components without writing JS |
| **Tailwind CSS** | ^3.1 | Utility-first CSS framework |
| **@tailwindcss/forms** | ^0.5.2 | Form element styling plugin |
| **PostCSS** | ^8.4 | CSS post-processing |
| **Autoprefixer** | ^10.4 | Automatic vendor prefixes |
| **Axios** | ^1.11 | HTTP client for AJAX requests |
| **Vite** | ^7.0 | Frontend build tool & dev server |
| **Laravel Vite Plugin** | ^2.0 | Laravel ↔ Vite integration |
| **Alpine.js** | (via Livewire) | Lightweight JS for interactivity |
| **Google Fonts** | — | Custom typography (Almarai, Inter, Figtree, Aref Ruqaa) |

---

## 3. Database & Storage

| Technology | Purpose |
|---|---|
| **MySQL** | Primary relational database (production) |
| **SQLite** | Lightweight database (testing / fallback) |
| **Redis** | In-memory cache & session store (optional) |
| **Laravel Migrations** | Database schema version control |
| **Laravel Seeders** | Database seeding with test/demo data |
| **Laravel Storage** | File system abstraction (local disk, public disk) |

---

## 4. AI & Machine Learning

| Technology | Version | Purpose |
|---|---|---|
| **Python** | 3.11 | Language for AI microservices |
| **FastAPI** | 0.116.1 | High-performance API framework (RAG service) |
| **Uvicorn** | 0.35.0 | ASGI server for FastAPI |
| **Sentence Transformers** | 5.0.0 | Embedding models for semantic search |
| **FAISS (CPU)** | 1.11.0 | Vector similarity search engine |
| **Rank BM25** | 0.2.2 | BM25 keyword-based ranking |
| **PyMuPDF** | 1.25.5 | PDF document parsing & text extraction |
| **Pandas** | 2.3.1 | Data manipulation & analysis |
| **NumPy** | 2.2.6 | Numerical computing |
| **Hugging Face Datasets** | 3.6.0 | Dataset loading & processing |
| **Pydantic** | 2.11.7 | Data validation & serialization |

### AI Notebooks & Models

| Notebook / Model | Purpose |
|---|---|
| **HR Fine-tuning (Llama 3.1)** | Fine-tuned LLM for HR domain Q&A |
| **DeepSeek Smart Assistant** | AI assistant using DeepSeek model |
| **Qwen Smart Assistant** | AI assistant using Qwen model |
| **Interview AI (Gemini)** | AI-powered interview evaluation |
| **Interview AI (Grok)** | AI-powered interview evaluation (English) |
| **OCR Pipeline** | Optical Character Recognition for documents |
| **RAG (Retrieval-Augmented Generation)** | Hybrid search (BM25 + semantic) over HR knowledge base |

---

## 5. Workflow Automation

| Technology | Purpose |
|---|---|
| **n8n** | Low-code workflow automation platform |
| — ATS CV Scoring | Automated resume screening & scoring |
| — Attendance Monthly Report | Automated attendance report generation |
| — Payroll Automation | Payroll calculation & processing workflows |
| — Payslip Distribution | Automated payslip email delivery |
| — Task Auto Distribution | Smart task assignment with admin review |
| — CoreWise Support Chatbot | Customer support automation |

---

## 6. Payment & Billing

| Technology | Purpose |
|---|---|
| **Stripe** | International payment gateway (subscriptions) |
| **Laravel Cashier** | Stripe integration for subscription plans (Starter, Growth, Enterprise) |
| **Paymob** | Regional payment gateway (Middle East) |

---

## 7. Authentication & Authorization

| Technology | Purpose |
|---|---|
| **Laravel Breeze** | Authentication views & controllers |
| **Laravel Sanctum** | Token-based API auth & SPA session auth |
| **Laravel Socialite** | OAuth2 providers (Google, GitHub) |
| **Spatie Permission** | Role-based access control (RBAC) |
| **Bcrypt** | Password hashing (12 rounds) |
| **CSRF Protection** | Cross-site request forgery prevention |

---

## 8. Real-Time & Broadcasting

| Technology | Purpose |
|---|---|
| **Laravel Reverb** | WebSocket server (self-hosted Pusher-compatible) |
| **Laravel Echo** | Client-side event listener |
| **Pusher JS** | WebSocket protocol client |
| **Broadcasting Events** | `MessageSent`, `TaskChanged`, `AttendanceChanged` |
| **Channels** | Private & presence channels for real-time updates |

---

## 9. Email & Notifications

| Technology | Purpose |
|---|---|
| **SMTP (Gmail)** | Email delivery service |
| **Laravel Mail** | Mail abstraction layer |
| **Laravel Notifications** | Multi-channel notification system |
| **Mailable Classes** | `MeetingScheduledMail`, `MonthlyAttendanceInsightMail` |

---

## 10. Testing & Quality

| Technology | Version | Purpose |
|---|---|---|
| **PHPUnit** | ^11.5 | PHP unit & feature testing |
| **Mockery** | ^1.6 | Mock object framework |
| **Collision** | ^8.6 | Beautiful error reporting for CLI |
| **FakerPHP** | ^1.23 | Fake data generation for tests |
| **SQLite In-Memory** | — | Fast isolated test database |

---

## 11. Security

| Technology | Purpose |
|---|---|
| **FileSecurityService** | Custom file validation, scanning & sanitization |
| **Antivirus Integration** | Configurable AV scanning for uploaded files |
| **CSRF Middleware** | Request forgery protection |
| **Bcrypt Hashing** | Secure password storage |
| **Sanctum Guards** | API authentication middleware |
| **Input Validation** | Laravel Form Requests |

---

## 12. DevOps & Deployment

| Technology | Purpose |
|---|---|
| **Git** | Version control |
| **Laragon** | Local development environment (Windows) |
| **Docker** | Containerization (RAG API service) |
| **Nixpacks** | Railway deployment build system |
| **Railway** | Cloud hosting platform |
| **Hugging Face Spaces** | AI model hosting (RAG API) |
| **Procfile** | Process management (web + reverb) |
| **Node.js** | ^20 | JavaScript runtime for build tools |
| **NPM** | Package manager for frontend dependencies |
| **Concurrently** | ^9.0.1 | Run multiple dev processes in parallel |

---

## 13. Internationalization (i18n)

| Technology | Purpose |
|---|---|
| **Laravel Localization** | Built-in multi-language support |
| **Spatie Translatable** | Translatable Eloquent model attributes |
| **RTL Support** | Right-to-left layout for Arabic |
| **Supported Locales** | Arabic (primary), English (fallback) |
| **Arabic Fonts** | Almarai, Aref Ruqaa |

---

## 14. Architecture Overview

```
┌──────────────────────────────────────────────────────────┐
│                      CLIENT LAYER                        │
│  Blade + Livewire + Tailwind CSS + Alpine.js + Axios     │
├──────────────────────────────────────────────────────────┤
│                    APPLICATION LAYER                     │
│  Laravel 12 (PHP 8.3) — Controllers, Services, Events   │
│  Livewire Components — Real-time UI                      │
│  Sanctum — API Auth   |   Socialite — OAuth              │
├──────────────────────────────────────────────────────────┤
│                      DATA LAYER                          │
│  MySQL — Primary DB   |   Redis — Cache/Sessions         │
│  Eloquent ORM — Models & Relationships                   │
├──────────────────────────────────────────────────────────┤
│                    AI / ML LAYER                          │
│  FastAPI (Python 3.11) — RAG API on Hugging Face Spaces  │
│  FAISS + BM25 — Hybrid Search                            │
│  Sentence Transformers — Embeddings                      │
│  Fine-tuned LLMs (Llama, DeepSeek, Qwen, Gemini, Grok)  │
├──────────────────────────────────────────────────────────┤
│                   AUTOMATION LAYER                        │
│  n8n — Workflow automation (ATS, Payroll, Attendance)     │
├──────────────────────────────────────────────────────────┤
│                  REAL-TIME LAYER                          │
│  Laravel Reverb (WebSocket) + Echo + Pusher JS           │
├──────────────────────────────────────────────────────────┤
│                   PAYMENT LAYER                           │
│  Stripe (Cashier) — Subscriptions                        │
│  Paymob — Regional payments                              │
├──────────────────────────────────────────────────────────┤
│                  DEPLOYMENT LAYER                         │
│  Railway (Nixpacks) — Web App                            │
│  Hugging Face Spaces (Docker) — AI Services              │
│  Laragon — Local Development                             │
└──────────────────────────────────────────────────────────┘
```

---

*Last updated: July 2026*
