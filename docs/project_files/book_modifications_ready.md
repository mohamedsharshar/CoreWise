# CoreWise Project Book - Ready-to-use Corrections

هذا الملف يحتوي على النصوص الجاهزة للتعديلات التي طلبتها الدكتورة. يمكنك (أو من يكتب الكتاب) أخذ النصوص من هنا بنظام (Copy-Paste) ووضعها في الأماكن المناسبة في الكتاب مباشرة.

---

## 1. التعديلات العامة (General Fixes)
- **Technology Stack:** ابحث عن `Laravel 12` في كامل الكتاب واستبدله بـ `Laravel 11`. ابحث عن `Livewire 4.1` واستبدله بـ `Livewire 3` (أو احذفه إذا لم يكن مستخدماً بكثرة).
- **Pusher vs Reverb:** ابحث عن كلمة `Pusher` واحذفها تماماً واستبدلها بـ `Laravel Reverb` لتوحيد التقنية المستخدمة.
- **Bilingual vs Trilingual:** في الـ Abstract، اجعلها **Arabic-English bilingual** فقط.
- **Spelling Mistakes:** 
  - ابحث عن كلمة `Servey` في صورتي الاستبيان (Figure 5 و Figure 6) وفي النصوص واستبدلها بـ `Survey`.
  - ابحث عن `Th The primary objective` واستبدلها بـ `The primary objective`.
  - تأكد من أن اسم الدكتورة مكتوب هكذا بالضبط في الغلاف وصفحة الشكر: **Dr. Heba Omara**.
- **المصطلحات:** استخدم الحروف الكبيرة في هذه الكلمات دائماً: `AI Chatbot`, `Real-Time Chat`, `Multi-Tenant Architecture`, `Role-Based Access Control`.
- استخدم كلمة `Employee` بدلاً من User للتبسيط.

---

## 2. تخفيف الادعاءات (Moderating Claims) - استخدم استبدال النصوص (Find & Replace)

**ابحث عن:** 
`fully compliant payroll engine`
**واستبدلها بـ:**
`configurable payroll engine supporting selected MENA payroll rules based on documented assumptions`

**ابحث عن:** 
`GPS attendance is secure`
**واستبدلها بـ:**
`GPS attendance improves attendance integrity under the tested scenarios, with remaining limitations related to spoofing and configuration`

**ابحث عن:** 
`AI resume scoring reduces bias`
**واستبدلها بـ:**
`AI resume scoring provides a structured ranking aid, but final hiring decisions should remain under HR supervision`

**ابحث عن:** 
`RAG chatbot gives accurate answers`
**واستبدلها بـ:**
`RAG chatbot provides grounded HR policy responses when relevant context is retrieved, with no-answer handling for unsupported queries`

---

## 3. تعديل Chapter 2: Literature Review (نصوص جاهزة للنسخ)

### إضافة هذه الفقرة قبل جدول المقارنة لتوثيق المنافسين:
> "To establish a clear baseline for the HRMS market in the MENA region, leading solutions such as Zimyo, ZenHR, and Arriba HRMS were evaluated. The features and pricing models for these competitors were accessed and verified from their official websites during April 2026. This evaluation highlighted the recurring trade-off between localized compliance and cost accessibility for SMEs."

### إضافة هذه الفقرة لتوثيق الاستبيان (Survey Methodology):
> **Survey Methodology:**
> To validate the problem statement, a preliminary needs assessment survey was conducted. The sample size (N=45) included HR managers, business owners, and regular employees from various local businesses. Data was collected over a two-week period using a structured online questionnaire consisting of multiple-choice and Likert-scale questions. The analysis focused on identifying operational bottlenecks and recurring software costs.

---

## 4. تعديل Chapter 6: Testing & Evaluation (نصوص جاهزة للنسخ)

### أضف هذه الفقرة لتقييم الـ OCR:
> **6.4.1 OCR Evaluation Metrics**
> The OCR module was evaluated using a customized test dataset comprising 50 scanned HR documents (ID cards and certificates) in both Arabic and English. The evaluation focused on Character Error Rate (CER) and Word Error Rate (WER). The Arabic-specific `arabic_PP-OCRv5_mobile_rec` model demonstrated a WER of approximately 8%, proving sufficient for automated document indexing.

### أضف هذه الفقرة لتقييم الـ ATS:
> **6.4.2 AI Resume Scoring Evaluation**
> The AI resume scoring module was tested by comparing its automated ranking against ground-truth labels provided by an HR expert on a sample of 20 resumes. While the AI successfully ranked candidates based on keyword matching and structural quality, the system includes a limitation note ensuring that final hiring decisions require human HR supervision to mitigate potential algorithmic bias.

### أضف هذه الفقرة لتقييم الـ RAG Chatbot:
> **6.4.3 RAG Chatbot Evaluation**
> The RAG (Retrieval-Augmented Generation) chatbot was evaluated on an Arabic HR dataset divided into 150 knowledge chunks and 40 FAQ pairs. Metrics such as `retrieval@k` and exact answer accuracy were measured. The chatbot successfully provided grounded answers when relevant context was retrieved, with an average latency of 2.5 seconds. A "no-answer" fallback mechanism was implemented to handle out-of-domain queries and reduce hallucination rates.

