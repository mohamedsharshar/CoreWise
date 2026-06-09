# Database Entity Relationship Diagram (ERD)

This ERD represents the current state of the database after removing unused tables. You can copy the code below and paste it into [Mermaid Live Editor](https://mermaid.live/) or any markdown viewer that supports Mermaid.

``mermaid
erDiagram

  applicants {
    bigint id
    bigint company_id
    varchar name
    varchar email
    varchar phone
    varchar position
    varchar resume_path
    text cover_letter
    enum status
    varchar source
    text notes
    timestamp applied_at
    timestamp reviewed_at
    bigint reviewed_by
    decimal ai_score
    decimal match_percentage
    json ai_analysis
    json skills
    int experience_years
    varchar education
    decimal ranking_score
    timestamp created_at
    timestamp updated_at
  }

  asset_assignments {
    bigint id
    bigint asset_id
    bigint user_id
    bigint assigned_by
    timestamp assigned_at
    timestamp returned_at
    varchar condition_on_return
    text notes
    timestamp created_at
    timestamp updated_at
    timestamp deleted_at
  }

  assets {
    bigint id
    bigint company_id
    varchar name
    varchar serial_number
    varchar asset_type
    date purchase_date
    date warranty_expiry
    bigint assigned_to
    varchar status
    varchar location
    text notes
    bigint created_by
    timestamp created_at
    timestamp updated_at
    timestamp deleted_at
  }

  attendance_settings {
    bigint id
    varchar key
    text value
    varchar type
    text description
    timestamp created_at
    timestamp updated_at
  }

  attendances {
    bigint id
    bigint user_id
    date date
    datetime check_in_time
    datetime check_out_time
    decimal total_hours
    int late_minutes
    int early_leave_minutes
    decimal overtime_hours
    tinyint is_absent
    tinyint is_late
    tinyint is_early_leave
    tinyint has_overtime
    enum status
    varchar check_in_ip
    varchar check_out_ip
    varchar check_in_location
    decimal check_in_latitude
    decimal check_in_longitude
    varchar check_out_location
    decimal check_out_latitude
    decimal check_out_longitude
    bigint work_location_id
    text notes
    timestamp created_at
    timestamp updated_at
  }

  calendar_event_user {
    bigint id
    bigint calendar_event_id
    bigint user_id
    timestamp created_at
    timestamp updated_at
  }

  calendar_events {
    bigint id
    varchar title
    varchar type
    text description
    date date
    time start_time
    time end_time
    varchar location
    tinyint is_online
    varchar meeting_link
    varchar color
    bigint created_by
    timestamp created_at
    timestamp updated_at
    timestamp deleted_at
  }

  chat_messages {
    bigint id
    bigint user_id
    bigint receiver_id
    bigint reply_to_id
    bigint forwarded_from_message_id
    text message
    varchar attachment_path
    varchar attachment_type
    varchar attachment_name
    int attachment_size
    tinyint is_read
    timestamp read_at
    timestamp deleted_by_sender_at
    timestamp deleted_by_receiver_at
    timestamp deleted_for_everyone_at
    bigint deleted_for_everyone_by
    timestamp created_at
    timestamp updated_at
  }

  companies {
    bigint id
    varchar name
    varchar slug
    varchar name_en
    varchar join_code
    varchar email
    varchar phone
    varchar website
    text address
    varchar logo
    varchar industry
    int employee_count
    tinyint is_active
    timestamp created_at
    timestamp updated_at
  }

  country_tax_rules {
    bigint id
    varchar country_code
    varchar country_name
    decimal tax_threshold
    json tax_brackets
    decimal social_insurance_employee
    decimal social_insurance_employer
    tinyint has_wps
    tinyint has_gosi
    text notes
    timestamp created_at
    timestamp updated_at
  }

  disciplinary_actions {
    bigint id
    bigint company_id
    bigint employee_id
    bigint action_by
    varchar action_type
    varchar violation_type
    text description
    varchar status
    timestamp acknowledged_at
    text employee_notes
    int suspension_days
    date suspension_start_date
    date suspension_end_date
    text hr_notes
    tinyint is_immediate
    timestamp created_at
    timestamp updated_at
    timestamp deleted_at
  }

  document_access {
    bigint id
    bigint folder_id
    bigint document_id
    bigint user_id
    bigint granted_by
    enum permission
    timestamp created_at
    timestamp updated_at
  }

  document_folders {
    bigint id
    bigint user_id
    bigint parent_id
    bigint created_by
    varchar name
    varchar slug
    text description
    varchar color
    varchar icon
    int order
    tinyint is_system
    timestamp created_at
    timestamp updated_at
  }

  document_logs {
    bigint id
    bigint document_id
    bigint user_id
    varchar action
    text description
    json old_values
    json new_values
    varchar ip_address
    text user_agent
    timestamp created_at
    timestamp updated_at
  }

  documents {
    bigint id
    bigint user_id
    bigint uploaded_by
    bigint folder_id
    varchar name
    varchar file_name
    varchar file_path
    varchar file_type
    varchar mime_type
    enum category
    int version
    bigint parent_version_id
    int file_size
    text description
    timestamp created_at
    timestamp updated_at
  }

  employee_allowances {
    bigint id
    bigint employee_salary_id
    varchar name
    varchar type
    decimal amount
    tinyint is_taxable
    tinyint is_social_insurance
    timestamp created_at
    timestamp updated_at
  }

  employee_deductions {
    bigint id
    bigint employee_salary_id
    varchar name
    varchar type
    decimal amount
    tinyint is_mandatory
    timestamp created_at
    timestamp updated_at
  }

  employee_document_access {
    bigint id
    bigint document_id
    bigint user_id
    enum permission
    bigint granted_by
    timestamp created_at
    timestamp updated_at
  }

  employee_document_logs {
    bigint id
    bigint document_id
    bigint user_id
    varchar action
    text description
    json old_values
    json new_values
    varchar ip_address
    varchar user_agent
    timestamp created_at
    timestamp updated_at
  }

  employee_documents {
    bigint id
    bigint employee_id
    varchar title
    varchar document_type
    text description
    varchar file_path
    varchar file_name
    varchar file_type
    int file_size
    enum status
    date issue_date
    date expiry_date
    text rejection_reason
    bigint uploaded_by
    bigint reviewed_by
    timestamp reviewed_at
    timestamp created_at
    timestamp updated_at
    timestamp deleted_at
  }

  employee_onboarding_tasks {
    bigint id
    bigint employee_onboarding_id
    bigint template_item_id
    varchar title
    text description
    tinyint is_required
    tinyint is_completed
    timestamp completed_at
    bigint completed_by
    text notes
    smallint order
    timestamp created_at
    timestamp updated_at
  }

  employee_onboardings {
    bigint id
    bigint company_id
    bigint employee_id
    bigint template_id
    varchar type
    varchar status
    date start_date
    date completed_date
    bigint assigned_by
    text notes
    timestamp created_at
    timestamp updated_at
    timestamp deleted_at
  }

  employee_salaries {
    bigint id
    bigint user_id
    bigint template_id
    decimal basic_salary
    decimal gross_salary
    decimal net_salary
    decimal total_allowances
    decimal total_deductions
    decimal income_tax
    decimal social_insurance
    varchar currency
    varchar payment_method
    varchar bank_name
    varchar bank_account
    varchar iban
    date effective_date
    tinyint is_active
    timestamp created_at
    timestamp updated_at
  }

  financial_transactions {
    bigint id
    bigint user_id
    bigint payroll_run_id
    varchar type
    varchar category
    varchar name
    decimal amount
    varchar calculation_type
    tinyint is_taxable
    tinyint is_social_insurance
    tinyint is_recurring
    varchar status
    date effective_date
    date end_date
    text notes
    varchar source
    bigint created_by
    bigint approved_by
    timestamp approved_at
    timestamp created_at
    timestamp updated_at
  }

  hr_letters {
    bigint id
    bigint company_id
    bigint employee_id
    bigint issued_by
    enum letter_type
    text content
    enum status
    timestamp issued_at
    text notes
    timestamp created_at
    timestamp updated_at
  }

  leave_balances {
    bigint id
    bigint user_id
    int year
    decimal annual_leave
    decimal sick_leave
    decimal personal_leave
    decimal travel_allowance
    decimal annual_used
    decimal sick_used
    decimal personal_used
    decimal travel_used
    timestamp created_at
    timestamp updated_at
  }

  leave_requests {
    bigint id
    bigint user_id
    enum leave_type
    date start_date
    date end_date
    decimal days_count
    decimal total_days
    text reason
    varchar attachment
    enum status
    bigint approved_by
    timestamp approved_at
    text rejection_reason
    timestamp created_at
    timestamp updated_at
  }

  n8n_applications {
    bigint id
    bigint candidate_id
    bigint job_id
    int applicant_id
    longtext resume_text
    varchar ats_status
    int overall_score
    varchar recommendation
    timestamp created_at
    int ats_score
    varchar status
  }

  n8n_ats_evaluations {
    bigint id
    bigint application_id
    bigint candidate_id
    bigint job_id
    int applicant_id
    varchar model
    int overall_score
    int skills_score
    int experience_score
    int education_score
    int language_score
    varchar recommendation
    int match_percentage
    text strengths
    text gaps
    text suggested_questions
    text summary
    json raw_json
    timestamp created_at
  }

  n8n_attendance_monthly_reports {
    bigint id
    bigint company_id
    bigint admin_id
    varchar month
    varchar trigger_source
    json report_json
    timestamp created_at
  }

  n8n_candidates {
    bigint id
    varchar full_name
    varchar phone
    varchar email
    timestamp created_at
  }

  n8n_jobs {
    bigint id
    varchar title
    text description
    text requirements
    timestamp created_at
  }

  notifications {
    bigint id
    bigint user_id
    varchar type
    varchar title
    text message
    varchar icon
    varchar link
    tinyint is_read
    timestamp read_at
    timestamp created_at
    timestamp updated_at
  }

  ocr_history {
    bigint id
    bigint user_id
    varchar file_name
    varchar file_type
    text extracted_text
    int file_size
    timestamp created_at
    timestamp updated_at
  }

  onboarding_template_items {
    bigint id
    bigint template_id
    varchar title
    text description
    tinyint is_required
    smallint order
    timestamp created_at
    timestamp updated_at
  }

  onboarding_templates {
    bigint id
    bigint company_id
    varchar title
    varchar type
    text description
    bigint created_by
    tinyint is_active
    timestamp created_at
    timestamp updated_at
    timestamp deleted_at
  }

  otps {
    bigint id
    varchar email
    varchar otp
    enum type
    tinyint verified
    timestamp expires_at
    timestamp created_at
    timestamp updated_at
  }

  overtime_records {
    bigint id
    bigint user_id
    bigint payroll_run_id
    date overtime_date
    time start_time
    time end_time
    decimal hours
    varchar overtime_type
    decimal rate_multiplier
    decimal hourly_rate
    decimal total_amount
    varchar status
    text reason
    text notes
    bigint created_by
    bigint approved_by
    timestamp approved_at
    timestamp created_at
    timestamp updated_at
  }

  payroll_runs {
    bigint id
    varchar period
    varchar branch
    varchar department
    date start_date
    date end_date
    date payment_date
    varchar status
    tinyint include_pending_transactions
    tinyint move_pending_to_next_month
    decimal total_gross
    decimal total_net
    decimal total_tax
    decimal total_insurance
    int employee_count
    bigint approved_by
    timestamp approved_at
    timestamp calculated_at
    text notes
    json calculation_summary
    timestamp created_at
    timestamp updated_at
    bigint calculated_by
  }

  payslips {
    bigint id
    bigint payroll_run_id
    bigint user_id
    bigint employee_salary_id
    varchar payslip_number
    decimal basic_salary
    decimal total_allowances
    decimal total_deductions
    decimal gross_salary
    decimal income_tax
    decimal social_insurance
    decimal net_salary
    json allowances_breakdown
    json deductions_breakdown
    json financial_transactions
    int working_days
    int absent_days
    int late_days
    decimal overtime_hours
    decimal overtime_amount
    decimal total_bonuses
    decimal total_penalties
    decimal late_deduction
    decimal absent_deduction
    varchar status
    tinyint is_approved
    tinyint is_locked
    timestamp sent_at
    timestamp viewed_at
    timestamp created_at
    timestamp updated_at
  }

  permissions {
    bigint id
    varchar name
    varchar guard_name
    timestamp created_at
    timestamp updated_at
  }

  roles {
    bigint id
    varchar name
    varchar guard_name
    timestamp created_at
    timestamp updated_at
  }

  salary_allowances {
    bigint id
    bigint template_id
    varchar name
    varchar type
    decimal amount
    tinyint is_taxable
    tinyint is_social_insurance
    timestamp created_at
    timestamp updated_at
  }

  salary_deductions {
    bigint id
    bigint template_id
    varchar name
    varchar type
    decimal amount
    tinyint is_mandatory
    timestamp created_at
    timestamp updated_at
  }

  salary_templates {
    bigint id
    varchar name
    varchar job_title
    varchar department
    varchar country_code
    decimal basic_salary
    text description
    tinyint is_active
    timestamp created_at
    timestamp updated_at
  }

  social_accounts {
    bigint id
    bigint user_id
    varchar provider
    varchar provider_user_id
    varchar email
    varchar name
    varchar nickname
    text avatar
    timestamp created_at
    timestamp updated_at
  }

  subtasks {
    bigint id
    bigint task_id
    varchar title
    tinyint is_completed
    int order
    timestamp created_at
    timestamp updated_at
  }

  task_attachments {
    bigint id
    bigint task_id
    bigint uploaded_by
    varchar file_name
    varchar file_path
    varchar file_type
    int file_size
    timestamp created_at
    timestamp updated_at
  }

  task_comments {
    bigint id
    bigint task_id
    bigint user_id
    text comment
    timestamp created_at
    timestamp updated_at
  }

  task_time_logs {
    bigint id
    bigint task_id
    bigint user_id
    timestamp started_at
    timestamp ended_at
    int duration_seconds
    text note
    timestamp created_at
    timestamp updated_at
  }

  tasks {
    bigint id
    varchar title
    text description
    bigint assigned_to
    bigint assigned_by
    enum priority
    enum status
    int order
    date due_date
    decimal estimated_hours
    decimal actual_hours
    int progress
    varchar category
    json tags
    timestamp started_at
    timestamp completed_at
    tinyint timer_running
    timestamp timer_started_at
    int total_time_seconds
    timestamp created_at
    timestamp updated_at
  }

  time_extension_requests {
    bigint id
    bigint task_id
    bigint user_id
    decimal requested_hours
    text reason
    enum status
    bigint reviewed_by
    timestamp reviewed_at
    text review_notes
    timestamp created_at
    timestamp updated_at
  }

  users {
    bigint id
    bigint company_id
    varchar name
    varchar name_en
    varchar username
    varchar email
    varchar role
    varchar avatar
    timestamp email_verified_at
    varchar password
    varchar remember_token
    timestamp created_at
    timestamp updated_at
    date birth_date
    varchar nationality
    enum gender
    enum marital_status
    varchar national_id
    varchar phone
    varchar phone_secondary
    varchar linkedin
    varchar city
    varchar district
    varchar street
    varchar building_number
    varchar zip_code
    varchar country
    varchar job_title
    varchar job_title_en
    varchar department
    varchar employee_id
    date hire_date
    enum employment_type
    enum employment_status
    bigint manager_id
    decimal salary
    varchar salary_currency
    int vacation_balance
    json skills
    text bio
  }

  work_locations {
    bigint id
    varchar name
    text address
    decimal latitude
    decimal longitude
    int radius_meters
    tinyint is_active
    timestamp created_at
    timestamp updated_at
  }

  work_schedules {
    bigint id
    bigint user_id
    tinyint day_of_week
    time start_time
    time end_time
    tinyint is_working_day
    timestamp created_at
    timestamp updated_at
  }

  applicants }|--|| companies : "company_id"
  applicants }|--|| users : "reviewed_by"
  asset_assignments }|--|| assets : "asset_id"
  attendances }|--|| users : "user_id"
  calendar_event_user }|--|| calendar_events : "calendar_event_id"
  calendar_event_user }|--|| users : "user_id"
  calendar_events }|--|| users : "created_by"
  chat_messages }|--|| users : "deleted_for_everyone_by"
  chat_messages }|--|| chat_messages : "forwarded_from_message_id"
  chat_messages }|--|| users : "receiver_id"
  chat_messages }|--|| chat_messages : "reply_to_id"
  chat_messages }|--|| users : "user_id"
  disciplinary_actions }|--|| users : "employee_id"
  document_access }|--|| documents : "document_id"
  document_access }|--|| document_folders : "folder_id"
  document_access }|--|| users : "granted_by"
  document_access }|--|| users : "user_id"
  document_folders }|--|| users : "created_by"
  document_folders }|--|| document_folders : "parent_id"
  document_folders }|--|| users : "user_id"
  document_logs }|--|| documents : "document_id"
  document_logs }|--|| users : "user_id"
  documents }|--|| document_folders : "folder_id"
  documents }|--|| documents : "parent_version_id"
  documents }|--|| users : "uploaded_by"
  documents }|--|| users : "user_id"
  employee_allowances }|--|| employee_salaries : "employee_salary_id"
  employee_deductions }|--|| employee_salaries : "employee_salary_id"
  employee_document_access }|--|| employee_documents : "document_id"
  employee_document_access }|--|| users : "granted_by"
  employee_document_access }|--|| users : "user_id"
  employee_document_logs }|--|| employee_documents : "document_id"
  employee_document_logs }|--|| users : "user_id"
  employee_documents }|--|| users : "employee_id"
  employee_documents }|--|| users : "reviewed_by"
  employee_documents }|--|| users : "uploaded_by"
  employee_onboarding_tasks }|--|| employee_onboardings : "employee_onboarding_id"
  employee_onboarding_tasks }|--|| onboarding_template_items : "template_item_id"
  employee_onboardings }|--|| users : "employee_id"
  employee_onboardings }|--|| onboarding_templates : "template_id"
  employee_salaries }|--|| salary_templates : "template_id"
  employee_salaries }|--|| users : "user_id"
  financial_transactions }|--|| users : "approved_by"
  financial_transactions }|--|| users : "created_by"
  financial_transactions }|--|| payroll_runs : "payroll_run_id"
  financial_transactions }|--|| users : "user_id"
  hr_letters }|--|| companies : "company_id"
  hr_letters }|--|| users : "employee_id"
  hr_letters }|--|| users : "issued_by"
  leave_balances }|--|| users : "user_id"
  leave_requests }|--|| users : "approved_by"
  leave_requests }|--|| users : "user_id"
  n8n_applications }|--|| n8n_candidates : "candidate_id"
  n8n_applications }|--|| n8n_jobs : "job_id"
  n8n_ats_evaluations }|--|| n8n_applications : "application_id"
  n8n_ats_evaluations }|--|| n8n_candidates : "candidate_id"
  n8n_ats_evaluations }|--|| n8n_jobs : "job_id"
  notifications }|--|| users : "user_id"
  ocr_history }|--|| users : "user_id"
  onboarding_template_items }|--|| onboarding_templates : "template_id"
  overtime_records }|--|| users : "approved_by"
  overtime_records }|--|| users : "created_by"
  overtime_records }|--|| payroll_runs : "payroll_run_id"
  overtime_records }|--|| users : "user_id"
  payroll_runs }|--|| users : "approved_by"
  payroll_runs }|--|| users : "calculated_by"
  payslips }|--|| employee_salaries : "employee_salary_id"
  payslips }|--|| payroll_runs : "payroll_run_id"
  payslips }|--|| users : "user_id"
  salary_allowances }|--|| salary_templates : "template_id"
  salary_deductions }|--|| salary_templates : "template_id"
  social_accounts }|--|| users : "user_id"
  subtasks }|--|| tasks : "task_id"
  task_attachments }|--|| tasks : "task_id"
  task_attachments }|--|| users : "uploaded_by"
  task_comments }|--|| tasks : "task_id"
  task_comments }|--|| users : "user_id"
  task_time_logs }|--|| tasks : "task_id"
  task_time_logs }|--|| users : "user_id"
  tasks }|--|| users : "assigned_by"
  tasks }|--|| users : "assigned_to"
  time_extension_requests }|--|| users : "reviewed_by"
  time_extension_requests }|--|| tasks : "task_id"
  time_extension_requests }|--|| users : "user_id"
  users }|--|| companies : "company_id"
  users }|--|| users : "manager_id"
  work_schedules }|--|| users : "user_id"
``
