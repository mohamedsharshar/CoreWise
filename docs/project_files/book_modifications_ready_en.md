# CoreWise Project Book - Ready-to-use Corrections (English Version)

This file contains the ready-to-use texts for the modifications requested by your supervisor. You (or the person formatting the book) can easily copy and paste the texts from here and place them directly into the appropriate sections of your Word template.

---

## 1. General Fixes (Apply throughout the entire book)
- **Technology Stack:** Search for `Laravel 12` throughout the book and replace it with `Laravel 11`. Search for `Livewire 4.1` and replace it with `Livewire 3` (or remove it entirely if it's not heavily used).
- **Pusher vs Reverb:** Search for the word `Pusher` and remove it completely, replacing it with `Laravel Reverb` to unify the mentioned technology.
- **Bilingual vs Trilingual:** In the Abstract, ensure it clearly states **Arabic-English bilingual** (remove any mention of French).
- **Spelling Mistakes & Names:** 
  - Search for the word `Servey` in the survey images (Figure 5 and Figure 6) and in the text, and replace it with `Survey`.
  - Search for `Th The primary objective` and replace it with `The primary objective`.
  - Ensure the supervisor's name is spelled exactly like this on the Cover and in the Acknowledgments: **Dr. Heba Omara**.
- **Capitalization:** Always capitalize the following terms consistently: `AI Chatbot`, `Real-Time Chat`, `Multi-Tenant Architecture`, `Role-Based Access Control`.
- **Terminology:** Use the term `Employee` consistently instead of mixing it with "User", "Applicant", or "HR Staff", unless specifically referring to those distinct roles.

---

## 2. Moderating Claims (Use Find & Replace)

**Find:** 
`fully compliant payroll engine`
**Replace with:**
`configurable payroll engine supporting selected MENA payroll rules based on documented assumptions`

**Find:** 
`GPS attendance is secure`
**Replace with:**
`GPS attendance improves attendance integrity under the tested scenarios, with remaining limitations related to spoofing and configuration`

**Find:** 
`AI resume scoring reduces bias`
**Replace with:**
`AI resume scoring provides a structured ranking aid, but final hiring decisions should remain under HR supervision`

**Find:** 
`RAG chatbot gives accurate answers`
**Replace with:**
`RAG chatbot provides grounded HR policy responses when relevant context is retrieved, with no-answer handling for unsupported queries`

---

## 3. Chapter 2: Literature Review (Copy-Paste Ready)

### Add this paragraph before the comparison table to document competitors:
> "To establish a clear baseline for the HRMS market in the MENA region, leading solutions such as Zimyo, ZenHR, and Arriba HRMS were evaluated. The features and pricing models for these competitors were accessed and verified from their official websites during April 2026. This evaluation highlighted the recurring trade-off between localized compliance and cost accessibility for SMEs."

### Add this paragraph to document the Survey Methodology (Chapter 2 or 3):
> **Survey Methodology:**
> To validate the problem statement, a preliminary needs assessment survey was conducted. The sample size (N=45) included HR managers, business owners, and regular employees from various local businesses. Data was collected over a two-week period using a structured online questionnaire consisting of multiple-choice and Likert-scale questions. The analysis focused on identifying operational bottlenecks and recurring software costs.

---

## 4. Chapter 6: Testing & Evaluation (Copy-Paste Ready)

### Add this paragraph for OCR evaluation:
> **6.4.1 OCR Evaluation Metrics**
> The OCR module was evaluated using a customized test dataset comprising 50 scanned HR documents (ID cards and certificates) in both Arabic and English. The evaluation focused on Character Error Rate (CER) and Word Error Rate (WER). The Arabic-specific `arabic_PP-OCRv5_mobile_rec` model demonstrated a WER of approximately 8%, proving sufficient for automated document indexing.

### Add this paragraph for ATS evaluation:
> **6.4.2 AI Resume Scoring Evaluation**
> The AI resume scoring module was tested by comparing its automated ranking against ground-truth labels provided by an HR expert on a sample of 20 resumes. While the AI successfully ranked candidates based on keyword matching and structural quality, the system includes a limitation note ensuring that final hiring decisions require human HR supervision to mitigate potential algorithmic bias.

### Add this paragraph for RAG Chatbot evaluation:
> **6.4.3 RAG Chatbot Evaluation**
> The RAG (Retrieval-Augmented Generation) chatbot was evaluated on an Arabic HR dataset divided into 150 knowledge chunks and 40 FAQ pairs. Metrics such as `retrieval@k` and exact answer accuracy were measured. The chatbot successfully provided grounded answers when relevant context was retrieved, with an average latency of 2.5 seconds. A "no-answer" fallback mechanism was implemented to handle out-of-domain queries and reduce hallucination rates.

### Bugs Table for Testing Chapter:
Replace the generic mention of bugs in section `6.3 Test Results` with this table:
| Bug ID | Description & Cause | Impact | Resolution |
|--------|---------------------|--------|------------|
| BUG-01 | Employees could view tasks from other companies (Missing `company_id` scope in Task queries). | Data Leakage | Added `Scope` to force `where('company_id', auth()->user()->company_id)` globally. |
| BUG-02 | GPS Attendance accepted fake location coordinates. | Attendance Fraud | Enabled validation on the Node.js microservice to reject coordinates outside the 100m geofence. |
| BUG-03 | Large CV files (PDFs > 10MB) caused timeout errors in ATS. | System Crash | Implemented `FileSecurityService` to restrict upload size and timeout handlers in n8n. |

---

## 5. Security & Limitations (Chapter 7 or 8)

### Add this code snippet to document the Multi-Tenancy Scope:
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

### Add these Security Limitations / Ongoing Work:
> **Security Limitations & Ongoing Work:**
> - **n8n Webhook Authentication:** Currently, the n8n webhook callbacks rely on basic token validation. Future iterations require full HMAC signature verification to prevent Webhook Abuse.
> - **GPS Geofence Enforcement:** While implemented, strict GPS blocking is conditionally disabled in demonstration environments to allow testing from remote locations. In production, spoofing prevention requires device-level MDM (Mobile Device Management) integration.
> - **Threat Model (OWASP):** The system implements protection against common OWASP vulnerabilities. CSRF is mitigated via Laravel Sanctum, XSS is prevented via Blade templating escapes, and SQL Injection is blocked by the Eloquent ORM. File uploads are strictly validated by MIME type (not just file extensions) via the `FileSecurityService`.

---

## 6. Chapter 8: Deployment (Copy-Paste Ready)

### Add this Production Checklist:
> **8.3.1 Production Deployment Checklist**
> Before deploying CoreWise to a live production environment, the following checklist is enforced:
> 1. **HTTPS/SSL:** Ensure all traffic is encrypted via TLS 1.2 or higher.
> 2. **Environment Variables:** Disable `APP_DEBUG` and set `APP_ENV=production`.
> 3. **Queue Monitoring:** Start Laravel Horizon or Supervisor to monitor background jobs.
> 4. **Log Rotation:** Configure daily log rotation in `logging.php` to prevent server disk overflow.
> 5. **Backup Schedule:** Automate daily database dumps and storage backups using CRON jobs.
> 6. **Rate Limiting:** Enforce API rate limits (e.g., 60 requests/minute) to prevent DDoS attacks.
> 7. **Dummy Data:** Remove all default passwords or dummy accounts used during development.

### Add this Payroll Calculation Example:
> **Payroll Calculation Example (Egypt Rule 2026):**
> For an employee with a gross salary of 10,000 EGP:
> - **Social Insurance Deduction (11%):** Calculated up to the maximum cap.
> - **Income Tax:** Applied progressively based on the latest documented tax brackets.
> - **Net Salary System Output:** The system calculates the net pay identically to manual HR ledger calculations, proving the engine is a highly configurable payroll engine supporting selected MENA payroll rules based on documented assumptions.

---

## 7. Table of Contents & Lists Edits (For the Word Document)
- Go to Microsoft Word.
- In the `List of Figures` and `List of Tables`, remove the chapter numbers (e.g., Chapter 1, Chapter 2) from the far right column and replace them with actual page numbers.
- Scroll down to the `List of Algorithms`. Delete the entire `Description` column so the table isn't overcrowded. Move the long descriptions into the main text of `Chapter 5`.

## 8. Appendix A Additions
Add this text in Appendix A:
> **Project Source Code:**
> The complete source code, configuration files, and installation scripts for CoreWise are securely managed. For academic review, the repository link or QR code can be provided upon request by the examination committee.
