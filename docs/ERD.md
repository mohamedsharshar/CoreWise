# 📊 Corewise - Entity Relationship Diagram (ERD)
# مخطط العلاقات بين الكيانات

> **إجمالي الجداول: 48+ جدول** | **إجمالي العلاقات: 60+ علاقة**
> هذا الملف مُحسّن للعرض على [Mermaid Chart](https://www.mermaidchart.com/)

---

## 🔷 الرسم البياني الكامل (Full ERD)

```mermaid
erDiagram
    %% ╔══════════════════════════════════════════════╗
    %% ║     MODULE 1: USERS & AUTHENTICATION        ║
    %% ╚══════════════════════════════════════════════╝

    users {
        bigint id PK
        bigint company_id FK "→ companies"
        string name "الاسم بالعربي"
        string name_en "الاسم بالإنجليزي"
        string username UK "اسم المستخدم"
        string email UK "البريد الإلكتروني"
        string role "employee/hr/admin"
        string password "hashed"
        string avatar "الصورة الشخصية"
        date birth_date "تاريخ الميلاد"
        string nationality "الجنسية"
        enum gender "male/female"
        enum marital_status "single/married/divorced/widowed"
        string national_id "الرقم القومي"
        string phone "الهاتف"
        string phone_secondary "الهاتف الثانوي"
        string linkedin "رابط LinkedIn"
        string city "المدينة"
        string district "المنطقة"
        string street "الشارع"
        string building_number "رقم المبنى"
        string zip_code "الرمز البريدي"
        string country "الدولة"
        string job_title "المسمى الوظيفي"
        string job_title_en "المسمى بالإنجليزي"
        string department "القسم"
        string employee_id "رقم الموظف"
        date hire_date "تاريخ التعيين"
        enum employment_type "full_time/part_time/contract/freelance"
        enum employment_status "active/on_leave/suspended/terminated"
        bigint manager_id FK "→ users (self-ref)"
        decimal salary "الراتب (12,2)"
        string salary_currency "العملة (EGP)"
        integer vacation_balance "رصيد الإجازات (21)"
        json skills "المهارات"
        text bio "نبذة شخصية"
        timestamp email_verified_at
        timestamp created_at
        timestamp updated_at
    }

    companies {
        bigint id PK
        string name "اسم الشركة بالعربي"
        string slug UK "الـ Slug"
        string name_en "اسم الشركة بالإنجليزي"
        string join_code UK "كود الانضمام (8 أحرف)"
        string email "البريد الإلكتروني"
        string phone "رقم الهاتف"
        string website "الموقع الإلكتروني"
        text address "العنوان"
        string logo "الشعار"
        string industry "المجال"
        integer employee_count "عدد الموظفين"
        boolean is_active "نشط/غير نشط"
        timestamp created_at
        timestamp updated_at
    }

    otps {
        bigint id PK
        string email "البريد الإلكتروني"
        string otp "كود التحقق (6 أرقام)"
        enum type "registration/password_reset/login"
        boolean verified "تم التحقق؟"
        timestamp expires_at "تاريخ الانتهاء"
        timestamp created_at
        timestamp updated_at
    }

    sessions {
        string id PK "معرف الجلسة"
        bigint user_id FK "→ users"
        string ip_address "عنوان IP (45)"
        text user_agent "المتصفح"
        longtext payload "بيانات الجلسة"
        integer last_activity "آخر نشاط"
    }

    password_reset_tokens {
        string email PK "البريد الإلكتروني"
        string token "رمز إعادة التعيين"
        timestamp created_at
    }

    %% ╔══════════════════════════════════════════════╗
    %% ║     MODULE 2: PERMISSIONS (SPATIE)           ║
    %% ╚══════════════════════════════════════════════╝

    permissions {
        bigint id PK
        string name "اسم الصلاحية"
        string guard_name "نوع الحارس"
        timestamp created_at
        timestamp updated_at
    }

    roles {
        bigint id PK
        string name "اسم الدور"
        string guard_name "نوع الحارس"
        timestamp created_at
        timestamp updated_at
    }

    model_has_permissions {
        bigint permission_id FK "→ permissions"
        string model_type "نوع الموديل"
        bigint model_id "معرف الموديل"
    }

    model_has_roles {
        bigint role_id FK "→ roles"
        string model_type "نوع الموديل"
        bigint model_id "معرف الموديل"
    }

    role_has_permissions {
        bigint permission_id FK "→ permissions"
        bigint role_id FK "→ roles"
    }

    %% ╔══════════════════════════════════════════════╗
    %% ║     MODULE 3: DOCUMENTS                      ║
    %% ╚══════════════════════════════════════════════╝

    document_folders {
        bigint id PK
        bigint user_id FK "→ users (المالك)"
        bigint parent_id FK "→ document_folders (self-ref)"
        bigint created_by FK "→ users (المنشئ)"
        string name "اسم المجلد"
        string slug UK
        text description "الوصف"
        string color "اللون (#00838f)"
        string icon "الأيقونة (folder)"
        integer order "الترتيب"
        boolean is_system "مجلد نظام؟"
        timestamp created_at
        timestamp updated_at
    }

    documents {
        bigint id PK
        bigint user_id FK "→ users (المالك)"
        bigint uploaded_by FK "→ users (الرافع)"
        bigint folder_id FK "→ document_folders"
        string name "اسم المستند"
        string file_name "اسم الملف"
        string file_path "مسار الملف"
        string file_type "نوع الملف"
        string mime_type "MIME type"
        integer file_size "الحجم (KB)"
        enum category "cv/certificate/contract/id/passport/training/other"
        integer version "رقم النسخة (default 1)"
        bigint parent_version_id FK "→ documents (self-ref)"
        text description "الوصف"
        timestamp created_at
        timestamp updated_at
    }

    document_access {
        bigint id PK
        bigint folder_id FK "→ document_folders"
        bigint document_id FK "→ documents"
        bigint user_id FK "→ users"
        bigint granted_by FK "→ users"
        enum permission "view/edit/full"
        timestamp created_at
        timestamp updated_at
    }

    document_logs {
        bigint id PK
        bigint document_id FK "→ documents"
        bigint user_id FK "→ users"
        string action "created/updated/deleted/downloaded"
        text description
        json old_values
        json new_values
        string ip_address
        text user_agent
        timestamp created_at
        timestamp updated_at
    }

    employee_documents {
        bigint id PK
        bigint employee_id FK "→ users"
        string title "عنوان المستند"
        string document_type "contract/id_card/passport/certificate"
        text description
        string file_path
        string file_name
        string file_type
        integer file_size
        enum status "pending/approved/rejected/expired"
        date issue_date "تاريخ الإصدار"
        date expiry_date "تاريخ الانتهاء"
        text rejection_reason "سبب الرفض"
        bigint uploaded_by FK "→ users"
        bigint reviewed_by FK "→ users"
        timestamp reviewed_at
        timestamp created_at
        timestamp updated_at
        timestamp deleted_at "Soft Delete"
    }

    employee_document_access {
        bigint id PK
        bigint document_id FK "→ employee_documents"
        bigint user_id FK "→ users"
        enum permission "view/edit/delete"
        bigint granted_by FK "→ users"
        timestamp created_at
        timestamp updated_at
    }

    employee_document_logs {
        bigint id PK
        bigint document_id FK "→ employee_documents"
        bigint user_id FK "→ users"
        string action "الإجراء"
        text description
        json old_values
        json new_values
        string ip_address
        string user_agent
        timestamp created_at
        timestamp updated_at
    }

    ocr_history {
        bigint id PK
        bigint user_id FK "→ users"
        string file_name "اسم الملف"
        string file_type "pdf/image"
        text extracted_text "النص المستخرج"
        integer file_size "الحجم (KB)"
        timestamp created_at
        timestamp updated_at
    }

    %% ╔══════════════════════════════════════════════╗
    %% ║     MODULE 4: ATTENDANCE                     ║
    %% ╚══════════════════════════════════════════════╝

    attendances {
        bigint id PK
        bigint user_id FK "→ users"
        date date "التاريخ"
        time check_in_time "وقت الحضور"
        time check_out_time "وقت الانصراف"
        decimal total_hours "إجمالي الساعات (5,2)"
        integer late_minutes "دقائق التأخير"
        integer early_leave_minutes "دقائق المغادرة المبكرة"
        decimal overtime_hours "ساعات إضافية (5,2)"
        boolean is_absent "غائب؟"
        boolean is_late "متأخر؟"
        boolean is_early_leave "مغادرة مبكرة؟"
        boolean has_overtime "لديه وقت إضافي؟"
        enum status "present/absent/late/half_day/full_day/on_leave"
        string check_in_ip "IP الحضور"
        string check_out_ip "IP الانصراف"
        string check_in_location "موقع الحضور (JSON)"
        string check_out_location "موقع الانصراف (JSON)"
        decimal check_in_latitude "خط عرض الحضور (10,8)"
        decimal check_in_longitude "خط طول الحضور (11,8)"
        decimal check_out_latitude "خط عرض الانصراف (10,8)"
        decimal check_out_longitude "خط طول الانصراف (11,8)"
        bigint work_location_id FK "→ work_locations"
        text notes "ملاحظات"
        timestamp created_at
        timestamp updated_at
    }

    leave_requests {
        bigint id PK
        bigint user_id FK "→ users"
        enum leave_type "annual/sick/personal/travel/emergency/unpaid/other"
        date start_date "بداية الإجازة"
        date end_date "نهاية الإجازة"
        decimal days_count "عدد الأيام (5,2)"
        decimal total_days "إجمالي الأيام (5,2)"
        text reason "السبب"
        string attachment "المرفق"
        enum status "pending/approved/rejected"
        bigint approved_by FK "→ users"
        timestamp approved_at "تاريخ الاعتماد"
        text rejection_reason "سبب الرفض"
        timestamp created_at
        timestamp updated_at
    }

    leave_balances {
        bigint id PK
        bigint user_id FK "→ users"
        integer year "السنة"
        decimal annual_leave "الرصيد السنوي (21)"
        decimal sick_leave "الرصيد المرضي (14)"
        decimal personal_leave "الرصيد الشخصي (5)"
        decimal travel_allowance "بدل السفر (6)"
        decimal annual_used "المستخدم السنوي"
        decimal sick_used "المستخدم المرضي"
        decimal personal_used "المستخدم الشخصي"
        decimal travel_used "المستخدم سفر"
        timestamp created_at
        timestamp updated_at
    }

    work_schedules {
        bigint id PK
        bigint user_id FK "→ users (null=للجميع)"
        tinyint day_of_week "0=أحد 6=سبت"
        time start_time "وقت البداية"
        time end_time "وقت النهاية"
        boolean is_working_day "يوم عمل؟"
        timestamp created_at
        timestamp updated_at
    }

    attendance_settings {
        bigint id PK
        string key UK "المفتاح"
        text value "القيمة"
        string type "string/integer/boolean/time"
        text description "الوصف"
        timestamp created_at
        timestamp updated_at
    }

    work_locations {
        bigint id PK
        string name "اسم الموقع"
        text address "العنوان"
        decimal latitude "خط العرض (10,8)"
        decimal longitude "خط الطول (11,8)"
        integer radius_meters "نصف قطر السياج (100m)"
        boolean is_active "نشط؟"
        timestamp created_at
        timestamp updated_at
    }

    %% ╔══════════════════════════════════════════════╗
    %% ║     MODULE 5: TASKS                          ║
    %% ╚══════════════════════════════════════════════╝

    tasks {
        bigint id PK
        string title "عنوان المهمة"
        text description "الوصف"
        bigint assigned_to FK "→ users (المكلف)"
        bigint assigned_by FK "→ users (المكلِّف)"
        enum priority "low/medium/high/urgent"
        enum status "todo/in_progress/review/done/cancelled"
        date due_date "تاريخ الاستحقاق"
        decimal estimated_hours "(5,2)"
        decimal actual_hours "(5,2)"
        integer progress "0-100"
        string category "frontend/backend/bug/feature"
        json tags "الوسوم"
        timestamp started_at "بداية العمل"
        timestamp completed_at "وقت الإكمال"
        boolean timer_running "المؤقت يعمل؟"
        timestamp timer_started_at "بداية المؤقت"
        integer total_time_seconds "إجمالي الوقت (ثواني)"
        timestamp created_at
        timestamp updated_at
    }

    subtasks {
        bigint id PK
        bigint task_id FK "→ tasks"
        string title "العنوان"
        boolean is_completed "مكتملة؟"
        integer order "الترتيب"
        timestamp created_at
        timestamp updated_at
    }

    task_comments {
        bigint id PK
        bigint task_id FK "→ tasks"
        bigint user_id FK "→ users"
        text comment "التعليق"
        timestamp created_at
        timestamp updated_at
    }

    task_attachments {
        bigint id PK
        bigint task_id FK "→ tasks"
        bigint uploaded_by FK "→ users"
        string file_name
        string file_path
        string file_type
        integer file_size "الحجم (bytes)"
        timestamp created_at
        timestamp updated_at
    }

    task_time_logs {
        bigint id PK
        bigint task_id FK "→ tasks"
        bigint user_id FK "→ users"
        timestamp started_at "البداية"
        timestamp ended_at "النهاية"
        integer duration_seconds "المدة (ثواني)"
        text note "ملاحظة"
        timestamp created_at
        timestamp updated_at
    }

    time_extension_requests {
        bigint id PK
        bigint task_id FK "→ tasks"
        bigint user_id FK "→ users (مقدم الطلب)"
        decimal requested_hours "(5,2)"
        text reason "السبب"
        enum status "pending/approved/rejected"
        bigint reviewed_by FK "→ users (المراجع)"
        timestamp reviewed_at
        text review_notes
        timestamp created_at
        timestamp updated_at
    }

    %% ╔══════════════════════════════════════════════╗
    %% ║     MODULE 6: COMMUNICATION                  ║
    %% ╚══════════════════════════════════════════════╝

    chat_messages {
        bigint id PK
        bigint user_id FK "→ users (المرسل)"
        bigint receiver_id FK "→ users (المستقبل)"
        text message "نص الرسالة"
        string attachment_path "مسار المرفق"
        string attachment_type "نوع المرفق"
        string attachment_name "اسم المرفق"
        integer attachment_size "حجم المرفق"
        boolean is_read "مقروءة؟"
        timestamp read_at "تاريخ القراءة"
        timestamp created_at
        timestamp updated_at
    }

    notifications {
        bigint id PK
        bigint user_id FK "→ users"
        string type "info/success/warning/error"
        string title "العنوان"
        text message "الرسالة"
        string icon "الأيقونة"
        string link "الرابط"
        boolean is_read "مقروء؟"
        timestamp read_at "تاريخ القراءة"
        timestamp created_at
        timestamp updated_at
    }

    calendar_events {
        bigint id PK
        string title "العنوان"
        string type "النوع"
        text description "الوصف"
        date date "التاريخ"
        time start_time "وقت البداية"
        time end_time "وقت النهاية"
        string location "المكان"
        boolean is_online "اجتماع أونلاين؟"
        string meeting_link "رابط الاجتماع"
        string color "اللون"
        bigint created_by FK "→ users"
        timestamp created_at
        timestamp updated_at
        timestamp deleted_at "Soft Delete"
    }

    calendar_event_user {
        bigint id PK
        bigint calendar_event_id FK "→ calendar_events"
        bigint user_id FK "→ users"
    }

    %% ╔══════════════════════════════════════════════╗
    %% ║     MODULE 7: PAYROLL (16 TABLES)            ║
    %% ╚══════════════════════════════════════════════╝

    salary_templates {
        bigint id PK
        string name "اسم القالب"
        string job_title "المسمى الوظيفي"
        string department "القسم"
        string country_code "كود الدولة (EG/SA/AE)"
        decimal basic_salary "الراتب الأساسي (10,2)"
        text description "الوصف"
        boolean is_active "نشط؟"
        timestamp created_at
        timestamp updated_at
    }

    salary_allowances {
        bigint id PK
        bigint template_id FK "→ salary_templates"
        string name "اسم البدل"
        string type "fixed/percentage"
        decimal amount "المبلغ أو النسبة (10,2)"
        boolean is_taxable "خاضع للضريبة؟"
        boolean is_social_insurance "خاضع للتأمينات؟"
        timestamp created_at
        timestamp updated_at
    }

    salary_deductions {
        bigint id PK
        bigint template_id FK "→ salary_templates"
        string name "اسم الخصم"
        string type "fixed/percentage"
        decimal amount "المبلغ أو النسبة (10,2)"
        boolean is_mandatory "إلزامي؟"
        timestamp created_at
        timestamp updated_at
    }

    country_tax_rules {
        bigint id PK
        string country_code "كود الدولة (EG/SA/AE/KW/QA/BH/OM)"
        string country_name "اسم الدولة"
        decimal tax_threshold "الحد المعفى (10,2)"
        json tax_brackets "شرائح الضريبة"
        decimal social_insurance_employee "نسبة تأمينات الموظف (5,2)"
        decimal social_insurance_employer "نسبة تأمينات صاحب العمل (5,2)"
        boolean has_wps "يدعم WPS؟"
        boolean has_gosi "يدعم GOSI؟"
        text notes "ملاحظات"
        timestamp created_at
        timestamp updated_at
    }

    employee_salaries {
        bigint id PK
        bigint user_id FK "→ users"
        bigint template_id FK "→ salary_templates"
        decimal basic_salary "الراتب الأساسي (10,2)"
        decimal gross_salary "الإجمالي (10,2)"
        decimal net_salary "الصافي (10,2)"
        decimal total_allowances "إجمالي البدلات (10,2)"
        decimal total_deductions "إجمالي الخصومات (10,2)"
        decimal income_tax "ضريبة الدخل (10,2)"
        decimal social_insurance "التأمينات (10,2)"
        string currency "العملة (EGP)"
        string payment_method "bank_transfer/cash/wps"
        string bank_name "اسم البنك"
        string bank_account "رقم الحساب"
        string iban "IBAN"
        date effective_date "تاريخ السريان"
        boolean is_active "نشط؟"
        timestamp created_at
        timestamp updated_at
    }

    employee_allowances {
        bigint id PK
        bigint employee_salary_id FK "→ employee_salaries"
        string name "اسم البدل"
        string type "fixed/percentage"
        decimal amount "(10,2)"
        boolean is_taxable "خاضع للضريبة؟"
        boolean is_social_insurance "خاضع للتأمينات؟"
        timestamp created_at
        timestamp updated_at
    }

    employee_deductions {
        bigint id PK
        bigint employee_salary_id FK "→ employee_salaries"
        string name "اسم الخصم"
        string type "fixed/percentage"
        decimal amount "(10,2)"
        boolean is_mandatory "إلزامي؟"
        timestamp created_at
        timestamp updated_at
    }

    payroll_runs {
        bigint id PK
        string period "الفترة (2026-02)"
        string branch "الفرع"
        string department "القسم"
        date start_date "بداية الفترة"
        date end_date "نهاية الفترة"
        date payment_date "تاريخ الدفع"
        string status "draft/processing/approved/paid"
        boolean include_pending_transactions
        boolean move_pending_to_next_month
        decimal total_gross "(12,2)"
        decimal total_net "(12,2)"
        decimal total_tax "(12,2)"
        decimal total_insurance "(12,2)"
        integer employee_count "عدد الموظفين"
        bigint approved_by FK "→ users"
        bigint calculated_by FK "→ users"
        timestamp approved_at
        timestamp calculated_at
        text notes "ملاحظات"
        json calculation_summary "ملخص الحسابات"
        timestamp created_at
        timestamp updated_at
    }

    payslips {
        bigint id PK
        bigint payroll_run_id FK "→ payroll_runs"
        bigint user_id FK "→ users"
        bigint employee_salary_id FK "→ employee_salaries"
        string payslip_number UK "رقم الكشف"
        decimal basic_salary "(10,2)"
        decimal total_allowances "(10,2)"
        decimal total_deductions "(10,2)"
        decimal gross_salary "(10,2)"
        decimal income_tax "(10,2)"
        decimal social_insurance "(10,2)"
        decimal net_salary "(10,2)"
        json allowances_breakdown "تفاصيل البدلات"
        json deductions_breakdown "تفاصيل الخصومات"
        json financial_transactions "المعاملات المالية"
        integer working_days "أيام العمل"
        integer absent_days "أيام الغياب"
        integer late_days "أيام التأخير"
        decimal overtime_hours "(5,2)"
        decimal overtime_amount "(10,2)"
        decimal late_deduction "(10,2)"
        decimal absent_deduction "(10,2)"
        decimal total_bonuses "(10,2)"
        decimal total_penalties "(10,2)"
        string status "pending/sent/viewed"
        boolean is_approved "معتمد؟"
        boolean is_locked "مقفل؟"
        timestamp sent_at
        timestamp viewed_at
        timestamp created_at
        timestamp updated_at
    }

    payroll_adjustments {
        bigint id PK
        bigint user_id FK "→ users"
        bigint payroll_run_id FK "→ payroll_runs"
        string type "bonus/deduction/adjustment"
        string reason "السبب"
        decimal amount "(10,2)"
        boolean is_recurring "متكررة؟"
        date effective_date "تاريخ السريان"
        bigint created_by FK "→ users"
        timestamp created_at
        timestamp updated_at
    }

    financial_transactions {
        bigint id PK
        bigint user_id FK "→ users"
        bigint payroll_run_id FK "→ payroll_runs"
        string type "allowance/deduction/bonus/penalty"
        string category "housing/transport/food/overtime/late/absent"
        string name "اسم المعاملة"
        decimal amount "(10,2)"
        string calculation_type "inside_payroll/outside_payroll"
        boolean is_taxable "خاضع للضريبة؟"
        boolean is_social_insurance "خاضع للتأمينات؟"
        boolean is_recurring "متكررة شهرياً؟"
        string status "pending/approved/processed/cancelled"
        date effective_date "تاريخ السريان"
        date end_date "تاريخ الانتهاء"
        text notes "ملاحظات"
        string source "manual/imported/system"
        bigint created_by FK "→ users"
        bigint approved_by FK "→ users"
        timestamp approved_at
        timestamp created_at
        timestamp updated_at
    }

    overtime_records {
        bigint id PK
        bigint user_id FK "→ users"
        bigint payroll_run_id FK "→ payroll_runs"
        date overtime_date "التاريخ"
        time start_time "وقت البداية"
        time end_time "وقت النهاية"
        decimal hours "عدد الساعات (5,2)"
        string overtime_type "regular/holiday/weekend"
        decimal rate_multiplier "المضاعف 1.5x/2x (3,2)"
        decimal hourly_rate "سعر الساعة (10,2)"
        decimal total_amount "المبلغ الإجمالي (10,2)"
        string status "pending/approved/processed/rejected"
        text reason "السبب"
        text notes "ملاحظات"
        bigint created_by FK "→ users"
        bigint approved_by FK "→ users"
        timestamp approved_at
        timestamp created_at
        timestamp updated_at
    }

    payroll_calculations {
        bigint id PK
        bigint payroll_run_id FK "→ payroll_runs"
        bigint user_id FK "→ users"
        string calculation_step "basic/allowances/deductions/tax/insurance/net"
        json calculation_data "تفاصيل الحساب"
        decimal amount "(10,2)"
        text notes
        timestamp created_at
        timestamp updated_at
    }

    payslip_approvals {
        bigint id PK
        bigint payslip_id FK "→ payslips"
        bigint approved_by FK "→ users"
        string action "approved/rejected/sent"
        text notes "ملاحظات"
        timestamp created_at
        timestamp updated_at
    }

    payroll_imports {
        bigint id PK
        string file_name "اسم الملف"
        string file_path "مسار الملف"
        string import_type "financial_transactions/overtime/adjustments"
        integer total_rows "إجمالي الصفوف"
        integer successful_rows "الناجحة"
        integer failed_rows "الفاشلة"
        json errors "الأخطاء"
        string status "processing/completed/failed"
        bigint imported_by FK "→ users"
        timestamp created_at
        timestamp updated_at
    }

    payroll_settings {
        bigint id PK
        string key UK "المفتاح"
        text value "القيمة"
        string type "string/number/boolean/json"
        text description "الوصف"
        timestamp created_at
        timestamp updated_at
    }

    %% ╔══════════════════════════════════════════════╗
    %% ║     MODULE 8: ATS & N8n AUTOMATION           ║
    %% ╚══════════════════════════════════════════════╝

    applicants {
        bigint id PK
        bigint company_id FK "→ companies"
        string name "الاسم"
        string email "البريد"
        string phone "الهاتف"
        string position "الوظيفة"
        string resume_path "مسار السيرة الذاتية"
        text cover_letter "خطاب التقديم"
        enum status "new/reviewing/shortlisted/interview/rejected/hired"
        string source "المصدر (automation)"
        text notes "ملاحظات"
        timestamp applied_at "تاريخ التقديم"
        timestamp reviewed_at "تاريخ المراجعة"
        bigint reviewed_by FK "→ users"
        decimal ai_score "تقييم AI (5,2)"
        decimal match_percentage "نسبة التطابق (5,2)"
        json ai_analysis "تحليل AI"
        json skills "المهارات"
        integer experience_years "سنوات الخبرة"
        string education "مستوى التعليم"
        decimal ranking_score "درجة الترتيب (8,2)"
        timestamp created_at
        timestamp updated_at
    }

    n8n_candidates {
        bigint id PK
        string full_name "الاسم الكامل (255)"
        string phone UK "رقم الهاتف (30)"
        timestamp created_at
    }

    n8n_jobs {
        bigint id PK
        string title "المسمى الوظيفي (255)"
        text description "الوصف"
        text requirements "المتطلبات"
        timestamp created_at
    }

    n8n_applications {
        bigint id PK
        bigint candidate_id FK "→ n8n_candidates"
        bigint job_id FK "→ n8n_jobs"
        longtext resume_text "نص السيرة الذاتية"
        string ats_status "حالة ATS (50)"
        integer overall_score "الدرجة الكلية"
        string recommendation "التوصية (20)"
        integer ats_score "درجة ATS"
        string status "الحالة (50)"
        timestamp created_at
    }

    n8n_ats_evaluations {
        bigint id PK
        bigint application_id FK "→ n8n_applications"
        bigint candidate_id FK "→ n8n_candidates"
        bigint job_id FK "→ n8n_jobs"
        string model "نموذج AI (120)"
        integer overall_score "الدرجة الكلية"
        integer skills_score "درجة المهارات"
        integer experience_score "درجة الخبرة"
        integer education_score "درجة التعليم"
        integer language_score "درجة اللغة"
        string recommendation "التوصية (20)"
        text strengths "نقاط القوة"
        text gaps "نقاط الضعف"
        text suggested_questions "أسئلة مقترحة"
        text summary "الملخص"
        json raw_json "نتيجة AI الخام"
        timestamp created_at
    }

    %% ╔══════════════════════════════════════════════╗
    %% ║     MODULE 9: LARAVEL SYSTEM TABLES          ║
    %% ╚══════════════════════════════════════════════╝

    cache {
        string key PK
        mediumtext value
        integer expiration
    }

    cache_locks {
        string key PK
        string owner
        integer expiration
    }

    jobs {
        bigint id PK
        string queue
        longtext payload
        tinyint attempts
        integer reserved_at
        integer available_at
        integer created_at
    }

    job_batches {
        string id PK
        string name
        integer total_jobs
        integer pending_jobs
        integer failed_jobs
        longtext failed_job_ids
        mediumtext options
        integer cancelled_at
        integer created_at
        integer finished_at
    }

    failed_jobs {
        bigint id PK
        string uuid UK
        text connection
        text queue
        longtext payload
        longtext exception
        timestamp failed_at
    }

    %% ╔══════════════════════════════════════════════════════════╗
    %% ║              ALL RELATIONSHIPS                          ║
    %% ╚══════════════════════════════════════════════════════════╝

    %% === Users & Auth ===
    companies ||--o{ users : "company_id (CASCADE)"
    users }o--o| users : "manager_id (SET NULL)"
    users ||--o{ sessions : "user_id"

    %% === Permissions ===
    permissions ||--o{ model_has_permissions : "permission_id (CASCADE)"
    permissions ||--o{ role_has_permissions : "permission_id (CASCADE)"
    roles ||--o{ model_has_roles : "role_id (CASCADE)"
    roles ||--o{ role_has_permissions : "role_id (CASCADE)"

    %% === Documents ===
    users ||--o{ document_folders : "user_id (CASCADE)"
    users ||--o{ documents : "user_id (CASCADE)"
    document_folders }o--o| document_folders : "parent_id (CASCADE)"
    document_folders ||--o{ documents : "folder_id (SET NULL)"
    documents }o--o| documents : "parent_version_id (SET NULL)"
    documents ||--o{ document_access : "document_id (CASCADE)"
    document_folders ||--o{ document_access : "folder_id (CASCADE)"
    users ||--o{ document_access : "user_id (CASCADE)"
    documents ||--o{ document_logs : "document_id (CASCADE)"
    users ||--o{ document_logs : "user_id (CASCADE)"

    %% === Employee Documents ===
    users ||--o{ employee_documents : "employee_id (CASCADE)"
    employee_documents ||--o{ employee_document_access : "document_id (CASCADE)"
    users ||--o{ employee_document_access : "user_id (CASCADE)"
    employee_documents ||--o{ employee_document_logs : "document_id (CASCADE)"
    users ||--o{ employee_document_logs : "user_id (CASCADE)"

    %% === OCR ===
    users ||--o{ ocr_history : "user_id (CASCADE)"

    %% === Attendance ===
    users ||--o{ attendances : "user_id (CASCADE)"
    attendances }o--o| work_locations : "work_location_id"
    users ||--o{ leave_requests : "user_id (CASCADE)"
    users ||--o{ leave_balances : "user_id (CASCADE)"
    users ||--o{ work_schedules : "user_id (CASCADE)"

    %% === Tasks ===
    users ||--o{ tasks : "assigned_to (CASCADE)"
    tasks ||--o{ subtasks : "task_id (CASCADE)"
    tasks ||--o{ task_comments : "task_id (CASCADE)"
    users ||--o{ task_comments : "user_id (CASCADE)"
    tasks ||--o{ task_attachments : "task_id (CASCADE)"
    tasks ||--o{ task_time_logs : "task_id (CASCADE)"
    users ||--o{ task_time_logs : "user_id (CASCADE)"
    tasks ||--o{ time_extension_requests : "task_id (CASCADE)"
    users ||--o{ time_extension_requests : "user_id (CASCADE)"

    %% === Communication ===
    users ||--o{ chat_messages : "user_id (CASCADE)"
    users ||--o{ notifications : "user_id (CASCADE)"
    users ||--o{ calendar_events : "created_by (CASCADE)"
    calendar_events ||--o{ calendar_event_user : "calendar_event_id (CASCADE)"
    users ||--o{ calendar_event_user : "user_id (CASCADE)"

    %% === Payroll ===
    salary_templates ||--o{ salary_allowances : "template_id (CASCADE)"
    salary_templates ||--o{ salary_deductions : "template_id (CASCADE)"
    users ||--o{ employee_salaries : "user_id (CASCADE)"
    salary_templates ||--o{ employee_salaries : "template_id (SET NULL)"
    employee_salaries ||--o{ employee_allowances : "employee_salary_id (CASCADE)"
    employee_salaries ||--o{ employee_deductions : "employee_salary_id (CASCADE)"
    payroll_runs ||--o{ payslips : "payroll_run_id (CASCADE)"
    users ||--o{ payslips : "user_id (CASCADE)"
    employee_salaries ||--o{ payslips : "employee_salary_id (CASCADE)"
    payslips ||--o{ payslip_approvals : "payslip_id (CASCADE)"
    users ||--o{ payroll_adjustments : "user_id (CASCADE)"
    payroll_runs ||--o{ payroll_adjustments : "payroll_run_id (CASCADE)"
    users ||--o{ financial_transactions : "user_id (CASCADE)"
    payroll_runs ||--o{ financial_transactions : "payroll_run_id (SET NULL)"
    users ||--o{ overtime_records : "user_id (CASCADE)"
    payroll_runs ||--o{ overtime_records : "payroll_run_id (SET NULL)"
    payroll_runs ||--o{ payroll_calculations : "payroll_run_id (CASCADE)"
    users ||--o{ payroll_calculations : "user_id (CASCADE)"
    users ||--o{ payroll_imports : "imported_by (CASCADE)"

    %% === ATS ===
    companies ||--o{ applicants : "company_id (CASCADE)"
    n8n_candidates ||--o{ n8n_applications : "candidate_id (CASCADE)"
    n8n_jobs ||--o{ n8n_applications : "job_id (CASCADE)"
    n8n_applications ||--o{ n8n_ats_evaluations : "application_id (CASCADE)"
    n8n_candidates ||--o{ n8n_ats_evaluations : "candidate_id (CASCADE)"
    n8n_jobs ||--o{ n8n_ats_evaluations : "job_id (CASCADE)"
```

---

## 📊 ملخص الوحدات

| الوحدة | عدد الجداول | الوصف |
|--------|------------|-------|
| 1. المستخدمين والمصادقة | 5 | users, companies, otps, sessions, password_reset_tokens |
| 2. الصلاحيات (Spatie) | 5 | permissions, roles, model_has_permissions, model_has_roles, role_has_permissions |
| 3. المستندات | 8 | document_folders, documents, document_access, document_logs, employee_documents, employee_document_access, employee_document_logs, ocr_history |
| 4. الحضور والانصراف | 6 | attendances, leave_requests, leave_balances, work_schedules, attendance_settings, work_locations |
| 5. إدارة المهام | 6 | tasks, subtasks, task_comments, task_attachments, task_time_logs, time_extension_requests |
| 6. التواصل | 4 | chat_messages, notifications, calendar_events, calendar_event_user |
| 7. الرواتب | 16 | salary_templates, salary_allowances, salary_deductions, country_tax_rules, employee_salaries, employee_allowances, employee_deductions, payroll_runs, payslips, payroll_adjustments, financial_transactions, overtime_records, payroll_calculations, payslip_approvals, payroll_imports, payroll_settings |
| 8. التوظيف ATS/N8n | 5 | applicants, n8n_candidates, n8n_jobs, n8n_applications, n8n_ats_evaluations |
| 9. Laravel النظامية | 5 | cache, cache_locks, jobs, job_batches, failed_jobs |
| **الإجمالي** | **60** | |

---

## 🔗 ملخص العلاقات (Foreign Keys)

| # | من (Table) | الحقل | إلى (Table) | نوع العلاقة | On Delete |
|---|------------|-------|-------------|-------------|-----------|
| 1 | users | company_id | companies | Many-to-One | CASCADE |
| 2 | users | manager_id | users | Self-reference | SET NULL |
| 3 | sessions | user_id | users | Many-to-One | - |
| 4 | document_folders | user_id | users | Many-to-One | CASCADE |
| 5 | document_folders | parent_id | document_folders | Self-reference | CASCADE |
| 6 | document_folders | created_by | users | Many-to-One | SET NULL |
| 7 | documents | user_id | users | Many-to-One | CASCADE |
| 8 | documents | uploaded_by | users | Many-to-One | SET NULL |
| 9 | documents | folder_id | document_folders | Many-to-One | SET NULL |
| 10 | documents | parent_version_id | documents | Self-reference | SET NULL |
| 11 | document_access | folder_id | document_folders | Many-to-One | CASCADE |
| 12 | document_access | document_id | documents | Many-to-One | CASCADE |
| 13 | document_access | user_id | users | Many-to-One | CASCADE |
| 14 | document_access | granted_by | users | Many-to-One | CASCADE |
| 15 | document_logs | document_id | documents | Many-to-One | CASCADE |
| 16 | document_logs | user_id | users | Many-to-One | CASCADE |
| 17 | employee_documents | employee_id | users | Many-to-One | CASCADE |
| 18 | employee_documents | uploaded_by | users | Many-to-One | - |
| 19 | employee_documents | reviewed_by | users | Many-to-One | - |
| 20 | employee_document_access | document_id | employee_documents | Many-to-One | CASCADE |
| 21 | employee_document_access | user_id | users | Many-to-One | CASCADE |
| 22 | employee_document_access | granted_by | users | Many-to-One | - |
| 23 | employee_document_logs | document_id | employee_documents | Many-to-One | CASCADE |
| 24 | employee_document_logs | user_id | users | Many-to-One | - |
| 25 | ocr_history | user_id | users | Many-to-One | CASCADE |
| 26 | attendances | user_id | users | Many-to-One | CASCADE |
| 27 | attendances | work_location_id | work_locations | Many-to-One | - |
| 28 | leave_requests | user_id | users | Many-to-One | CASCADE |
| 29 | leave_requests | approved_by | users | Many-to-One | SET NULL |
| 30 | leave_balances | user_id | users | Many-to-One | CASCADE |
| 31 | work_schedules | user_id | users | Many-to-One | CASCADE |
| 32 | tasks | assigned_to | users | Many-to-One | CASCADE |
| 33 | tasks | assigned_by | users | Many-to-One | CASCADE |
| 34 | subtasks | task_id | tasks | Many-to-One | CASCADE |
| 35 | task_comments | task_id | tasks | Many-to-One | CASCADE |
| 36 | task_comments | user_id | users | Many-to-One | CASCADE |
| 37 | task_attachments | task_id | tasks | Many-to-One | CASCADE |
| 38 | task_attachments | uploaded_by | users | Many-to-One | CASCADE |
| 39 | task_time_logs | task_id | tasks | Many-to-One | CASCADE |
| 40 | task_time_logs | user_id | users | Many-to-One | CASCADE |
| 41 | time_extension_requests | task_id | tasks | Many-to-One | CASCADE |
| 42 | time_extension_requests | user_id | users | Many-to-One | CASCADE |
| 43 | time_extension_requests | reviewed_by | users | Many-to-One | SET NULL |
| 44 | chat_messages | user_id | users | Many-to-One | CASCADE |
| 45 | chat_messages | receiver_id | users | Many-to-One | CASCADE |
| 46 | notifications | user_id | users | Many-to-One | CASCADE |
| 47 | calendar_events | created_by | users | Many-to-One | CASCADE |
| 48 | calendar_event_user | calendar_event_id | calendar_events | Pivot | CASCADE |
| 49 | calendar_event_user | user_id | users | Pivot | CASCADE |
| 50 | salary_allowances | template_id | salary_templates | Many-to-One | CASCADE |
| 51 | salary_deductions | template_id | salary_templates | Many-to-One | CASCADE |
| 52 | employee_salaries | user_id | users | Many-to-One | CASCADE |
| 53 | employee_salaries | template_id | salary_templates | Many-to-One | SET NULL |
| 54 | employee_allowances | employee_salary_id | employee_salaries | Many-to-One | CASCADE |
| 55 | employee_deductions | employee_salary_id | employee_salaries | Many-to-One | CASCADE |
| 56 | payroll_runs | approved_by | users | Many-to-One | SET NULL |
| 57 | payroll_runs | calculated_by | users | Many-to-One | SET NULL |
| 58 | payslips | payroll_run_id | payroll_runs | Many-to-One | CASCADE |
| 59 | payslips | user_id | users | Many-to-One | CASCADE |
| 60 | payslips | employee_salary_id | employee_salaries | Many-to-One | CASCADE |
| 61 | payslip_approvals | payslip_id | payslips | Many-to-One | CASCADE |
| 62 | payslip_approvals | approved_by | users | Many-to-One | CASCADE |
| 63 | payroll_adjustments | user_id | users | Many-to-One | CASCADE |
| 64 | payroll_adjustments | payroll_run_id | payroll_runs | Many-to-One | CASCADE |
| 65 | payroll_adjustments | created_by | users | Many-to-One | CASCADE |
| 66 | financial_transactions | user_id | users | Many-to-One | CASCADE |
| 67 | financial_transactions | payroll_run_id | payroll_runs | Many-to-One | SET NULL |
| 68 | financial_transactions | created_by | users | Many-to-One | CASCADE |
| 69 | financial_transactions | approved_by | users | Many-to-One | SET NULL |
| 70 | overtime_records | user_id | users | Many-to-One | CASCADE |
| 71 | overtime_records | payroll_run_id | payroll_runs | Many-to-One | SET NULL |
| 72 | overtime_records | created_by | users | Many-to-One | CASCADE |
| 73 | overtime_records | approved_by | users | Many-to-One | SET NULL |
| 74 | payroll_calculations | payroll_run_id | payroll_runs | Many-to-One | CASCADE |
| 75 | payroll_calculations | user_id | users | Many-to-One | CASCADE |
| 76 | payroll_imports | imported_by | users | Many-to-One | CASCADE |
| 77 | applicants | company_id | companies | Many-to-One | CASCADE |
| 78 | applicants | reviewed_by | users | Many-to-One | SET NULL |
| 79 | n8n_applications | candidate_id | n8n_candidates | Many-to-One | CASCADE |
| 80 | n8n_applications | job_id | n8n_jobs | Many-to-One | CASCADE |
| 81 | n8n_ats_evaluations | application_id | n8n_applications | Many-to-One | CASCADE |
| 82 | n8n_ats_evaluations | candidate_id | n8n_candidates | Many-to-One | CASCADE |
| 83 | n8n_ats_evaluations | job_id | n8n_jobs | Many-to-One | CASCADE |
| 84 | model_has_permissions | permission_id | permissions | Many-to-Many | CASCADE |
| 85 | model_has_roles | role_id | roles | Many-to-Many | CASCADE |
| 86 | role_has_permissions | permission_id | permissions | Many-to-Many | CASCADE |
| 87 | role_has_permissions | role_id | roles | Many-to-Many | CASCADE |

---

## 📌 Unique Constraints

| Table | الحقول | الوصف |
|-------|--------|-------|
| users | username | اسم مستخدم فريد |
| users | email | بريد إلكتروني فريد |
| companies | join_code | كود انضمام فريد |
| companies | slug | Slug فريد |
| attendances | user_id + date | سجل واحد يومياً لكل موظف |
| leave_balances | user_id + year | رصيد واحد سنوياً لكل موظف |
| document_access | folder_id + user_id | صلاحية واحدة لكل مستخدم لكل مجلد |
| document_access | document_id + user_id | صلاحية واحدة لكل مستخدم لكل مستند |
| employee_document_access | document_id + user_id + permission | صلاحية فريدة |
| calendar_event_user | calendar_event_id + user_id | حضور واحد لكل مستخدم لكل حدث |
| payslips | payslip_number | رقم كشف راتب فريد |
| permissions | name + guard_name | صلاحية فريدة |
| roles | name + guard_name | دور فريد |
| n8n_candidates | phone | رقم هاتف فريد |

---

> **ملاحظة**: لعرض هذا الرسم البياني، انسخ كود Mermaid وألصقه في:
> - [Mermaid Live Editor](https://mermaid.live/)
> - [Mermaid Chart](https://www.mermaidchart.com/)
> - أي أداة تدعم Mermaid مثل GitHub, GitLab, Notion, VS Code
