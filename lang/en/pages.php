<?php

return [
    'common' => [
        'last_updated' => 'Last updated',
        'key_points' => 'Key points',
        'back_home' => 'Back to home',
        'back_dashboard' => 'Back to dashboard',
        'open_help' => 'Open help center',
        'policy_help_text' => 'If you need an operational explanation in plain language, the help center links each policy area to the relevant Corewise workflow.',
    ],

    'reports' => [
        'title' => 'Reports',
        'subtitle' => 'A monthly operations snapshot covering attendance, workload, leave, payroll, and document follow-up for your company.',
        'month_label' => 'Reporting month',
        'apply' => 'Update report',
        'filters_caption' => 'Numbers refresh when you change the selected month.',
        'summary' => [
            'employees' => 'Active employees',
            'attendance_rate' => 'Attendance rate',
            'leave_days' => 'Approved leave days',
            'completion_rate' => 'Task completion rate',
            'tracked_hours' => 'Tracked work hours',
        ],
        'sections' => [
            'attendance' => 'Attendance overview',
            'leave' => 'Leave overview',
            'tasks' => 'Workload overview',
            'departments' => 'Department snapshot',
            'attention' => 'Needs attention',
            'documents' => 'Documents and payroll',
        ],
        'attendance_caption' => 'Attendance totals, time spent, and overtime recorded for the selected month.',
        'leave_caption' => 'Leave demand and approval flow inside the current reporting period.',
        'tasks_caption' => 'Open, overdue, and completed work based on assigned tasks and tracked time.',
        'documents_caption' => 'Document flow plus current payroll exposure for active employees.',
        'departments_caption' => 'Compare team size, workload pressure, and attendance quality across departments.',
        'attention_caption' => 'Employees with the highest absence or lateness impact in this period.',
        'total_employees' => 'Total employees',
        'new_hires' => 'New hires',
        'working_days' => 'Working days',
        'present_days' => 'Present days',
        'late_days' => 'Late days',
        'absent_days' => 'Absent days',
        'total_hours' => 'Attendance hours',
        'average_hours' => 'Average hours/day',
        'overtime_hours' => 'Overtime hours',
        'pending_requests' => 'Pending requests',
        'approved_requests' => 'Approved requests',
        'rejected_requests' => 'Rejected requests',
        'top_leave_types' => 'Most used leave types',
        'no_leave_data' => 'No approved leave data was found for the selected month.',
        'open_tasks_label' => 'Currently open',
        'overdue_tasks' => 'Overdue tasks',
        'completed_tasks' => 'Completed this month',
        'tracked_hours_label' => 'Time logs in month',
        'documents_uploaded' => 'Documents uploaded',
        'pending_documents' => 'Pending review',
        'expiring_documents' => 'Expiring in 30 days',
        'gross_payroll' => 'Gross payroll',
        'net_payroll' => 'Net payroll',
        'department' => 'Department',
        'employees' => 'Employees',
        'open_tasks' => 'Open tasks',
        'attendance_rate' => 'Attendance rate',
        'late_minutes' => 'Late minutes',
        'job_title_missing' => 'No job title recorded',
        'empty_attention' => 'No major lateness or absence issues were detected for this month.',
        'no_department' => 'Unassigned',
        'no_department_data' => 'No department data is available yet.',
    ],

    'help' => [
        'title' => 'Help Center',
        'subtitle' => 'Find the fastest route to attendance, payroll, tasks, documents, and support without hunting across the dashboard.',
        'intro' => 'Use the cards below to jump to the right workflow, then keep the linked guide as your reference point.',
        'support_title' => 'Support channels',
        'support_subtitle' => 'Choose the most useful channel depending on whether you need instructions, collaboration, or direct support.',
        'faq_title' => 'Frequently asked questions',
        'links' => [
            'login' => 'Sign in to access your employee workspace and current tasks.',
            'register' => 'Create your Corewise account and complete company onboarding.',
            'pricing' => 'Review plans, feature coverage, and commercial options.',
            'careers' => 'Browse public vacancies and submit job applications.',
            'attendance' => 'Check in, check out, review recent attendance, and request leave.',
            'tasks' => 'Track assigned work, due dates, and time spent per task.',
            'chat' => 'Contact coworkers, HR, or managers inside the company workspace.',
            'documents' => 'Open folders, company files, and controlled document access.',
            'ocr' => 'Upload files and extract text with the OCR workflow.',
            'settings' => 'Review account preferences and system configuration.',
            'reports' => 'Open the monthly company reporting dashboard.',
        ],
        'channels' => [
            'help_center' => [
                'title' => 'Self-service help',
                'description' => 'Use the guides and FAQs on this page for the fastest answer to most workflow questions.',
            ],
            'email' => [
                'title' => 'Email support',
                'description' => 'For access issues, policy questions, or complex follow-up, write to :email.',
            ],
            'chat' => [
                'title' => 'Internal chat',
                'description' => 'Use dashboard chat when your request depends on another teammate or manager.',
            ],
            'chatbot' => [
                'title' => 'Corewise chatbot',
                'description' => 'Ask product questions or get guided steps without leaving the platform.',
            ],
        ],
        'guides' => [
            'attendance' => [
                'title' => 'Attendance and leave',
                'description' => 'Use the attendance page for check-in, check-out, late follow-up, leave requests, and daily history review.',
                'bullets' => [
                    'Start the day from the attendance dashboard and confirm your location if GPS is requested.',
                    'Review recent records before opening a leave request so dates and hours stay consistent.',
                    'If a checkout is wrong or missing, contact HR before creating manual workarounds outside the system.',
                ],
            ],
            'payroll' => [
                'title' => 'Payroll visibility',
                'description' => 'Payroll pages combine salary records, deductions, and generated payslips for the current employee or admin workflow.',
                'bullets' => [
                    'Use the payroll area to review net and gross values before month-end approval.',
                    'Attendance deductions depend on recorded lateness, absence, and approved leave.',
                    'If salary figures look inconsistent, compare payroll data against the reports page first.',
                ],
            ],
            'ats' => [
                'title' => 'Recruitment and ATS',
                'description' => 'The ATS flow supports job posts, candidate review, resume analysis, and status updates from one place.',
                'bullets' => [
                    'Create or update job openings before sharing application links externally.',
                    'Review candidate status changes inside ATS to keep dashboards and notifications aligned.',
                    'Store final hiring decisions with complete context so later reports stay accurate.',
                ],
            ],
            'performance' => [
                'title' => 'Tasks and performance',
                'description' => 'Task tracking connects deadlines, progress, timers, and workload visibility across the team.',
                'bullets' => [
                    'Keep task status current so overdue and completion metrics stay usable.',
                    'Use timers on active work to improve reporting quality and workload analysis.',
                    'When priorities change, update the task directly instead of communicating only in chat.',
                ],
            ],
            'mobile' => [
                'title' => 'Mobile and remote use',
                'description' => 'Remote teams can still use attendance, chat, and approvals as long as location and timing policies are followed.',
                'bullets' => [
                    'Confirm your internet connection before submitting attendance or file uploads.',
                    'Use chat or email support when device limitations block a required workflow.',
                    'Keep screenshots and timestamps ready if you report a mobile-only issue.',
                ],
            ],
            'documents' => [
                'title' => 'Documents and controlled access',
                'description' => 'Document workflows cover personal files, employee records, approvals, review states, and secure downloads.',
                'bullets' => [
                    'Upload the final version of each file and avoid duplicate records when replacing documents.',
                    'Check review status before escalating a missing approval.',
                    'Use access controls instead of sharing sensitive documents outside the system.',
                ],
            ],
        ],
        'support_checklist' => [
            'Open the exact page where the issue happens before contacting support.',
            'Include the employee, date, or document involved so support can reproduce the issue faster.',
            'For payroll or attendance discrepancies, mention the month and whether the report is already generated.',
            'If the issue is permissions-related, say whether it affects one user, one role, or the whole company.',
        ],
        'faqs' => [
            [
                'question' => 'Where should I start if attendance numbers look wrong?',
                'answer' => 'Open Attendance first, review the daily entries, then compare the selected month in Reports. Most mismatches come from missing checkout times, manual corrections, or leave still waiting for approval.',
            ],
            [
                'question' => 'When should I use internal chat instead of the chatbot?',
                'answer' => 'Use the chatbot for how-to guidance and quick product questions. Use internal chat when your issue depends on HR, a manager, or another employee taking action.',
            ],
            [
                'question' => 'How do I know whether a document problem is about permissions or file status?',
                'answer' => 'If you can see the folder but cannot open or download the file, it is usually an access issue. If the file is visible but blocked from approval or expiry handling, it is usually a status or review issue.',
            ],
            [
                'question' => 'Can reports replace monthly manual follow-up?',
                'answer' => 'They should reduce it significantly, but not eliminate review. Use reports to identify exceptions, then validate the underlying attendance, task, leave, or payroll records before closing the month.',
            ],
            [
                'question' => 'What should external visitors use before they have an account?',
                'answer' => 'Public visitors should use Pricing, Careers, Terms, Privacy, Security, and this Help Center. Dashboard-only tools require a verified account.',
            ],
        ],
        'sections' => [
            'guides' => 'Operational guides',
            'updates' => 'Updates and resources',
            'compliance' => 'Compliance coverage',
            'about' => 'About Corewise',
            'partners' => 'Partnerships',
            'contact' => 'Contact support',
        ],
        'updates_body' => 'Use this section as the landing spot for product updates, blog-style announcements, tutorial collections, and user guides. The linked anchors are already ready for future expansion without leaving users on dead links.',
        'resource_cards' => [
            [
                'title' => 'User guides',
                'description' => 'Start here for operational step-by-step references covering attendance, payroll, documents, and recruitment.',
            ],
            [
                'title' => 'Video guides',
                'description' => 'This anchor is ready for walkthrough videos or recorded demos tied to the same workflows.',
            ],
            [
                'title' => 'Product updates',
                'description' => 'Use updates to publish new features, workflow changes, and reporting improvements without changing menu structure.',
            ],
            [
                'title' => 'Operational notes',
                'description' => 'Capture policy reminders, rollout changes, or role-specific instructions in one visible place.',
            ],
        ],
        'compliance_body' => 'Corewise already presents compliance-oriented messaging across multiple MENA markets. This help section now gives those routes a real destination inside the product experience.',
        'compliance_points' => [
            'Attendance, payroll, and reporting workflows can be adapted to company policy and regional labor expectations.',
            'Document control and approval history support audit-friendly follow-up.',
            'Security, privacy, and terms pages are now directly accessible from login and footer areas.',
            'Teams can centralize guidance here instead of relying on scattered external notes.',
        ],
        'about_points' => [
            'Corewise combines HR operations, attendance, payroll visibility, task management, documents, OCR, and internal collaboration.',
            'The product is structured so day-to-day employee flows and HR oversight live in one connected workspace.',
            'Help, policy, and reporting pages now share consistent entry points across public and authenticated screens.',
        ],
        'partners_body' => 'If you want to explore implementation support, onboarding, or ecosystem collaboration, use this area as the starting point instead of scattered placeholder links.',
        'partners_note' => 'This section can later grow into a dedicated partners or contact-sales experience without changing the current navigation structure.',
        'contact_body' => 'For access problems, broken data, workflow confusion, or rollout questions, contact support with the exact page, month, employee, or document involved. Precise context is the fastest way to get a useful answer.',
    ],

    'policies' => [
        'terms' => [
            'title' => 'Terms of Service',
            'intro' => 'These terms define how Corewise accounts, company workspaces, and operational features should be used across the platform.',
            'updated' => 'March 21, 2026',
            'highlights' => [
                'Use the platform only for authorized business and employment workflows.',
                'Keep account credentials secure and do not share access outside approved users.',
                'Company data remains subject to your organization’s policies and approvals.',
            ],
            'sections' => [
                [
                    'title' => 'Authorized use',
                    'body' => 'Corewise is intended for legitimate HR, payroll, attendance, document, and collaboration workflows. You may not use the service for unlawful activity, unauthorized access attempts, or manipulation of company records.',
                ],
                [
                    'title' => 'Account responsibility',
                    'body' => 'Users are responsible for the security of their credentials and for the actions taken under their account. Companies should disable or update access promptly when roles or employment status change.',
                ],
                [
                    'title' => 'Operational records',
                    'body' => 'Attendance entries, leave requests, task logs, and document actions may be stored to support reporting, audits, approvals, and dispute resolution. Accuracy depends on timely updates inside the product.',
                ],
                [
                    'title' => 'Service changes',
                    'body' => 'Features may evolve as workflows improve, but core obligations around accurate data handling, authorized usage, and internal approvals continue to apply.',
                ],
            ],
        ],
        'privacy' => [
            'title' => 'Privacy Policy',
            'intro' => 'This page explains how Corewise handles account, employee, operational, and document-related data across the platform.',
            'updated' => 'March 21, 2026',
            'highlights' => [
                'Only the data needed to run HR workflows should be collected and stored.',
                'Access to sensitive records should follow role permissions and company policy.',
                'Operational logs may be retained to protect security and support traceability.',
            ],
            'sections' => [
                [
                    'title' => 'What data is processed',
                    'body' => 'Corewise may process account details, employee profile data, attendance timestamps, leave requests, task activity, messages, and document metadata required for daily business operations.',
                ],
                [
                    'title' => 'Why data is processed',
                    'body' => 'Data is used to run HR workflows, power reports, support approvals, maintain audit trails, secure access, and improve operational visibility for authorized users.',
                ],
                [
                    'title' => 'Who can access data',
                    'body' => 'Access is limited according to account roles, workspace permissions, and company configuration. Sensitive documents and payroll-related data should never be exposed beyond the people who need it.',
                ],
                [
                    'title' => 'Retention and review',
                    'body' => 'Retention periods should reflect company policy, legal requirements, and operational needs. If you believe a record is incorrect, update the source workflow first so reports and approvals remain consistent.',
                ],
            ],
        ],
        'security' => [
            'title' => 'Security Overview',
            'intro' => 'This overview describes the practical security expectations for using Corewise safely across people, data, and workflows.',
            'updated' => 'March 21, 2026',
            'highlights' => [
                'Protect accounts, approvals, and sensitive files with role-based access.',
                'Use audit-friendly workflows instead of offline edits or unmanaged sharing.',
                'Investigate anomalies through reports, logs, and document review status.',
            ],
            'sections' => [
                [
                    'title' => 'Access control',
                    'body' => 'Users should receive only the permissions required for their role. HR, admin, and employee experiences should remain separated so sensitive data is not exposed unnecessarily.',
                ],
                [
                    'title' => 'Data handling',
                    'body' => 'Store documents, attendance records, and salary data inside the platform rather than unmanaged channels. Centralized records improve traceability, review quality, and incident response.',
                ],
                [
                    'title' => 'Monitoring and traceability',
                    'body' => 'Task logs, document actions, reports, and approval states create an operational trail that helps detect mistakes, access problems, or workflow abuse before they become larger incidents.',
                ],
                [
                    'title' => 'User practices',
                    'body' => 'Use strong passwords, report suspicious access quickly, and avoid bypassing platform workflows with undocumented manual edits whenever a supported path already exists.',
                ],
            ],
        ],
    ],
    'about_page' => [
        'title' => 'COREWISE: Building the Future Together.',
        'subtitle' => 'Our Story, Our People, Our Commitment.',
        'story' => [
            'title' => 'OUR STORY',
            'desc' => 'Corewise was founded on the belief that innovation begins with people. We are a collective of forward-thinkers dedicated to shaping a smarter, more connected world.',
            'detailed_title' => 'OUR STORY',
        ],
        'values' => [
            'title' => 'OUR VALUES',
            'detailed_title' => 'OUR CORE VALUES',
            'integrity' => 'INTEGRITY',
            'integrity_desc' => 'We uphold the highest standards of ethics.',
            'collaboration' => 'COLLABORATION',
            'collaboration_desc' => 'We work together to meet the needs of our clients.',
            'innovation' => 'INNOVATION',
            'innovation_desc' => 'We foster a culture of creativity and continuous improvement.',
        ],
        'join' => [
            'title' => 'JOIN US',
            'desc' => 'Be a part of a team that values your expertise and passion. Explore opportunities at Corewise.',
            'detailed_desc' => 'We are always looking for new talent to help achieve our vision. If you are ready for a new challenge in a positive environment, we would love to have you.',
            'btn' => 'Explore Careers',
        ],
    ],
    'team_page' => [
        'title' => 'Meet the People Behind the Innovation',
        'subtitle' => 'Our team is the core of our distinctive company. We combine deep expertise and future vision to build sustainable solutions reflecting transparency and institutional strength.',
        'roles' => [
            'flutter' => 'Flutter Developer',
            'n8n' => 'N8n Automation',
            'ceo' => 'Chief Executive Officer',
            'design' => 'Design Lead',
            'data' => 'Data Engineer',
        ],
        'workspace' => [
            'title' => 'A Workspace Built on Clarity',
            'desc' => 'Our workspace is a reflection of our brand—minimal, highly functional, and flooded with clarity. We prioritize structural integrity in our code, our relationships, and our daily operations.',
        ],
        'pillars' => [
            'title' => 'Our Structural Pillars',
            'clarity' => [
                'title' => 'Clarity',
                'desc' => 'Operating with complete transparency, illuminating the path forward for our partners.',
            ],
            'collaboration' => [
                'title' => 'Collaboration',
                'desc' => 'We build our success on solid foundations of trust and active partnership with our clients and team.',
            ],
            'precision' => [
                'title' => 'Precision',
                'desc' => 'Every decision is measured, calculated, and executed with the highest level of detail.',
            ],
        ],
        'join' => [
            'title' => 'Become Part of Our Structure',
            'desc' => 'We are always looking for visionary architects of the digital world.',
            'btn' => 'See Open Roles',
        ],
    ],
    'contact_page' => [
        'title' => 'Contact Us',
        'subtitle' => 'We are here to answer your questions and discuss how Corewise can support your goals.',
        'info' => [
            'title' => 'Contact Information',
            'hq' => 'Headquarters',
            'hq_address' => "Innovation Tower, Floor 42\nKing Fahd Road, Riyadh 12214\nSaudi Arabia",
            'phone' => 'Direct Phone',
            'support' => 'Support & Inquiries',
        ],
        'form' => [
            'name' => 'Full Name',
            'name_placeholder' => 'John Doe',
            'email' => 'Email Address',
            'subject' => 'Subject',
            'subject_placeholder' => 'General Inquiry',
            'message' => 'Message',
            'message_placeholder' => 'How can we help you?',
            'submit' => 'Send Message',
        ],
    ],
];