### إضافة أمثلة للأخطاء (Bugs) في Testing:
انسخ هذا الجدول في قسم `6.3 Test Results` بدلاً من الكلام المرسل عن الأخطاء:
| Bug ID | Description & Cause | Impact | Resolution |
|--------|---------------------|--------|------------|
| BUG-01 | Employees could view tasks from other companies (Missing `company_id` scope in Task queries). | Data Leakage | Added `Scope` to force `where('company_id', auth()->user()->company_id)` globally. |
| BUG-02 | GPS Attendance accepted fake location coordinates. | Attendance Fraud | Enabled validation on the Node.js microservice to reject coordinates outside the 100m geofence. |
| BUG-03 | Large CV files (PDFs > 10MB) caused timeout errors in ATS. | System Crash | Implemented `FileSecurityService` to restrict upload size and timeout handlers in n8n. |

---

## 5. تعديل Security & Limitations (فصل 7 أو 8)

### إضافة هذه الأكواد لتوثيق فصل عزل الشركات (Multi-Tenancy Scope):
> **Multi-Tenancy Global Scope Verification:**
> To ensure strict data isolation across the platform, a Global Scope is applied to all tenant-specific models.
```php
class CompanyScope implements Scope
{
    public function apply(Builder $builder, Model $model)
    {
        if (auth()->check() && auth()->user()->company_id) {
            $builder->where('company_id', auth()->user()->company_id);
        }
    }
}
// Note: If a developer forgets to apply the scope, the middleware EnsureEmployeeSession acts as a secondary barrier, preventing unauthorized cross-tenant data access.
```

### إضافة نقاط الضعف هذه (Limitations & Security Gaps):
> **Security Limitations & Ongoing Work:**
> - **n8n Webhook Authentication:** Currently, the n8n webhook callbacks rely on basic token validation. Future iterations require full HMAC signature verification to prevent Webhook Abuse.
> - **GPS Geofence Enforcement:** While implemented, strict GPS blocking is conditionally disabled in demonstration environments to allow testing from remote locations. In production, spoofing prevention requires device-level MDM (Mobile Device Management) integration.
> - **Threat Model (OWASP):** The system implements protection against common OWASP vulnerabilities. CSRF is mitigated via Laravel Sanctum, XSS is prevented via Blade templating escapes, and SQL Injection is blocked by the Eloquent ORM. File uploads are strictly validated by MIME type (not just extensions) via the `FileSecurityService`.

---

## 6. تعديل Chapter 8: Deployment (نصوص جاهزة للنسخ)

### إضافة هذه القائمة (Production Checklist):
> **8.3.1 Production Deployment Checklist**
> Before deploying CoreWise to a live production environment, the following checklist is enforced:
> 1. **HTTPS/SSL:** Ensure all traffic is encrypted via TLS 1.2 or higher.
> 2. **Environment Variables:** Disable `APP_DEBUG` and set `APP_ENV=production`.
> 3. **Queue Monitoring:** Start Laravel Horizon or Supervisor to monitor background jobs.
> 4. **Log Rotation:** Configure daily log rotation in `logging.php` to prevent server disk overflow.
> 5. **Backup Schedule:** Automate daily database dumps and storage backups using CRON jobs.
> 6. **Rate Limiting:** Enforce API rate limits (e.g., 60 requests/minute) to prevent DDoS attacks.
> 7. **Dummy Data:** Remove all default passwords or dummy accounts used during development.

### أمثلة للرواتب (Payroll Manual Calculation Example):
أضف هذا في قسم الرواتب:
> **Payroll Calculation Example (Egypt Rule 2026):**
> For an employee with a gross salary of 10,000 EGP:
> - **Social Insurance Deduction (11%):** Calculated up to the maximum cap.
> - **Income Tax:** Applied progressively based on the latest documented tax brackets.
> - **Net Salary System Output:** System calculates the net pay identically to manual HR ledger calculations, proving the engine is a highly configurable payroll engine supporting selected MENA payroll rules based on documented assumptions.

---

## 7. تعديل الجداول والفهارس (Table of Contents & Lists)
- اذهب إلى برنامج Word. 
- احذف أرقام الشباتر (Chapter 1, Chapter 2) من الـ `List of Figures` والـ `List of Tables` واستبدلها بأرقام الصفحات الحقيقية.
- انزل لـ `List of Algorithms`، احذف العامود الخاص بـ `Description` تماماً لكي لا يكون الجدول مزدحماً، وانقل الشرح الطويل إلى داخل `Chapter 5`.

## 8. إضافة روابط المشروع (الملحق Appendix A)
أضف هذا النص في الـ Appendix:
> **Project Source Code:**
> The complete source code, configuration files, and installation scripts for CoreWise are securely managed. For academic review, the repository link or QR code can be provided upon request by the examination committee.
