# Database DBML

This ERD represents the current state of the database, generated in DBML format. You can copy the code below and paste it into [dbdiagram.io](https://dbdiagram.io/) to visualize the relationships.

``dbml
Table financial_statements {
}

Table ir_managers {
}

Table meeting_minutes {
}

Table permissions {
  id bigint
  name varchar
  guard_name varchar
  created_at timestamp
  updated_at timestamp
}

Table roles {
  id bigint
  name varchar
  guard_name varchar
  created_at timestamp
  updated_at timestamp
}

Table users {
  id bigint
  company_id bigint
  name varchar
  name_en varchar
  username varchar
  email varchar
  role varchar
  avatar varchar
  email_verified_at timestamp
  password varchar
  remember_token varchar
  created_at timestamp
  updated_at timestamp
  birth_date date
  nationality varchar
  gender enum
  marital_status enum
  national_id varchar
  phone varchar
  phone_secondary varchar
  linkedin varchar
  city varchar
  district varchar
  street varchar
  building_number varchar
  zip_code varchar
  country varchar
  job_title varchar
  job_title_en varchar
  department varchar
  employee_id varchar
  hire_date date
  employment_type enum
  employment_status enum
  manager_id bigint
  salary decimal
  salary_currency varchar
  vacation_balance int
  skills json
  bio text
}

Table faculties {
}

Table faculty_finances {
}

Table fee_types {
}

Table grades {
}

Table graduate_receipts {
}

Table ratings {
}

Table student_discounts {
}

Table students {
}

Table terms {
}

Table users {
  id bigint
  company_id bigint
  name varchar
  name_en varchar
  username varchar
  email varchar
  role varchar
  avatar varchar
  email_verified_at timestamp
  password varchar
  remember_token varchar
  created_at timestamp
  updated_at timestamp
  birth_date date
  nationality varchar
  gender enum
  marital_status enum
  national_id varchar
  phone varchar
  phone_secondary varchar
  linkedin varchar
  city varchar
  district varchar
  street varchar
  building_number varchar
  zip_code varchar
  country varchar
  job_title varchar
  job_title_en varchar
  department varchar
  employee_id varchar
  hire_date date
  employment_type enum
  employment_status enum
  manager_id bigint
  salary decimal
  salary_currency varchar
  vacation_balance int
  skills json
  bio text
}

Table years {
}

Table applicants {
  id bigint
  company_id bigint
  name varchar
  email varchar
  phone varchar
  position varchar
  resume_path varchar
  cover_letter text
  status enum
  source varchar
  notes text
  applied_at timestamp
  reviewed_at timestamp
  reviewed_by bigint
  ai_score decimal
  match_percentage decimal
  ai_analysis json
  skills json
  experience_years int
  education varchar
  ranking_score decimal
  created_at timestamp
  updated_at timestamp
}

Table asset_assignments {
  id bigint
  asset_id bigint
  user_id bigint
  assigned_by bigint
  assigned_at timestamp
  returned_at timestamp
  condition_on_return varchar
  notes text
  created_at timestamp
  updated_at timestamp
  deleted_at timestamp
}

Table assets {
  id bigint
  company_id bigint
  name varchar
  serial_number varchar
  asset_type varchar
  purchase_date date
  warranty_expiry date
  assigned_to bigint
  status varchar
  location varchar
  notes text
  created_by bigint
  created_at timestamp
  updated_at timestamp
  deleted_at timestamp
}

Table attendance_settings {
  id bigint
  key varchar
  value text
  type varchar
  description text
  created_at timestamp
  updated_at timestamp
}

Table attendances {
  id bigint
  user_id bigint
  date date
  check_in_time datetime
  check_out_time datetime
  total_hours decimal
  late_minutes int
  early_leave_minutes int
  overtime_hours decimal
  is_absent tinyint
  is_late tinyint
  is_early_leave tinyint
  has_overtime tinyint
  status enum
  check_in_ip varchar
  check_out_ip varchar
  check_in_location varchar
  check_in_latitude decimal
  check_in_longitude decimal
  check_out_location varchar
  check_out_latitude decimal
  check_out_longitude decimal
  work_location_id bigint
  notes text
  created_at timestamp
  updated_at timestamp
}

Table calendar_event_user {
  id bigint
  calendar_event_id bigint
  user_id bigint
  created_at timestamp
  updated_at timestamp
}

Table calendar_events {
  id bigint
  title varchar
  type varchar
  description text
  date date
  start_time time
  end_time time
  location varchar
  is_online tinyint
  meeting_link varchar
  color varchar
  created_by bigint
  created_at timestamp
  updated_at timestamp
  deleted_at timestamp
}

Table chat_messages {
  id bigint
  user_id bigint
  receiver_id bigint
  reply_to_id bigint
  forwarded_from_message_id bigint
  message text
  attachment_path varchar
  attachment_type varchar
  attachment_name varchar
  attachment_size int
  is_read tinyint
  read_at timestamp
  deleted_by_sender_at timestamp
  deleted_by_receiver_at timestamp
  deleted_for_everyone_at timestamp
  deleted_for_everyone_by bigint
  created_at timestamp
  updated_at timestamp
}

Table companies {
  id bigint
  name varchar
  slug varchar
  name_en varchar
  join_code varchar
  email varchar
  phone varchar
  website varchar
  address text
  logo varchar
  industry varchar
  employee_count int
  is_active tinyint
  stripe_id varchar [unique, note: 'Stripe customer ID']
  pm_type varchar [note: 'Payment method type']
  pm_last_four varchar [note: 'Payment method last four digits']
  trial_ends_at timestamp [note: 'Trial period end date']
  created_at timestamp
  updated_at timestamp
}

Table contact_messages {
  id bigint
  name varchar
  email varchar
  subject varchar
  message text
  created_at timestamp
  updated_at timestamp
}

Table country_tax_rules {
  id bigint
  country_code varchar
  country_name varchar
  tax_threshold decimal
  tax_brackets json
  social_insurance_employee decimal
  social_insurance_employer decimal
  has_wps tinyint
  has_gosi tinyint
  notes text
  created_at timestamp
  updated_at timestamp
}

Table disciplinary_actions {
  id bigint
  company_id bigint
  employee_id bigint
  action_by bigint
  action_type varchar
  violation_type varchar
  description text
  status varchar
  acknowledged_at timestamp
  employee_notes text
  suspension_days int
  suspension_start_date date
  suspension_end_date date
  hr_notes text
  is_immediate tinyint
  created_at timestamp
  updated_at timestamp
  deleted_at timestamp
}

Table document_access {
  id bigint
  folder_id bigint
  document_id bigint
  user_id bigint
  granted_by bigint
  permission enum
  created_at timestamp
  updated_at timestamp
}

Table document_folders {
  id bigint
  user_id bigint
  parent_id bigint
  created_by bigint
  name varchar
  slug varchar
  description text
  color varchar
  icon varchar
  order int
  is_system tinyint
  created_at timestamp
  updated_at timestamp
}

Table document_logs {
  id bigint
  document_id bigint
  user_id bigint
  action varchar
  description text
  old_values json
  new_values json
  ip_address varchar
  user_agent text
  created_at timestamp
  updated_at timestamp
}

Table documents {
  id bigint
  user_id bigint
  uploaded_by bigint
  folder_id bigint
  name varchar
  file_name varchar
  file_path varchar
  file_type varchar
  mime_type varchar
  category enum
  version int
  parent_version_id bigint
  file_size int
  description text
  created_at timestamp
  updated_at timestamp
}

Table employee_allowances {
  id bigint
  employee_salary_id bigint
  name varchar
  type varchar
  amount decimal
  is_taxable tinyint
  is_social_insurance tinyint
  created_at timestamp
  updated_at timestamp
}

Table employee_deductions {
  id bigint
  employee_salary_id bigint
  name varchar
  type varchar
  amount decimal
  is_mandatory tinyint
  created_at timestamp
  updated_at timestamp
}

Table employee_document_access {
  id bigint
  document_id bigint
  user_id bigint
  permission enum
  granted_by bigint
  created_at timestamp
  updated_at timestamp
}

Table employee_document_logs {
  id bigint
  document_id bigint
  user_id bigint
  action varchar
  description text
  old_values json
  new_values json
  ip_address varchar
  user_agent varchar
  created_at timestamp
  updated_at timestamp
}

Table employee_documents {
  id bigint
  employee_id bigint
  title varchar
  document_type varchar
  description text
  file_path varchar
  file_name varchar
  file_type varchar
  file_size int
  status enum
  issue_date date
  expiry_date date
  rejection_reason text
  uploaded_by bigint
  reviewed_by bigint
  reviewed_at timestamp
  created_at timestamp
  updated_at timestamp
  deleted_at timestamp
}

Table employee_onboarding_tasks {
  id bigint
  employee_onboarding_id bigint
  template_item_id bigint
  title varchar
  description text
  is_required tinyint
  is_completed tinyint
  completed_at timestamp
  completed_by bigint
  notes text
  order smallint
  created_at timestamp
  updated_at timestamp
}

Table employee_onboardings {
  id bigint
  company_id bigint
  employee_id bigint
  template_id bigint
  type varchar
  status varchar
  start_date date
  completed_date date
  assigned_by bigint
  notes text
  created_at timestamp
  updated_at timestamp
  deleted_at timestamp
}

Table employee_salaries {
  id bigint
  user_id bigint
  template_id bigint
  basic_salary decimal
  gross_salary decimal
  net_salary decimal
  total_allowances decimal
  total_deductions decimal
  income_tax decimal
  social_insurance decimal
  currency varchar
  payment_method varchar
  bank_name varchar
  bank_account varchar
  iban varchar
  effective_date date
  is_active tinyint
  created_at timestamp
  updated_at timestamp
}

Table financial_transactions {
  id bigint
  user_id bigint
  payroll_run_id bigint
  type varchar
  category varchar
  name varchar
  amount decimal
  calculation_type varchar
  is_taxable tinyint
  is_social_insurance tinyint
  is_recurring tinyint
  status varchar
  effective_date date
  end_date date
  notes text
  source varchar
  created_by bigint
  approved_by bigint
  approved_at timestamp
  created_at timestamp
  updated_at timestamp
}

Table hr_letters {
  id bigint
  company_id bigint
  employee_id bigint
  issued_by bigint
  letter_type enum
  content text
  status enum
  issued_at timestamp
  notes text
  created_at timestamp
  updated_at timestamp
}

Table leave_balances {
  id bigint
  user_id bigint
  year int
  annual_leave decimal
  sick_leave decimal
  personal_leave decimal
  travel_allowance decimal
  annual_used decimal
  sick_used decimal
  personal_used decimal
  travel_used decimal
  created_at timestamp
  updated_at timestamp
}

Table leave_requests {
  id bigint
  user_id bigint
  leave_type enum
  start_date date
  end_date date
  days_count decimal
  total_days decimal
  reason text
  attachment varchar
  status enum
  approved_by bigint
  approved_at timestamp
  rejection_reason text
  created_at timestamp
  updated_at timestamp
}

Table n8n_applications {
  id bigint
  candidate_id bigint
  job_id bigint
  applicant_id int
  resume_text longtext
  ats_status varchar
  overall_score int
  recommendation varchar
  created_at timestamp
  ats_score int
  status varchar
}

Table n8n_ats_evaluations {
  id bigint
  application_id bigint
  candidate_id bigint
  job_id bigint
  applicant_id int
  model varchar
  overall_score int
  skills_score int
  experience_score int
  education_score int
  language_score int
  recommendation varchar
  match_percentage int
  strengths text
  gaps text
  suggested_questions text
  summary text
  raw_json json
  created_at timestamp
}

Table n8n_attendance_monthly_reports {
  id bigint
  company_id bigint
  admin_id bigint
  month varchar
  trigger_source varchar
  report_json json
  created_at timestamp
}

Table n8n_candidates {
  id bigint
  full_name varchar
  phone varchar
  email varchar
  created_at timestamp
}

Table n8n_jobs {
  id bigint
  title varchar
  description text
  requirements text
  created_at timestamp
}

Table notifications {
  id bigint
  user_id bigint
  type varchar
  title varchar
  message text
  icon varchar
  link varchar
  is_read tinyint
  read_at timestamp
  created_at timestamp
  updated_at timestamp
}

Table ocr_history {
  id bigint
  user_id bigint
  file_name varchar
  file_type varchar
  extracted_text text
  file_size int
  created_at timestamp
  updated_at timestamp
}

Table onboarding_template_items {
  id bigint
  template_id bigint
  title varchar
  description text
  is_required tinyint
  order smallint
  created_at timestamp
  updated_at timestamp
}

Table onboarding_templates {
  id bigint
  company_id bigint
  title varchar
  type varchar
  description text
  created_by bigint
  is_active tinyint
  created_at timestamp
  updated_at timestamp
  deleted_at timestamp
}

Table otps {
  id bigint
  email varchar
  otp varchar
  type enum
  verified tinyint
  expires_at timestamp
  created_at timestamp
  updated_at timestamp
}

Table overtime_records {
  id bigint
  user_id bigint
  payroll_run_id bigint
  overtime_date date
  start_time time
  end_time time
  hours decimal
  overtime_type varchar
  rate_multiplier decimal
  hourly_rate decimal
  total_amount decimal
  status varchar
  reason text
  notes text
  created_by bigint
  approved_by bigint
  approved_at timestamp
  created_at timestamp
  updated_at timestamp
}

Table payroll_runs {
  id bigint
  period varchar
  branch varchar
  department varchar
  start_date date
  end_date date
  payment_date date
  status varchar
  include_pending_transactions tinyint
  move_pending_to_next_month tinyint
  total_gross decimal
  total_net decimal
  total_tax decimal
  total_insurance decimal
  employee_count int
  approved_by bigint
  approved_at timestamp
  calculated_at timestamp
  notes text
  calculation_summary json
  created_at timestamp
  updated_at timestamp
  calculated_by bigint
}

Table payslips {
  id bigint
  payroll_run_id bigint
  user_id bigint
  employee_salary_id bigint
  payslip_number varchar
  basic_salary decimal
  total_allowances decimal
  total_deductions decimal
  gross_salary decimal
  income_tax decimal
  social_insurance decimal
  net_salary decimal
  allowances_breakdown json
  deductions_breakdown json
  financial_transactions json
  working_days int
  absent_days int
  late_days int
  overtime_hours decimal
  overtime_amount decimal
  total_bonuses decimal
  total_penalties decimal
  late_deduction decimal
  absent_deduction decimal
  status varchar
  is_approved tinyint
  is_locked tinyint
  sent_at timestamp
  viewed_at timestamp
  created_at timestamp
  updated_at timestamp
}

Table permissions {
  id bigint
  name varchar
  guard_name varchar
  created_at timestamp
  updated_at timestamp
}

Table roles {
  id bigint
  name varchar
  guard_name varchar
  created_at timestamp
  updated_at timestamp
}

Table salary_allowances {
  id bigint
  template_id bigint
  name varchar
  type varchar
  amount decimal
  is_taxable tinyint
  is_social_insurance tinyint
  created_at timestamp
  updated_at timestamp
}

Table salary_deductions {
  id bigint
  template_id bigint
  name varchar
  type varchar
  amount decimal
  is_mandatory tinyint
  created_at timestamp
  updated_at timestamp
}

Table salary_templates {
  id bigint
  name varchar
  job_title varchar
  department varchar
  country_code varchar
  basic_salary decimal
  description text
  is_active tinyint
  created_at timestamp
  updated_at timestamp
}

Table social_accounts {
  id bigint
  user_id bigint
  provider varchar
  provider_user_id varchar
  email varchar
  name varchar
  nickname varchar
  avatar text
  created_at timestamp
  updated_at timestamp
}

Table subtasks {
  id bigint
  task_id bigint
  title varchar
  is_completed tinyint
  order int
  created_at timestamp
  updated_at timestamp
}

Table task_attachments {
  id bigint
  task_id bigint
  uploaded_by bigint
  file_name varchar
  file_path varchar
  file_type varchar
  file_size int
  created_at timestamp
  updated_at timestamp
}

Table task_comments {
  id bigint
  task_id bigint
  user_id bigint
  comment text
  created_at timestamp
  updated_at timestamp
}

Table task_time_logs {
  id bigint
  task_id bigint
  user_id bigint
  started_at timestamp
  ended_at timestamp
  duration_seconds int
  note text
  created_at timestamp
  updated_at timestamp
}

Table tasks {
  id bigint
  title varchar
  description text
  assigned_to bigint
  assigned_by bigint
  priority enum
  status enum
  order int
  due_date date
  estimated_hours decimal
  actual_hours decimal
  progress int
  category varchar
  tags json
  started_at timestamp
  completed_at timestamp
  timer_running tinyint
  timer_started_at timestamp
  total_time_seconds int
  created_at timestamp
  updated_at timestamp
}

Table time_extension_requests {
  id bigint
  task_id bigint
  user_id bigint
  requested_hours decimal
  reason text
  status enum
  reviewed_by bigint
  reviewed_at timestamp
  review_notes text
  created_at timestamp
  updated_at timestamp
}

Table users {
  id bigint
  company_id bigint
  name varchar
  name_en varchar
  username varchar
  email varchar
  role varchar
  avatar varchar
  email_verified_at timestamp
  password varchar
  remember_token varchar
  created_at timestamp
  updated_at timestamp
  birth_date date
  nationality varchar
  gender enum
  marital_status enum
  national_id varchar
  phone varchar
  phone_secondary varchar
  linkedin varchar
  city varchar
  district varchar
  street varchar
  building_number varchar
  zip_code varchar
  country varchar
  job_title varchar
  job_title_en varchar
  department varchar
  employee_id varchar
  hire_date date
  employment_type enum
  employment_status enum
  manager_id bigint
  salary decimal
  salary_currency varchar
  vacation_balance int
  skills json
  bio text
}

Table work_locations {
  id bigint
  name varchar
  address text
  latitude decimal
  longitude decimal
  radius_meters int
  is_active tinyint
  created_at timestamp
  updated_at timestamp
}

Table work_schedules {
  id bigint
  user_id bigint
  day_of_week tinyint
  start_time time
  end_time time
  is_working_day tinyint
  created_at timestamp
  updated_at timestamp
}

Table bills {
}

Table customers {
}

Table faculties {
}

Table levelusers {
}

Table payments {
}

Table permissions {
  id bigint
  name varchar
  guard_name varchar
  created_at timestamp
  updated_at timestamp
}

Table recoveries {
}

Table roles {
  id bigint
  name varchar
  guard_name varchar
  created_at timestamp
  updated_at timestamp
}

Table services {
}

Table users {
  id bigint
  company_id bigint
  name varchar
  name_en varchar
  username varchar
  email varchar
  role varchar
  avatar varchar
  email_verified_at timestamp
  password varchar
  remember_token varchar
  created_at timestamp
  updated_at timestamp
  birth_date date
  nationality varchar
  gender enum
  marital_status enum
  national_id varchar
  phone varchar
  phone_secondary varchar
  linkedin varchar
  city varchar
  district varchar
  street varchar
  building_number varchar
  zip_code varchar
  country varchar
  job_title varchar
  job_title_en varchar
  department varchar
  employee_id varchar
  hire_date date
  employment_type enum
  employment_status enum
  manager_id bigint
  salary decimal
  salary_currency varchar
  vacation_balance int
  skills json
  bio text
}

Table creators {
}

Table order_items {
}

Table orders {
}

Table users {
  id bigint
  company_id bigint
  name varchar
  name_en varchar
  username varchar
  email varchar
  role varchar
  avatar varchar
  email_verified_at timestamp
  password varchar
  remember_token varchar
  created_at timestamp
  updated_at timestamp
  birth_date date
  nationality varchar
  gender enum
  marital_status enum
  national_id varchar
  phone varchar
  phone_secondary varchar
  linkedin varchar
  city varchar
  district varchar
  street varchar
  building_number varchar
  zip_code varchar
  country varchar
  job_title varchar
  job_title_en varchar
  department varchar
  employee_id varchar
  hire_date date
  employment_type enum
  employment_status enum
  manager_id bigint
  salary decimal
  salary_currency varchar
  vacation_balance int
  skills json
  bio text
}

Table voxel_models {
}

Table wishlists {
}

Table wp_actionscheduler_actions {
}

Table wp_actionscheduler_claims {
}

Table wp_actionscheduler_groups {
}

Table wp_actionscheduler_logs {
}

Table wp_commentmeta {
}

Table wp_comments {
}

Table wp_fullstripe_card_captures {
}

Table wp_fullstripe_card_update_session {
}

Table wp_fullstripe_checkout_donation_forms {
}

Table wp_fullstripe_checkout_form_submit {
}

Table wp_fullstripe_checkout_forms {
}

Table wp_fullstripe_checkout_subscription_forms {
}

Table wp_fullstripe_donation_forms {
}

Table wp_fullstripe_donations {
}

Table wp_fullstripe_log {
}

Table wp_fullstripe_patch_info {
}

Table wp_fullstripe_payment_forms {
}

Table wp_fullstripe_payments {
}

Table wp_fullstripe_reports {
}

Table wp_fullstripe_security_code {
}

Table wp_fullstripe_subscribers {
}

Table wp_fullstripe_subscription_forms {
}

Table wp_links {
}

Table wp_options {
}

Table wp_postmeta {
}

Table wp_posts {
}

Table wp_rank_math_404_logs {
}

Table wp_rank_math_internal_links {
}

Table wp_rank_math_internal_meta {
}

Table wp_rank_math_redirections {
}

Table wp_rank_math_redirections_cache {
}

Table wp_term_relationships {
}

Table wp_term_taxonomy {
}

Table wp_termmeta {
}

Table wp_terms {
}

Table wp_user_registration_sessions {
}

Table wp_usermeta {
}

Table wp_users {
}

Table wp_wc_admin_note_actions {
}

Table wp_wc_admin_notes {
}

Table wp_wc_category_lookup {
}

Table wp_wc_customer_lookup {
}

Table wp_wc_download_log {
}

Table wp_wc_order_addresses {
}

Table wp_wc_order_coupon_lookup {
}

Table wp_wc_order_operational_data {
}

Table wp_wc_order_product_lookup {
}

Table wp_wc_order_stats {
}

Table wp_wc_order_tax_lookup {
}

Table wp_wc_orders {
}

Table wp_wc_orders_meta {
}

Table wp_wc_product_attributes_lookup {
}

Table wp_wc_product_download_directories {
}

Table wp_wc_product_meta_lookup {
}

Table wp_wc_rate_limits {
}

Table wp_wc_reserved_stock {
}

Table wp_wc_tax_rate_classes {
}

Table wp_wc_webhooks {
}

Table wp_woocommerce_api_keys {
}

Table wp_woocommerce_attribute_taxonomies {
}

Table wp_woocommerce_downloadable_product_permissions {
}

Table wp_woocommerce_log {
}

Table wp_woocommerce_order_itemmeta {
}

Table wp_woocommerce_order_items {
}

Table wp_woocommerce_payment_tokenmeta {
}

Table wp_woocommerce_payment_tokens {
}

Table wp_woocommerce_sessions {
}

Table wp_woocommerce_shipping_zone_locations {
}

Table wp_woocommerce_shipping_zone_methods {
}

Table wp_woocommerce_shipping_zones {
}

Table wp_woocommerce_tax_rate_locations {
}

Table wp_woocommerce_tax_rates {
}

Ref: users.company_id > companies.id
Ref: users.manager_id > users.id
Ref: users.company_id > companies.id
Ref: users.manager_id > users.id
Ref: applicants.company_id > companies.id
Ref: applicants.reviewed_by > users.id
Ref: asset_assignments.asset_id > assets.id
Ref: attendances.user_id > users.id
Ref: calendar_event_user.calendar_event_id > calendar_events.id
Ref: calendar_event_user.user_id > users.id
Ref: calendar_events.created_by > users.id
Ref: chat_messages.deleted_for_everyone_by > users.id
Ref: chat_messages.forwarded_from_message_id > chat_messages.id
Ref: chat_messages.receiver_id > users.id
Ref: chat_messages.reply_to_id > chat_messages.id
Ref: chat_messages.user_id > users.id
Ref: disciplinary_actions.employee_id > users.id
Ref: document_access.document_id > documents.id
Ref: document_access.folder_id > document_folders.id
Ref: document_access.granted_by > users.id
Ref: document_access.user_id > users.id
Ref: document_folders.created_by > users.id
Ref: document_folders.parent_id > document_folders.id
Ref: document_folders.user_id > users.id
Ref: document_logs.document_id > documents.id
Ref: document_logs.user_id > users.id
Ref: documents.folder_id > document_folders.id
Ref: documents.parent_version_id > documents.id
Ref: documents.uploaded_by > users.id
Ref: documents.user_id > users.id
Ref: employee_allowances.employee_salary_id > employee_salaries.id
Ref: employee_deductions.employee_salary_id > employee_salaries.id
Ref: employee_document_access.document_id > employee_documents.id
Ref: employee_document_access.granted_by > users.id
Ref: employee_document_access.user_id > users.id
Ref: employee_document_logs.document_id > employee_documents.id
Ref: employee_document_logs.user_id > users.id
Ref: employee_documents.employee_id > users.id
Ref: employee_documents.reviewed_by > users.id
Ref: employee_documents.uploaded_by > users.id
Ref: employee_onboarding_tasks.employee_onboarding_id > employee_onboardings.id
Ref: employee_onboarding_tasks.template_item_id > onboarding_template_items.id
Ref: employee_onboardings.employee_id > users.id
Ref: employee_onboardings.template_id > onboarding_templates.id
Ref: employee_salaries.template_id > salary_templates.id
Ref: employee_salaries.user_id > users.id
Ref: financial_transactions.approved_by > users.id
Ref: financial_transactions.created_by > users.id
Ref: financial_transactions.payroll_run_id > payroll_runs.id
Ref: financial_transactions.user_id > users.id
Ref: hr_letters.company_id > companies.id
Ref: hr_letters.employee_id > users.id
Ref: hr_letters.issued_by > users.id
Ref: leave_balances.user_id > users.id
Ref: leave_requests.approved_by > users.id
Ref: leave_requests.user_id > users.id
Ref: n8n_applications.candidate_id > n8n_candidates.id
Ref: n8n_applications.job_id > n8n_jobs.id
Ref: n8n_ats_evaluations.application_id > n8n_applications.id
Ref: n8n_ats_evaluations.candidate_id > n8n_candidates.id
Ref: n8n_ats_evaluations.job_id > n8n_jobs.id
Ref: notifications.user_id > users.id
Ref: ocr_history.user_id > users.id
Ref: onboarding_template_items.template_id > onboarding_templates.id
Ref: overtime_records.approved_by > users.id
Ref: overtime_records.created_by > users.id
Ref: overtime_records.payroll_run_id > payroll_runs.id
Ref: overtime_records.user_id > users.id
Ref: payroll_runs.approved_by > users.id
Ref: payroll_runs.calculated_by > users.id
Ref: payslips.employee_salary_id > employee_salaries.id
Ref: payslips.payroll_run_id > payroll_runs.id
Ref: payslips.user_id > users.id
Ref: salary_allowances.template_id > salary_templates.id
Ref: salary_deductions.template_id > salary_templates.id
Ref: social_accounts.user_id > users.id
Ref: subtasks.task_id > tasks.id
Ref: task_attachments.task_id > tasks.id
Ref: task_attachments.uploaded_by > users.id
Ref: task_comments.task_id > tasks.id
Ref: task_comments.user_id > users.id
Ref: task_time_logs.task_id > tasks.id
Ref: task_time_logs.user_id > users.id
Ref: tasks.assigned_by > users.id
Ref: tasks.assigned_to > users.id
Ref: time_extension_requests.reviewed_by > users.id
Ref: time_extension_requests.task_id > tasks.id
Ref: time_extension_requests.user_id > users.id
Ref: users.company_id > companies.id
Ref: users.manager_id > users.id
Ref: work_schedules.user_id > users.id
Ref: users.company_id > companies.id
Ref: users.manager_id > users.id
Ref: users.company_id > companies.id
Ref: users.manager_id > users.id

Table subscriptions {
  id bigint
  company_id bigint
  name varchar
  stripe_id varchar [unique]
  stripe_status varchar
  stripe_price varchar
  quantity int
  trial_ends_at timestamp
  ends_at timestamp
  created_at timestamp
  updated_at timestamp
}

Table subscription_items {
  id bigint
  subscription_id bigint
  stripe_id varchar [unique]
  stripe_product varchar
  stripe_price varchar
Table wp_wc_order_product_lookup {
}

Table wp_wc_order_stats {
}

Table wp_wc_order_tax_lookup {
}

Table wp_wc_orders {
}

Table wp_wc_orders_meta {
}

Table wp_wc_product_attributes_lookup {
}

Table wp_wc_product_download_directories {
}

Table wp_wc_product_meta_lookup {
}

Table wp_wc_rate_limits {
}

Table wp_wc_reserved_stock {
}

Table wp_wc_tax_rate_classes {
}

Table wp_wc_webhooks {
}

Table wp_woocommerce_api_keys {
}

Table wp_woocommerce_attribute_taxonomies {
}

Table wp_woocommerce_downloadable_product_permissions {
}

Table wp_woocommerce_log {
}

Table wp_woocommerce_order_itemmeta {
}

Table wp_woocommerce_order_items {
}

Table wp_woocommerce_payment_tokenmeta {
}

Table wp_woocommerce_payment_tokens {
}

Table wp_woocommerce_sessions {
}

Table wp_woocommerce_shipping_zone_locations {
}

Table wp_woocommerce_shipping_zone_methods {
}

Table wp_woocommerce_shipping_zones {
}

Table wp_woocommerce_tax_rate_locations {
}

Table wp_woocommerce_tax_rates {
}

Ref: users.company_id > companies.id
Ref: users.manager_id > users.id
Ref: users.company_id > companies.id
Ref: users.manager_id > users.id
Ref: applicants.company_id > companies.id
Ref: applicants.reviewed_by > users.id
Ref: asset_assignments.asset_id > assets.id
Ref: attendances.user_id > users.id
Ref: calendar_event_user.calendar_event_id > calendar_events.id
Ref: calendar_event_user.user_id > users.id
Ref: calendar_events.created_by > users.id
Ref: chat_messages.deleted_for_everyone_by > users.id
Ref: chat_messages.forwarded_from_message_id > chat_messages.id
Ref: chat_messages.receiver_id > users.id
Ref: chat_messages.reply_to_id > chat_messages.id
Ref: chat_messages.user_id > users.id
Ref: disciplinary_actions.employee_id > users.id
Ref: document_access.document_id > documents.id
Ref: document_access.folder_id > document_folders.id
Ref: document_access.granted_by > users.id
Ref: document_access.user_id > users.id
Ref: document_folders.created_by > users.id
Ref: document_folders.parent_id > document_folders.id
Ref: document_folders.user_id > users.id
Ref: document_logs.document_id > documents.id
Ref: document_logs.user_id > users.id
Ref: documents.folder_id > document_folders.id
Ref: documents.parent_version_id > documents.id
Ref: documents.uploaded_by > users.id
Ref: documents.user_id > users.id
Ref: employee_allowances.employee_salary_id > employee_salaries.id
Ref: employee_deductions.employee_salary_id > employee_salaries.id
Ref: employee_document_access.document_id > employee_documents.id
Ref: employee_document_access.granted_by > users.id
Ref: employee_document_access.user_id > users.id
Ref: employee_document_logs.document_id > employee_documents.id
Ref: employee_document_logs.user_id > users.id
Ref: employee_documents.employee_id > users.id
Ref: employee_documents.reviewed_by > users.id
Ref: employee_documents.uploaded_by > users.id
Ref: employee_onboarding_tasks.employee_onboarding_id > employee_onboardings.id
Ref: employee_onboarding_tasks.template_item_id > onboarding_template_items.id
Ref: employee_onboardings.employee_id > users.id
Ref: employee_onboardings.template_id > onboarding_templates.id
Ref: employee_salaries.template_id > salary_templates.id
Ref: employee_salaries.user_id > users.id
Ref: financial_transactions.approved_by > users.id
Ref: financial_transactions.created_by > users.id
Ref: financial_transactions.payroll_run_id > payroll_runs.id
Ref: financial_transactions.user_id > users.id
Ref: hr_letters.company_id > companies.id
Ref: hr_letters.employee_id > users.id
Ref: hr_letters.issued_by > users.id
Ref: leave_balances.user_id > users.id
Ref: leave_requests.approved_by > users.id
Ref: leave_requests.user_id > users.id
Ref: n8n_applications.candidate_id > n8n_candidates.id
Ref: n8n_applications.job_id > n8n_jobs.id
Ref: n8n_ats_evaluations.application_id > n8n_applications.id
Ref: n8n_ats_evaluations.candidate_id > n8n_candidates.id
Ref: n8n_ats_evaluations.job_id > n8n_jobs.id
Ref: notifications.user_id > users.id
Ref: ocr_history.user_id > users.id
Ref: onboarding_template_items.template_id > onboarding_templates.id
Ref: overtime_records.approved_by > users.id
Ref: overtime_records.created_by > users.id
Ref: overtime_records.payroll_run_id > payroll_runs.id
Ref: overtime_records.user_id > users.id
Ref: payroll_runs.approved_by > users.id
Ref: payroll_runs.calculated_by > users.id
Ref: payslips.employee_salary_id > employee_salaries.id
Ref: payslips.payroll_run_id > payroll_runs.id
Ref: payslips.user_id > users.id
Ref: salary_allowances.template_id > salary_templates.id
Ref: salary_deductions.template_id > salary_templates.id
Ref: social_accounts.user_id > users.id
Ref: subtasks.task_id > tasks.id
Ref: task_attachments.task_id > tasks.id
Ref: task_attachments.uploaded_by > users.id
Ref: task_comments.task_id > tasks.id
Ref: task_comments.user_id > users.id
Ref: task_time_logs.task_id > tasks.id
Ref: task_time_logs.user_id > users.id
Ref: tasks.assigned_by > users.id
Ref: tasks.assigned_to > users.id
Ref: time_extension_requests.reviewed_by > users.id
Ref: time_extension_requests.task_id > tasks.id
Ref: time_extension_requests.user_id > users.id
Ref: users.company_id > companies.id
Ref: users.manager_id > users.id
Ref: work_schedules.user_id > users.id
Ref: users.company_id > companies.id
Ref: users.manager_id > users.id
Ref: users.company_id > companies.id
Ref: users.manager_id > users.id

Table subscriptions {
  id bigint
  company_id bigint
  name varchar
  stripe_id varchar [unique]
  stripe_status varchar
  stripe_price varchar
  quantity int
  trial_ends_at timestamp
  ends_at timestamp
  created_at timestamp
  updated_at timestamp
}

Table subscription_items {
  id bigint
  subscription_id bigint
  stripe_id varchar [unique]
  stripe_product varchar
  stripe_price varchar
  quantity int
  created_at timestamp
  updated_at timestamp
}

Ref: subscriptions.company_id > companies.id
Ref: subscription_items.subscription_id > subscriptions.id
```
