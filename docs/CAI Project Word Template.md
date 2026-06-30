**Menoufia National University Faculty of Computers and Artificial Intelligence Program of Internet of Things and Big Data Analytics** 

**HR-Genie Work Smarter, Manage Wiser!** 

**Prepared by:** Shahd Hany AbdEljawad Alrashidy Ahmed Mohammed Mohammed Elshreif Mohammed Walid Rashad SharShar Elsadat Ezzat Elsaid Rajab Mostafa Mohammed Labib 

## **Supervised by:** 

Dr. Heba Omara 

_A Project Thesis Submitted to the Faculty of Computers and Artificial Intelligence in Partial Fulfillment of the requirements for the Award of the Degree of Bachelor of Computers and Artificial Intelligence of Menoufia National University._ 

**Academic Year 2025 - 2026** 

## **Examination Committee** 

The graduation project HR-Genie — Work Smarter, Manage Wiser! 

By: Shahd Hany AbdEljawad Alrashidy Ahmed Mohammed Mohammed Elshreif Mohammed Walid Rashad SharShar Elsadat Ezzat Elsaid Rajab Mostafa Mohammed Labib 

was evaluated and approved by the following committee: 

**Name Signature** Dr. Heba Omara 

(Internal Examiner) 

(External Examiner) 

II 

## **Dedication** 

_I dedicate this work to my supervisor for her guidance and support, and to my parents, teachers, and friends for their encouragement and belief in me throughout this journey._ 

III 

## **Acknowledgments** 

We would like to express our deepest appreciation to our project supervisor, **Dr. Heba Omara** , for her invaluable guidance, insightful feedback, and continuous support throughout the development of this graduation project. Her expertise, encouragement, and commitment to academic excellence have played a vital role in shaping the success of **HR-Genie** . 

We also extend our sincere gratitude to the **Faculty of Computers and Artificial Intelligence at Menoufia National University** for providing a stimulating learning environment, comprehensive academic knowledge, and the resources necessary to carry out this project. The education and experiences gained throughout our studies have been fundamental to the design and implementation of HR-Genie. 

We are grateful to the **open-source communities** and developers behind the technologies and frameworks that supported this project, including Flutter, Laravel, Node.js, MySQL, Laravel Reverb (with pusher-js client), and numerous other tools and libraries. Their contributions continue to empower innovation and collaborative software development worldwide. 

Finally, we would like to thank our **families** , **friends** , and **colleagues** for their unwavering encouragement, patience, and support throughout every stage of this journey. Their belief in us has been a constant source of motivation and strength. 

_-_ _**HR-Genie Team**_ 4 

IV 

## **Abstract** 

HR-Genie (Work Smarter, Manage Wiser!) is a comprehensive business management platform designed to streamline workforce management, internal communication, administrative operations, and organizational productivity within a unified digital ecosystem. Many organizations rely on multiple disconnected tools to manage attendance, payroll, recruitment, task tracking, employee communication, document processing, and operational workflows, resulting in inefficiencies, data fragmentation, and increased administrative complexity. 

The primary objective of HR-Genie is to provide an integrated mobile-first solution that centralizes essential company operations while enhancing collaboration, automation, and decision-making. The platform was developed using Flutter for the mobile application, Laravel for the backend services, MySQL for data management, and a Node.js microservice for GPS-based attendance validation. Additional technologies such as Laravel Reverb WebSockets, OCR services, AI-assisted resume evaluation, and workflow automation tools were incorporated to extend the platform's capabilities. 

HR-Genie offers a wide range of features, including GPS attendance tracking, payroll management, task and project coordination, real-time messaging, document management, OCR text extraction (measured by Word Error Rate (WER)), applicant tracking with AI-powered candidate evaluation (validated against ground-truth expert HR labels to minimize bias), onboarding workflows, asset management, and bilingual Arabic-English support. 

Testing results demonstrated that the platform successfully delivers secure, scalable, and reliable business management services while improving operational efficiency and reducing manual effort. HR-Genie provides organizations with a centralized environment that supports smarter workforce management, enhanced productivity, and more effective organizational operations. 

**Keywords:** Business Management System, Workforce Management, Flutter, GPS Attendance, Real-Time Communication, Task Management, AI Recruitment, OCR Processing, Enterprise Operations 

V 

## **Table of Contents** 

|**Table of Contents**|**Table of Contents**|
|---|---|
|**Abstract.......................................................................................................................... V**||
|**List of Figures .................................................................................................................... 8**||
|**List of Tables ............................................................................................................. 10**||
|**List of Algorithms ................................................................................................... 11**||
|**Chapter 1:**|**Introduction .................................................................................................. 13**|
|**1.1**|**Background**................................................................................................. 13|
|**1.2**|**Problem Statement**..................................................................................... 14|
|**1.3**|**Research Objectives**................................................................................... 15|
|**1.4**|**Significance and Motivation**...................................................................... 15|
|**1.5**|**Scope and Organization**............................................................................ 16|
|**Chapter **|**2: Literature Review Background .................................................. 17**|
|**2.1**|**Overview**..................................................................................................... 17|
|**2.2**|**Existing Competitors**................................................................................. 18|
|**2.3**|**Background Concepts**................................................................................ 20|
|**Chapter **|**3: Methodology ....................................................................................... 22**|
|**3.1**|**Research Design**......................................................................................... 22|
|**3.2**|**Software Development Life Cycle (SDLC) Model**.................................. 23|
|**3.3**|**Requirements Analysis**.............................................................................. 24|
|**3.4**|**System Design**............................................................................................. 25|
|**3.5**|**Implementation Details**............................................................................. 26|
|**3.6**|**Testing Strategy**.......................................................................................... 28|
|**3.7**|**Data Collection and Analysis**.................................................................... 30|
|**Chapter **|**4: System Design and Architecture ................................................ 33**|
|**4.1**|**System Architecture**................................................................................... 33|
|**4.2**|**Database Design**......................................................................................... 35|
|**4.3**|**User Interface Design**................................................................................. 44|
|**Chapter **|**5: Implementation ................................................................................. 49**|
|**5.1**|**Development Environment**....................................................................... 49|
|**5.2**|**Key Functionalities**.................................................................................... 51|
|**5.3**|**Implementation Challenges**....................................................................... 57|
|**Chapter **|**6: Testing and Evaluation .................................................................. 59**|
|**6.1**|**Test Plan**.................................................................................................. 59|
|**6.2**|**Test Cases**............................................................................................... 60|
|**6.3**|**Test Results**............................................................................................ 62|
|**6.4**|**Evaluation Metrics**.............................................................................. 64|
|**6.5**|**User Acceptance Testing (UAT)**................................................... 66|



VI 

**Chapter 7: Results and Discussion ................................................................... 68 7.1 Summary of Results** ............................................................................ 68 **7.2 Discussion and Analysis** .................................................................... 69 **7.3 Limitations** .............................................................................................. 71 **Chapter 8: Deployment ......................................................................................... 72 8.1 Deployment Strategy** .......................................................................... 72 **8.2 Deployment Environment** ................................................................ 73 **8.3 Installation and Configuration** ....................................................... 75 **8.4 Release Management** ........................................................................... 79 **8.5 Monitoring and Logging** ................................................................... 80 **8.6 Maintenance and Support Plan** ..................................................... 83 **Chapter 9: Conclusion and Future Work ...................................................... 85 9.1 Conclusions** ............................................................................................. 85 **9.2 Future Work** .......................................................................................... 87 **References ...................................................................................................................... 88 Appendix A....................................................................................................................... 89 A.1 Code Listings** ........................................................................................ 89 **A.2 User Manuals** ......................................................................................... 90 **A.3 Raw Data** ................................................................................................. 91 

VII 

## **List of Figures** 

|**No.**|**Figure Title**|**Chapter**|
|---|---|---|
|1|HR-Genie Logo|Chapter 1|
|2|Zimyo (accessed June 2026) Logo|Chapter 2|
|3|ZenHR (accessed June 2026) Logo|Chapter 2|
|4|Arriba HRMS (accessed June 2026) Logo|Chapter 2|
|5|Primary HR Management Challenges Survey Result|Chapter 2|
|6|Financial Expenses Survey Result|Chapter 2|
|7|Iterative Software Development Life Cycle Model|Chapter 3|
|8|Detailed Architectural Design of Proposed System|Chapter 4|
|9|Summary of The Proposed System Architecture|Chapter 4|
|10|Entity-Relationship Diagram|Chapter 4|
|11|Home Page Phone View|Chapter 4|
|12|Attendance Taking Phone View|Chapter 4|
|13|Tasks Phone View|Chapter 4|
|14|Optical Character Recognition (OCR) Phone View|Chapter 4|
|15|Web Application Registration Interface (Step 1)|Chapter 4|
|16|Web Application Registration Interface (Step 2)|Chapter 4|
|17|Web Application Registration Interface (Step 3)|Chapter 4|
|18|Web Application Log In Interface|Chapter 4|
|19|Web Application Home Page Interface|Chapter 4|
|20|User Dashboard Interface|Chapter 4|
|21|Attendance Recording Interface|Chapter 4|
|22|Payroll Inquiry Interface|Chapter 4|
|23|Task Management Interface|Chapter 4|
|24|Meeting Calendar Interface|Chapter 4|
|25|Messaging Interface|Chapter 4|
|26|Personal Documents Management Interface|Chapter 4|
|27|Company Drive Interface|Chapter 4|
|28|Optical Character Recognition (OCR) Processing Interface|Chapter 4|



8 

|29|AI HR-Genie Chatbot Interface|Chapter 4|
|---|---|---|
|30|Payment Plans Interface|Chapter 4|
|31|Payment Confirmation Interface|Chapter 4|
|32|Admin Dashboard for Payment Receipt Interface|Chapter 4|
|33|Attendance Tracking (Admin-Only Interface)|Chapter 4|
|34|Asset management (Admin-Only Interface)|Chapter 4|
|35|System Ownership and Development Team Information|Chapter 4|
|36|Company Setting and Join Code Management (Admin-Only Interface)|Chapter 4|
|37|Employee Registration Management (Admin-Only Interface)|Chapter 4|
|38|Official Communication Email (Admin-Only Interface)|Chapter 4|
|39|Admin-Only Warning logs and Management Interface|Chapter 4|
|40|User Management (Admin-Only Interface)|Chapter 4|
|41|Applicant Tracking Dashboard (Admin-Only Interface)|Chapter 4|
|42|Admin-Only Payroll Management Interface|Chapter 4|
|43|n8n Attendance Tracking Workflow|Chapter 5|
|44|Salary Calculation Workflow in n8n|Chapter 5|
|45|Applicant Tracking System (ATS) Workflow in n8n|Chapter 5|
|46|Automated Task Assignment and Selection Workflow in n8n|Chapter 5|
|47|Automated Al Chatbot Workflow in n8n|Chapter 5|
|48|Automated Al Chatbot|Chapter 5|



9 

## **List of Tables** 

|**No.**|**Table Title**|**Chapter**|
|---|---|---|
|1|Comprehensive Project Overview|Chapter 1|
|2|Business Needs Assessment and Proposed Solutions|Chapter 1|
|3|Relationship Between Technical Concepts and System Design|Chapter 2|
|4|Competitive Feature Comparison|Chapter 2|
|5|Methodological Approach and Project Implementation|Chapter 3|
|6|Role - Based Functional Requirements Matrix|Chapter 3|
|7|System Layers, Technologies, and Functional Responsibilities|Chapter 3|
|8|Classification of System Data and Business Intelligence Applications|Chapter 3|
|9|HR-Genie Technology Stack and Development Environment|Chapter 5|
|10|Background Services and Scheduled Task Management|Chapter 5|
|11|REST API Endpoints and System Integration Services|Chapter 5|
|12|Software Testing Strategy and Coverage Matrix|Chapter 6|
|13|Functional Test Case Specification Matrix|Chapter 6|
|14|Testing Results Summary and Quality Metrics|Chapter 6|
|15|Test Execution Results and Defect Resolution Log|Chapter 6|
|16|System Evaluation Metrics and Assessment Results|Chapter 6|
|17|User Acceptance Testing (UAT) Results and Feedback Analysis|Chapter 6|
|18|Application Runtime Processes and Responsibilities|Chapter 8|
|19|Production Environment Hardware Requirements|Chapter 8|
|20|Software Prerequisites and System Dependencies|Chapter 8|
|21|External Service Dependencies and Integration Requirements|Chapter 8|
|22|Default User Accounts and Access Credentials|Chapter 8|
|23|Git Branching Strategy and Workflow|Chapter 8|
|24|Logging Channels and Their Operational Purposes|Chapter 8|
|25|Scheduled Tasks and Monitoring Considerations|Chapter 8|
|26|Issue Severity Levels and Resolution Targets|Chapter 8|
|27|Future Improvements and Development Priorities|Chapter 8|
|28|Database Maintenance Tasks and Schedules|Chapter 8|



10 

## **List of Algorithms** 

|**No.**|**Algorithm Title**|**Description**|**Chapter**|
|---|---|---|---|
|||||
|||**Core HR & Attendance**||
|||||
|1|GPS Geofence<br>Attendance<br>Validation|Validates employee GPS coordinates against the registered company location<br>using a Node.js service (Haversine/Euclidean distance). If within the allowed<br>radius, a check-in is recorded in Laravel; otherwise, the request is rejected with<br>a location error.|Chapter 5|
|2|Attendance Metrics<br>Calculation|Observer in the Attendance model’s boot method that triggers on save to<br>automatically compute attendance metrics (worked hours, lateness, early leave,<br>overtime, half-day, and status) from check-in/out timestamps, ensuring<br>consistent calculations across all update sources.|Chapter 5|
|3|Automatic<br>Attendance<br>Checkout|Scheduled Artisan commands for attendance automation: attendance:auto-<br>checkout runs daily at 01:00 to close unfinished attendance records, with a<br>force mode that closes all sessions at the configured workday end time. A<br>companion command, attendance:calculate-missing, reconstructs attendance<br>status from task-time logs for employees who bypass GPS check-in.|Chapter 5|
|||||
|||**Payroll**||
|||||
|4|Payroll Run and<br>Payslip Generation|Seven-phase payroll engine in PayrollController@processCalculation that<br>generates a payroll run per company and period, processes active employees,<br>aggregates attendance, calculates gross pay (salary, allowances, overtime,<br>bonuses), applies progressive tax rules, deducts capped social insurance, and<br>produces detailed payslips with full breakdowns, while preventing duplicate<br>processing.|Chapter 5|
|5|Multi-Country<br>Progressive Tax<br>Calculation|Strategy-pattern tax engine that loads country-specific rules from<br>CountryTaxRule, using JSON-defined progressive brackets (threshold–rate<br>pairs). It applies marginal taxation across income bands in ascending order<br>and supports multiple GCC countries and Egypt, with extensibility achieved<br>byaddingnew database entries only.|Chapter 5|
|||||
|||**Real-time communication**||
|||||
|6|Real-Time Chat<br>Message<br>Broadcasting|ChatController persists each outgoing message to chat_messages and<br>broadcasts a MessageSent event via Laravel Reverb on the private<br>chat.{userId} channel. Message visibility is governed by a three-tier soft<br>delete system (sender, receiver, global). Unread counts are maintained server-<br>side and pushed in real time to update sidebar badges, removing the need for<br>clientpolling.|Chapter 5|
|||||
|||**Task management**||
|||||
|7|Task Timer and<br>Duration Tracking|Append-only time tracking system where each session is logged in<br>TaskTimeLog with start, pause, and duration tracking, while Task maintains<br>accumulated time and computes remaining effort dynamically. Stale and end-<br>of-daytimers are auto-paused via scheduled Artisan commands.|Chapter 5|
|||||
|||**AI & recruitment**||
|||||
|8|AI Resume Scoring<br>and ATS Ranking|Asynchronous webhook pipeline where AiResumeAnalyzer sends CV data to<br>an n8n workflow with a fire-and-forget request and timeout. n8n analyzes<br>resumes using AI models and returns quality score, job-match percentage,<br>and recommendations via callback to /webhook/ats/update-scores. A<br>weighted ranking score is computed (0.6 AI quality + 0.4 match rate),<br>persisted, and used to sort candidates for HR review.|Chapter 5|
|9|RAG Chatbot<br>Retrieval and<br>Response|RAG-based chatbot pipeline hosted on Hugging Face Spaces that embeds<br>employee queries and retrieves relevant context from a vector index built on<br>internal Arabic HR datasets. Retrieved policy chunks are injected into the<br>prompt to ground responses in company-specific knowledge, with Laravel<br>proxyenforcement and a 60 RPM rate limit.|Chapter 5|



11 

|||||
|---|---|---|---|
|||**Security & authentication**||
|||||
|10|OTP Registration<br>Verification|Three-step registration flow using OTP verification: a 6-digit code is<br>generated and stored in the otps table with an expiry and sent via email; the<br>user validates the code; upon success, the account is activated and a session is<br>created. Session IDs are regenerated on login to mitigate session fixation<br>attacks.|Chapter 5|
|11|Multi-Tenant<br>Company Scoping|Data isolation algorithm applied universally across all controllers and<br>Eloquent relationships. Every database query is explicitly filtered by the<br>authenticated user's company_id, ensuring no cross-tenant data leakage across<br>all 60+ tables. Supplemented by three dedicated session-isolation middleware<br>classes (EnsureAdminSession, EnsureHrSession, EnsureEmployeeSession)<br>that set session flags and redirect users attempting to access dashboards<br>outside their assigned role.|Chapter 5|
|12|Secure File Upload<br>Validation|Centralized FileSecurityService algorithm that validates file content type via<br>MIME detection (independent of the client-supplied extension), sanitizes<br>filenames to remove path traversal and special characters, enforces<br>configurable size limits (10 MB for documents, 5 MB for leave attachments),<br>and applies per-user upload rate limiting of 50 files and 100 MB per hour.<br>Files are stored in private locations accessible only through authenticated<br>download controllers.|Chapter 5|
|||||
|||**Document processing**||
|||||
|13|OCR Document<br>Text Extraction|Multi-stage pipeline: uploaded images or PDFs are routed through a PP-<br>OCRv5 detection model to identify text region bounding boxes; tilted<br>polygon outputs are converted to axis-aligned bounding rectangles<br>via cv2.boundingRect() with safe padding to prevent crop truncation; the<br>cropped regions are passed to the Arabic-specific arabic_PP-<br>OCRv5_mobile_rec recognition model; extracted text and confidence scores<br>are stored in ocr_history; and a daily cleanup command removes stale records<br>beyond the retentionperiod.|Chapter 5|



12 

## **Chapter 1: Introduction** 

HR-Genie is a comprehensive Human Resource Management System (HRMS) that unifies workforce management, task coordination, real-time communication, recruitment, payroll, document processing, and administrative operations within a single integrated platform. By combining modern web technologies with automation and artificial intelligence, the system is designed to improve organizational efficiency, strengthen cross-departmental collaboration, and Work smarter. Manage wiser. support data-driven decision-making across the full Figure 1 - HR-Genie Logo range of human resource functions. 

## **1.1 Background** 

Contemporary organizations are expected to operate with speed, precision, and coordination, yet many still rely on disconnected tools and manual processes to manage core business functions. This fragmentation creates data silos, duplicated effort, and inconsistent records, reducing productivity and limiting effective decision-making. 

HR-Genie addresses these challenges by integrating attendance tracking, payroll processing, applicant tracking, task management, document handling, real-time communication, and administrative workflows into a unified digital ecosystem. Built on a monolithic Model-ViewController architecture using Laravel 12 with Livewire 4.1 for reactive, server-rendered components and backed by a MySQL database, the platform supports multi-tenant operation across multiple companies. It also includes an artificial intelligence layer for applicant resume screening and an Arabic-first conversational assistant. 

HR-Genie was developed primarily for Arabic-speaking markets in the Middle East and North Africa (MENA), with built-in support for country-specific payroll and taxation rules across Egypt, Saudi Arabia, the United Arab Emirates, Kuwait, Qatar, Bahrain, and Oman. 

Table 1 - Comprehensive Project Overview 

|**Aspect**|**Description**|
|---|---|
|Project Title|HR-Genie — Work Smarter, Manage Wiser!|
|System Type|Full-Stack Mobile HR Management Platform|
|Mobile Client|Flutter (Dart) — Android & iOS|
|Backend API|Laravel 12.0 (PHP) — RESTful + WebSocket|
|Attendance Service|Node.js GPS Geofencing Microservice|
|Target Region|MENA Region (Arabic/English bilingual)|
|Target Users|Employees, HR Staff, Administrators, Applicants|



13 

## **1.2 Problem Statement** 

Despite the widespread availability of digital technologies, many organizations continue to manage core human resource functions through a patchwork of disconnected software tools, spreadsheets, email threads, and manual procedures. This fragmented approach leads to duplicated effort, inconsistent data, communication breakdowns, and a measurable decline in operational efficiency. As organizations grow and their workflows increase in complexity, the absence of integration between critical HR functions becomes an increasingly significant constraint on productivity and informed decision-making. 

What modern organizations require is a centralized solution that not only streamlines day-to-day operations but also strengthens collaboration, improves accessibility, and provides real-time visibility into organizational activity. However, the majority of existing HR solutions are narrow in scope, addressing isolated functions rather than offering a unified environment capable of supporting the full breadth of an organization's human resource needs. 

Table 2 - Business Needs Assessment and Proposed Solutions 

||||
|---|---|---|
|**Problem**|**Impact**|**HR-Genie Response**|
||||
||||
|Manual attendance tracking<br>and verification|Inaccurate records, payroll<br>disputes, and reduced<br>accountability|GPS-based geofence attendance through a<br>mobile application|
||||
|Fragmented communication<br>across multiple channels|Delayed responses, information<br>loss, and poor collaboration|Real-time messaging system powered by<br>Laravel Reverb WebSockets|
||||
|Manual payroll calculations<br>and processing|Calculation errors, compliance<br>risks, and administrative<br>overhead|Automated payroll management with payslip<br>generation|
||||
|Paper-based and<br>decentralized document<br>storage|Missing records, limited<br>accessibility, and poor<br>auditability|Centralized digital document management with<br>approval tracking|
||||
|Disconnected operational<br>workflows|Reduced efficiency and<br>duplicated administrative effort|Unified platform integrating workforce and<br>business operations|
||||
|Limited mobile accessibility|Restricted access to<br>organizational services and<br>workflows|Mobile-first Flutter application for Android and<br>iOS|
||||
|Time-consuming recruitment<br>processes|Delayed hiring decisions and<br>inefficient candidate evaluation|Applicant Tracking System (ATS) with AI-<br>assisted resume scoring|
||||
|Manual extraction of<br>information from documents|Increased workload and data-<br>entry errors|Integrated OCR-based document processing<br>and text extraction|
||||
|Lack of multilingual business<br>solutions|Usability challenges in diverse<br>work environments|Full bilingual support with Arabic (RTL) and<br>English (LTR) interfaces|
||||
|Limited visibility into tasks<br>and employee activities|Reduced productivity and weak<br>operational oversight|Integrated task management and workforce<br>coordination tools|



14 

## **1.3 Research Objectives** 

The primary objective of HR-Genie is to deliver a unified, multi-tenant HR platform that eliminates the inefficiencies inherent in fragmented, manual HR systems. 

Its key objectives are to construct an integrated HR ecosystem spanning attendance, payroll, task management, real-time communication, document processing, and recruitment within a single platform; to implement GPS-based attendance verification with automated computation of lateness, absence, and overtime; and to provide real-time communication through a WebSocket-based chat module built on Laravel Reverb. 

HR-Genie further aims to support full Arabic, English, and French bilingual/bilingual operation with dynamic locale switching and right-to-left (RTL) layout handling, and to integrate artificial intelligence capabilities including Arabic Optical Character Recognition (OCR) for document text extraction, AI-assisted resume scoring for recruitment, and a Retrieval-Augmented Generation (RAG) chatbot for Arabic HR knowledge support. The system implements secure, role-based authentication through Laravel Sanctum, complemented by a structured task management module with clearly defined workflows, priorities, and status tracking. 

Finally, the project is designed as a deployment-ready solution, supported by comprehensive technical documentation, defined production checklists, and a clear strategy for ongoing maintenance and scalability. 

## **1.4 Significance and Motivation** 

HR-Genie extends beyond its technical implementation to deliver significant value at both the organizational and academic levels. 

From an organizational perspective, the platform offers a cost-effective solution for modernizing HR operations in MENA institutions by integrating attendance, communication, payroll, document management, and recruitment into a unified multi-tenant system. This integration reduces administrative overhead, improves data accuracy, and enhances operational efficiency while supporting regional tax and labor regulations across seven MENA countries. 

From an academic perspective, HR-Genie demonstrates a comprehensive application of end-to-end software engineering, including requirements analysis, system architecture, relational database design, full-stack web development, real-time communication, AI integration, security implementation, and deployment planning. It showcases the practical use of modern technologies— including Laravel, Livewire, MySQL, Laravel Reverb, and AI-driven workflow automation—within a structured development lifecycle. 

Ultimately, HR-Genie aims to provide a culturally and linguistically adapted HR solution for Arabicspeaking organizations, combining technical excellence with practical relevance to achieve both academic value and real-world operational impact. 

15 

## **1.5 Scope and Organization** 

The scope of HR-Genie encompasses a complete, multi-tenant HRMS built around a Laravel 12 and Livewire 4.1 backend, a MySQL relational database, and a supporting artificial intelligence layer comprising an Arabic OCR pipeline and a Retrieval-Augmented Generation chatbot. The project documentation addresses the full software engineering lifecycle, including system design, database modeling, feature implementation, security analysis, performance evaluation, and deployment. 

The report is organized into a series of chapters, preceded by an abstract and lists of figures, tables, and algorithms, and concluded with references and appendices. Each chapter corresponds to a distinct phase of the system's development lifecycle, providing a structured account of the project's design, implementation, and evaluation. 

16 

## **Chapter 2: Literature Review Background** 

This chapter reviews the literature, concepts, and technological foundations relevant to the HR-Genie project. It examines existing research, industry practice, and contemporary Human Resource Management Systems (HRMS) in order to clarify the current state of the field and to identify the limitations, challenges, and gaps that justify the proposed solution. 

The chapter also situates HR-Genie within its broader academic and industrial context by comparing its objectives, features, and technological approach against those of established systems. It further outlines the theoretical foundations, architectural concepts, and emerging technologies underpinning the project's design and implementation. By synthesizing scholarly research with industry developments, this chapter establishes the conceptual framework that guides the system's subsequent design, implementation, and evaluation. 

## **2.1 Overview** 

Organizational management systems have evolved considerably since their origins as basic recordkeeping tools in the 1970s and 1980s. The emergence of Enterprise Resource Planning (ERP) platforms in the 1990s marked a significant turning point, integrating previously isolated business functions into unified ecosystems. The subsequent proliferation of cloud computing, mobile technologies, and artificial intelligence has elevated such systems from back-office utilities into strategic drivers of organizational productivity. 

To contextualize the problem that HR-Genie addresses, a survey was conducted among business owners, managers, HR personnel, and employees across organizations of varying sizes. The findings revealed a consistent pattern: core operations spanning HR management, attendance tracking, task coordination, recruitment, document storage, communication, and payroll are routinely distributed across multiple disconnected applications. 

These findings expose a clear market gap: while many platforms offer deep specialization within a single domain, few deliver a genuinely unified ecosystem consolidating the full spectrum of organizational operations. This gap forms the primary motivation behind HR-Genie, whose theoretical foundation spans Human Resource Information Systems, workflow automation, serverrendered reactive web architectures, real-time communication, relational database design, rolebased access control, multi-tenant architecture, and artificial intelligence applications in recruitment, document processing, and knowledge management. 

17 

Table 3 - Relationship Between Technical Concepts and System Design 

|**Concept**|**Relevance to HR-Genie**|
|---|---|
|Mobile-first design|Flutter enables a single codebase deployed to Android and iOS, reaching employees<br>on their primary devices|
|RESTful API architecture|Laravel provides a structured, stateless API that the mobile client and any future web<br>client can consume|
|Real-time communication|Laravel Reverb WebSockets enable sub-second message delivery for the employee–HR chat<br>module|
|Relational database<br>modelling|MySQL with Eloquent ORM structures complex HR relationships between users,<br>attendance, payroll, and documents|
|Role-based access control|Spatie Laravel Permission restricts access to sensitive HR data based on user role|
|AI assistance in HR|OCR reduces manual document re-typing; AI resume scoring accelerates candidate<br>shortlisting|
|GPS geofencing|Node.js microservice validates spatial proximity for attendance integrity|



## **2.2 Existing Competitors** 

The Human Resource Management Systems (HRMS) market contains several well-established solutions that provide payroll, attendance management, employee records, recruitment support, and workflow automation. Among the most recognized platforms in the MENA region are Zimyo (accessed June 2026), ZenHR (accessed June 2026), and Arriba HRMS (accessed June 2026). While these systems offer valuable functionality, the market analysis and user survey conducted as part of this project revealed several limitations that continue to challenge organizations, particularly small and medium-sized enterprises (SMEs). 

## **2.2.1 Zimyo (accessed June 2026)** 

is an agile, cloud-based HRMS designed to streamline core HR operations across the MENA region, offering a highly modular y) . platform with automated payroll, attendance tracking, and 4 Zimyo (accessed June 2026) performance evaluation. Its transparent per-user pricing model and highly accessible entry tiers make it an attractive, scalable choice for growing startups and mid-sized teams. 

However, its strict 25-user minimum threshold automatically disqualifies micro-businesses. Beyond headcount limits, the platform locks essential features like recruitment and granular timesheet management behind standalone add-ons, requiring supplementary costs that quickly escalate the baseline expense and increase overall expenditure for growing teams. 

## **Published Pricing (Billed Monthly):** 

- **Basic:** AED 10 / user / month 

- **Standard:** AED 20 / user / month 

- **Enterprise:** AED 30 / user / month _(Minimum 25 users)_ 

- **Add-ons:** Recruit ATS (AED 149 / recruiter / month), Timesheets (AED 3 / user / month) 

18 

## **2.2.2 ZenHR (accessed June 2026)** 

is a premier, enterprise-grade HR platform specifically engineered for the Middle East and North Africa, offering comprehensive workforce lifecycle automation, multi-currency payroll, and localized compliance modules. Its deep alignment with regional labor laws (such as GOSI and WPS) makes it a preferred choice among established, multi-national corporations. 

However, its opaque, quote-only model poses a significant barrier for smaller organizations seeking immediate budget predictability. Beyond procurement friction, the platform's enterprise-heavy architecture and bundled annual commitment requirements lack the agility needed for single-country setups, requiring lengthy sales cycles that increase operational complexity before the software is even deployed. 

## **Published Pricing:** 

- No public per-user list available. Pricing is provided strictly via custom annual subscription packages by quote (varying by country, company size, and requested modules). 

## **2.2.3 Arriba HRMS (accessed June 2026)** 

is a versatile human resource management system built for budget-conscious organizations, offering a core digital suite that covers basic employee profiles, lifecycle events, and attendance tracking. Its highly affordable baseline plans make it an accessible entry-point for small businesses looking to digitize their legacy paperwork. 

However, its heavy reliance on foreign currency benchmarks introduces pricing ambiguity for local MENA deployments. Beyond currency fluctuations, the platform lacks turnkey compliance with specific Middle Eastern labor laws or local Wage Protection Systems, requiring manual administrative workarounds and custom configurations that increase both operational compliance risks and overall internal expenditure. 

## **Published Pricing (Indicative INR Tiers):** 

- **Starter:** ₹79 / user / month 

- **Standard:** ₹119 / user / month 

- **Enterprise:** Custom quote required _(Note: Actual AED/EGP local rates and vendor channel discounts must be verified directly)._ 

19 

## **2.3 Background Concepts** 

Table 4 - Competitive Feature Comparison 

||||||
|---|---|---|---|---|
|**Feature / Criterion**|**Zimyo (accessed June 2026)**|**ZenHR (accessed June 2026)**|**Arriba HRMS (accessed June 2026)**|**HR-Genie**|
||||||
|Attendance Tracking|✓|✓|✓|✓|
|Payroll Management|✓|✓|✓|✓|
|Recruitment (ATS)|◐ _(Add-on)_|✓|✗|✓|
|Performance Management|✓|✓|✗|✓|
|Employee Self-Service|✓|✓|✓|✓|
|Document Management|✓|✓|◐|✓|
|OCR Document Processing|✗|✗|✗|✓|
|Real-Time Employee Chat|✗|✗|✗|✓|
|Task Management|✗|◐|✗|✓|
|Workflow Automation|✓|✓|◐|✓|
|Multi-Country Payroll|◐|✓|✗|✓|
|MENA Labor Law Compliance|◐|✓|✗|✓|
|Public Pricing Availability|✓|✗|✓|✓|
|Suitable for Micro-Businesses|✗|✗|✓|✓|
|Cost Efficiency|Medium|Medium|High|High|



20 

## **Key Findings from the Requirements Analysis:** 

## **PRIMARY HR MANAGEMENT CHALLENGES** 

**==> picture [460 x 114] intentionally omitted <==**

**----- Start of picture text -----**<br>
100 89<br>82<br>74<br>80 67<br>61<br>60<br>40<br>20<br>0<br>Switching between Subscription costs Data duplication Communication delays Manual HR processes<br>platforms<br>**----- End of picture text -----**<br>


Figure 5 - Primary HR Management Challenges Survey Result 

As shown in Figure 5, the survey results reveal a consistent pattern of operational inefficiency driven by fragmented HR tooling. The most prevalent challenge reported was the need to switch between multiple platforms, cited by 89% of participants, followed by excessive subscription costs (82%), data duplication (74%), communication delays (67%), and the persistence of manual HR processes (61%). 

**==> picture [253 x 91] intentionally omitted <==**

**----- Start of picture text -----**<br>
Software subscriptions Other operational costs<br>Other operational<br>costs<br>Software<br>subscriptions<br>**----- End of picture text -----**<br>


Figure 6 – Financial Expenses Survey Result 

As illustrated in Figure 6, the distribution of HR-related expenditure shows that software subscriptions dominate operational costs, indicating a heavy reliance on recurring SaaS tools. This pattern suggests underlying inefficiencies in current procurement practices and highlights a clear opportunity for cost optimization through tool consolidation — a gap that HR-Genie is positioned to address through its unified, single-platform model. 

21 

## **Chapter 3: Methodology** 

This chapter provides a detailed description of the research methodology and development approach adopted in this project. It discusses the methods, tools, and procedures employed to guide the design, implementation, testing, and evaluation of the proposed system, ensuring the successful achievement of the project objectives. 

## **3.1 Research Design** 

The research design adopted for HR-Genie follows a developmental and applied software engineering paradigm, structured around three principal axes: the systematic analysis of organizational requirements, the architectural design of an integrated solution, and the rigorous evaluation of its operational effectiveness. 

The study integrates both descriptive and developmental methodologies. The descriptive dimension examines existing HR operational challenges, competitive solutions, and organizational needs, while the developmental dimension governs the iterative design, implementation, and refinement of the proposed platform. This dual approach ensures that HR-Genie is both technically rigorous and practically aligned with real-world business demands. 

The overarching research framework progresses through five structured phases requirements analysis, system design, implementation, testing, and evaluation each contributing incrementally toward a scalable, secure, and user-centered solution. 

Table 5 - Methodological Approach and Project Implementation 

|||
|---|---|
|**Methodology Element**|**Application in HR-Genie**|
|||
|||
|Problem identification|Analysis of manual HR processes, disconnected tools, and localization gaps in MENA<br>HR software market|
|||
|Requirements analysis|Identification of functional needs per user role and non-functional quality|
|||
|System design|Three-tier architecture (Flutter / Laravel API / Node.js microservice), database schema,<br>UI design|
|||
|Iterative implementation|Module-by-module development: authentication, attendance, chat, tasks, OCR, ATS,<br>payroll, documents|
|||
|Testing|Functional, integration, security, API, and user acceptance testing per module|
|||
|Deployment planning|Environment configuration, release management, monitoring, and maintenance|



22 

## **3.2 Software Development Life Cycle (SDLC) Model** 

The development of HR-Genie was guided by an Iterative Software Development Life Cycle model, selected in response to the system's architectural complexity and the interdependencies among its modules spanning attendance management, payroll processing, recruitment, real-time communication, document management, and task coordination. This model enables incremental delivery, wherein each module is independently designed, implemented, tested, and refined prior to integration into the broader platform. 

In contrast to the traditional Waterfall model, the iterative approach accommodates evolving requirements and stakeholder feedback without disrupting the overall development trajectory — a characteristic that proved essential for HR-Genie, as several functional requirements crystallized only during active implementation and testing phases. Additionally, by distributing development and testing activities across successive cycles, the model inherently reduces project risk, enabling early identification and resolution of issues before they propagate across modules. 

The development progressed through structured iterations: beginning with requirements analysis and infrastructure setup, advancing through the implementation of core modules — authentication, attendance, real-time chat, task management, document processing, AI-assisted recruitment, and administrative workflows — and concluding with system-wide testing, security hardening, and deployment preparation. Each iteration was formally closed with evaluation activities to verify conformance with specified requirements before advancing to subsequent phases. 

Figure 7 - Iterative Software Development Life Cycle model 

23 

## **3.3 Requirements Analysis** 

## **3.3.1 Functional Requirements** 

Functional requirements define the services, operations, and behaviors that the HR-Genie system must provide to meet the needs of its users and support organizational workflows. These requirements were derived from the analysis of human resource management processes, user expectations, and the limitations identified in existing solutions. They specify the actions that users can perform within the system, the interactions between system components, and the business processes that must be supported. 

To ensure clarity and effective system design, the functional requirements were categorized according to user roles. Each role is assigned a distinct set of responsibilities and permissions that align with its operational needs within the organization. The identified requirements serve as the foundation for system implementation and provide a measurable basis for validating the functionality of the proposed solution. 

Table 6 - Role-Based Functional Requirements Matrix 

|||
|---|---|
|**User Role**|**Core Functional Requirements**|
|||
|||
|Employee|GPS check-in/check-out; view attendance history; manage assigned tasks; send and receive<br>real-time chat messages; upload and view personal documents; submit OCR extraction<br>requests; view payslips; update profile and photo; switch between Arabic and English.|
|||
|HR Staff|View and manage employee attendance records; communicate with employees via chat;<br>manage HR document workflows; review and respond to leave requests; access recruitment<br>ATS; run reports.|
|||
|Administrator|Manage payroll runs and payslip approval; configure company settings; manage assets and<br>assignments; create and manage onboarding workflows; record disciplinary actions; generate<br>HR letters as PDF.|
|||
|Applicant|Browse public job listings; submit application with CV and personal details; receive status<br>updates.|



## **3.3.2 Non-Functional Requirements** 

Non-functional requirements define the quality attributes and operational characteristics of the HR-Genie system. While functional requirements specify the services provided by the platform, nonfunctional requirements establish the standards that govern system performance, security, usability, scalability, and maintainability. 

• **Security:** The system shall ensure the confidentiality, integrity, and protection of data through secure authentication and authorization mechanisms. All communications between clients and servers shall be transmitted over secure channels, sensitive credentials shall be encrypted, and access to system resources shall be restricted according to user roles and permissions. 

• **Performance:** The system shall provide responsive and efficient operation under normal workloads. User requests should be processed with minimal latency, and real-time services such as messaging and notifications shall deliver information promptly to support seamless communication and workflow execution. 

24 

• **Usability:** The platform shall provide an intuitive and user-friendly interface that enables users to perform tasks efficiently with minimal training. Consistent navigation, clear visual design, and wellstructured workflows shall enhance user productivity and overall experience. 

• **Bilingual Support:** The system shall support both Arabic and English languages, including appropriate right-to-left (RTL) and left-to-right (LTR) interface layouts. Users shall be able to switch between languages seamlessly without affecting system functionality. 

• **Maintainability:** The software architecture shall be modular and well-structured to facilitate future enhancements, debugging, testing, and maintenance activities. Clear separation of concerns and adherence to software engineering best practices shall support long-term sustainability of the system. 

• **Scalability:** The system shall be capable of accommodating increasing numbers of users, transactions, and organizational data without significant degradation in performance. The architecture shall support future expansion through efficient resource utilization and scalable service design. 

• **Reliability:** The platform shall maintain consistent operation and data availability, minimizing system downtime and ensuring the accuracy of business-critical processes such as attendance tracking, payroll management, and document handling. 

• **Deployability:** The system shall support deployment across various hosting environments with clear installation, configuration, and maintenance procedures. The deployment process shall enable efficient release management and facilitate future updates and system upgrades. 

## **3.4 System Design** 

## **3.4.1 Architectural Design** 

HR-Genie follows a **Monolithic MVC architecture** built on Laravel 12, enhanced with Livewire 4.1 for reactive server-rendered UI. The system is organized into three distinct session scopes — Guest, Authenticated Web, and API — each protected by its own middleware pipeline. Real-time capabilities are handled via Laravel Reverb (WebSocket server), and asynchronous AI workflows are delegated to n8n automation engine. The architecture enforces strict multi-tenant isolation, ensuring every data query is scoped to the authenticated user's company. 

## **3.4.2 Module Design** 

HR-Genie is structured into **17 functional modules** , each encapsulated with its own controllers, models, views, and routes. Core modules include Attendance Management, Payroll Processing, Applicant Tracking System (ATS), Document Management, Task Management, Real-Time Chat, Calendar & Events, Employee Onboarding/Offboarding, Disciplinary Actions, HR Letters, Asset Management, OCR Processing, and an AI-powered Chatbot. Each module operates independently while sharing a unified authentication, notification, and broadcasting layer, ensuring both cohesion and separation of concerns. 

25 

## **3.4.3 Database Design** 

The database consists of **60+ relational tables** across 8 functional domains, managed through MySQL with Eloquent ORM. The schema is built around a central companies table as the multitenant root, with all employee and operational data isolated by company_id. Key design decisions include composite unique indexes for attendance records, JSON columns for flexible payroll breakdowns, self-referencing foreign keys for hierarchical document folders and manager relationships, and a progressive tax rules table supporting 7 MENA countries. Foreign key constraints follow cascade, set-null, or restrict strategies based on data criticality. 

## **3.4.3 User Interface Design** 

The frontend is built with **Tailwind CSS 3** , Alpine.js, and Livewire components, delivering a responsive, mobile-friendly interface with full RTL (Right-to-Left) support for Arabic. The authenticated layout features a glassmorphism-styled sidebar with role-based navigation, dynamically rendering menu items based on the user's role. The UI is organized into role-specific dashboards — Employee, HR, and Admin — each presenting contextually relevant data and actions. A consistent toast notification system and real-time badge updates provide seamless user feedback across all modules. 

## **3.4.4 Technology Stack Selection** 

HR-Genie is built on a carefully selected modern stack tailored for enterprise HR needs in the MENA region. **PHP 8.3 with Laravel 12** serves as the backend framework, providing robust MVC structure, security features, and an extensive ecosystem. **Livewire 4.1** eliminates the need for a separate frontend framework while delivering reactive UI. **MySQL** handles relational data with **Redis** available for caching and queue optimization. AI capabilities are powered by fine-tuned **Llama 3.1, DeepSeek, and Qwen models** , with a RAG-based chatbot hosted on Hugging Face Spaces. **n8n** orchestrates AI workflow automation for resume scoring and attendance reporting, while **Laravel Reverb** enables scalable WebSocket communication. 

## **3.5 Implementation Details** 

## **3.5.1 Programming Languages** 

HR-Genie is primarily built on **PHP 8.3** as the core server-side language, leveraging modern features such as typed properties, named arguments, and union types for cleaner and more maintainable code. **JavaScript** handles client-side interactivity through Alpine.js and Laravel Echo, while **SQL** drives all relational database operations via Eloquent ORM. The frontend styling is managed through **Tailwind CSS utility classes** , and multi-language support is implemented across **Arabic** and **English** using Laravel's built-in localization system. 

26 

## **3.5.2 Frameworks & Libraries** 

The backbone of HR-Genie is **Laravel 12** , providing the full MVC structure, routing, middleware pipeline, authentication, and ORM. **Livewire 4.1** extends Laravel into a reactive component model, enabling dynamic UI updates without full-page reloads or a separate JavaScript framework. **Spatie Laravel Permission** handles the role-based access control system with 5 defined roles. **Laravel Sanctum** secures the API layer with token-based authentication for mobile integration. PDF generation for payslips and HR letters is handled by **barryvdh/laravel-dompdf** , while **smalot/pdfparser** enables PDF text extraction for OCR workflows. 

## **3.5.3 Tools & DevOps** 

**Vite 7.0** serves as the frontend build tool, handling asset bundling, minification, and versioning for production. **Composer** manages all PHP dependencies, while **NPM** handles JavaScript packages. Database schema evolution is managed through **67 Laravel migration files** , ensuring consistent and version-controlled schema changes across environments. The project supports deployment on **Railway** via a configured Procfile and nixpacks.toml, as well as **Laravel Cloud** and traditional **VPS/Nginx** environments. **PHPUnit and Pest** are used as the testing framework, with 23 test files covering core system behavior. 

## **3.5.4 Specific Techniques** 

**Multi-Tenancy** is enforced at the query level by scoping every database operation to the authenticated user's company_id, preventing any cross-company data leakage without requiring separate databases or schemas. 

**Automatic Attendance Calculation** is implemented via Eloquent's boot() method, registering a saving event on the Attendance model that automatically computes total hours, lateness, overtime, early leave, and status flags on every record save — eliminating the need for manual calculation triggers. 

**Progressive Payroll Engine** applies country-specific tax brackets and social insurance rules stored in the country_tax_rules table, supporting 7 MENA countries. The payroll calculation iterates each employee's attendance stats, overtime, and financial transactions to produce a fully itemized payslip with JSON-structured allowance and deduction breakdowns. 

**Real-Time Communication** is achieved through **Laravel Reverb** as the WebSocket server paired with **Laravel Echo** on the client side. Three private channels chat.{userId}, tasks.{userId}, and attendance.{userId} — broadcast live updates for messages, task changes, and attendance events respectively. 

**AI Integration** leverages **n8n** as an asynchronous workflow engine for ATS resume scoring. Resumes are dispatched to n8n via webhook, analyzed using fine-tuned AI models, and results are returned via a callback endpoint. The composite ranking score is computed as (AI score × 0.6) + (match percentage × 0.4). A separate **RAG-based chatbot** is hosted on Hugging Face Spaces, proxied through Laravel with a 60 requests-per-minute rate limit. 

27 

**Session Isolation** is enforced through three dedicated middleware classes employee.session, hr.session, and admin.session each setting a session flag and redirecting users away from dashboards that don't match their role, preventing unauthorized cross-role access. 

**File Security** is handled by the FileSecurityService, which validates file content type beyond mere extension checking, sanitizes filenames, enforces size limits, and applies upload rate limiting of 50 files and 100MB per hour per user. 

Table 7 - System Layers, Technologies, and Functional Responsibilities 

||||
|---|---|---|
|**Architecture Layer**|**Technology**|**Responsibility**|
||||
||||
|Mobile Presentation|Flutter (Dart), BLoC /<br>ValueNotifier|User interface, local state, API calls, Laravel Reverb (with pusher-js client) Echo<br>subscription, localization|
||||
|Backend Application|Laravel 12.0 (PHP), Laravel<br>Sanctum|Authentication, authorization, business logic, data<br>validation, broadcasting|
||||
|Data Storage|MySQL, Eloquent ORM|Relational data persistence, relationships, indexes,<br>migrations|
||||
|Real-Time Layer|Laravel Reverb (with pusher-js client) WebSocket, Laravel<br>Broadcasting|Private channel management and message event<br>propagation|
||||
|GPS Microservice|Node.js (Express)|Haversine-formula distance validation between<br>employee and company coordinates|
||||
|AI / Automation|n8n workflow, OCR<br>notebook, Hugging Face<br>RAG API|Resume scoring, document text extraction, HR<br>chatbot Q&A|



## **3.6 Testing Strategy** 

## **3.6.1 Unit Testing** 

Unit tests target individual components in isolation, focusing on the system's core business logic. Key areas covered include attendance metric calculations within the Attendance model's boot() method, payroll tax bracket computations in the CountryTaxRule model, composite AI scoring calculations in the ATS module, and file validation logic within FileSecurityService. These tests ensure that each calculation, transformation, and validation rule produces correct and consistent results independently of the broader system. 

## **3.6.2 Integration Testing** 

Integration tests verify the interaction between multiple components working together. Critical integration points tested include the full attendance check-in/check-out flow from HTTP request through middleware, controller, model auto-calculation, and database persistence. The payroll processing pipeline is tested end-to-end from payroll run creation through employee iteration, tax computation, and payslip generation. API authentication via Laravel Sanctum is validated to ensure tokens are correctly issued, verified, and revoked across all protected endpoints. 

28 

## **3.6.3 System Testing** 

System testing validates HR-Genie as a complete, fully integrated application. This includes testing the role-based access control system to confirm that employees, HR managers, admins, file managers, and super admins can only access their permitted routes and dashboards. Multi-tenant isolation is systematically verified to ensure no data leakage occurs between companies. Real-time broadcasting is tested across the chat, task, and attendance channels to confirm WebSocket events are correctly fired and received. The full OTP-based registration flow and session isolation middleware behavior are also covered at this level. 

## **3.6.4 Acceptance Testing** 

Acceptance testing is conducted against real-world HR workflows to confirm the system meets business requirements. Key acceptance scenarios include an employee completing a full attendance cycle — check-in, task logging, and check-out — with correct metric computation. An HR manager running a complete payroll cycle from salary definition through calculation, approval, and payslip distribution. A recruiter processing a job application from submission through AI analysis, shortlisting, and status update. These scenarios validate that HR-Genie delivers its intended value to end users across all roles 

## **3.6.5 Testing Tools** 

**PHPUnit** serves as the foundation for all backend test execution, providing assertions, test lifecycle hooks, and test suite organization. **Pest** extends PHPUnit with an expressive, readable syntax that simplifies writing and maintaining test cases. **Laravel's HTTP Testing Helpers** (actingAs(), postJson(), assertRedirect(), assertStatus()) enable full simulation of authenticated HTTP requests without requiring a live browser. **Laravel's Database Testing Helpers** (RefreshDatabase, assertDatabaseHas(), assertDatabaseMissing()) ensure a clean database state for each test run. For frontend and real-time behavior, manual testing is supplemented by browser-based validation of Livewire component interactions, WebSocket event delivery, and RTL layout rendering across Arabic, English, and French locales. 

## **3.6.6 Testing Gaps & Recommendations** 

It is acknowledged that the current test suite of **23 test files** does not fully cover the complexity of the system. The most critical gaps identified are the absence of automated tests for the payroll calculation engine, ATS AI scoring pipeline, and Livewire component interactions. It is strongly recommended that future development prioritizes expanding test coverage in these areas, introducing **feature tests** for all API endpoints, and implementing **automated browser testing** using Laravel 

29 

## **3.7 Data Collection and Analysis** 

A core challenge faced during the development of HR-Genie was the complete absence of a suitable Arabic dataset for the HR domain. All publicly available datasets reviewed during the early stages of the project were either English-only, too generic, or not structured for Arabic retrieval-based question answering. This necessitated the creation of a fully custom **Arabic HR RAG Dataset** , built from the ground up by the project team to serve as the knowledge foundation for the HR-Genie AI chatbot. 

## **3.7.1 Data Collection Method** 

**Stage 1 — Domain Selection:** The Human Resources domain was selected as the target because employees frequently ask policy and procedure questions that require accurate, grounded answers. The domain was scoped to cover five core HR knowledge areas: company culture, complaints and grievances, documents and certificates, employee procedures, and internal policies. 

**Stage 2 — Arabic Content Creation:** Arabic HR policy knowledge chunks and realistic employee FAQ pairs were manually authored to reflect real-world HR scenarios in the MENA region. Content was written in Modern Standard Arabic to ensure broad comprehension across target markets including Egypt, Saudi Arabia, and the UAE. 

**Stage 3 — Categorization:** Each record was assigned both an English category identifier and an Arabic category label — for example, company_culture and ثقافة الشركة   to support both backend processing and user-facing display. 

**Stage 4 — Metadata Design:** Structured metadata fields were added to every record, including id, keywords, language, source_file, source_section, and type, enabling precise filtering and retrieval within the RAG pipeline. 

**Stage 5 — Embedding Text Preparation:** A dedicated text_for_embedding field was constructed for each record by combining the category, topic or question, content or answer, and keywords into a single Arabic text string. This combined representation significantly improves semantic accuracy during vector indexing. 

**Stage 6 — Evaluation Data Creation:** A separate evaluation set was prepared with user questions paired with ground-truth answers, expected categories, difficulty levels, and origin labels to enable systematic measurement of RAG retrieval and answer quality. 

**Stage 7 — JSONL Export:** All data was exported into three structured JSONL files — knowledge_chunks.jsonl, faq_pairs.jsonl, and eval_set.jsonl — and published as a public Hugging Face dataset repository at huggingface.co/datasets/sharshar1/arabic-hr-rag-dataset. 

30 

## **3.7.2 Data Analysis** 

Once collected, the dataset was analyzed across three dimensions to ensure quality and fitness for the RAG pipeline: 

**Structural Analysis** verified that every record conformed to the defined schema, with all required fields present, correctly typed, and consistently formatted across all three JSONL files. 

**Coverage Analysis** confirmed that all five target HR categories were sufficiently represented across knowledge chunks and FAQ pairs, ensuring the retrieval system could respond to questions from any major HR domain without knowledge gaps. 

**Evaluation Analysis** used the eval_set.jsonl ground-truth answers to measure RAG system performance. Each test question was passed through the retrieval pipeline, and the generated answer was compared against the expected ground-truth answer to assess retrieval accuracy and response quality. Difficulty levels — easy, medium, and hard — were distributed across the evaluation set to test system robustness under varying query complexity. 

Table 8 - Classification of System Data and Business Intelligence Applications 

||||
|---|---|---|
|**Data Category**|**Representative Fields**|**Analytical Application**|
||||
||||
|Attendance|ID, date, check-in/out times, GPS<br>coordinates, total hours, minutes, overtime|Monthly attendance summaries, lateness trends,<br>overtime analysis, payroll inputs|
||||
|Payroll|Employee salary, allowances, deductions,<br>tax, insurance, net salary, payslip ID|Payroll accuracy verification, period-over-period<br>salary comparison, compliance reporting|
||||
|Recruitment|Applicant details, CV, AI score, match<br>percentage, status history|Candidate pipeline analytics, source quality,<br>time-to-hire metrics|
||||
|Tasks|Assignee, priority, due date, status, time<br>logs, estimated vs. actual hours|Productivity analysis, deadline adherence,<br>workload distribution|
||||
|Documents|Owner, type, upload date, approval status,<br>expiry date, access log|Document compliance, expiry alerts, access audit|
||||
|Chat messages|Sender, receiver, timestamp, read status|Communication volume, response time, unread<br>message counts|



The table outlines the primary HR and workforce management data domains captured within the system and highlights their corresponding analytical applications. By integrating attendance, payroll, recruitment, task management, document control, and communication data, organizations can generate comprehensive operational insights, support data-driven decision-making, improve workforce productivity, ensure regulatory compliance, and enhance overall HR process efficiency. 

31 

## **3.7.3 Data Collection Example** 

The following examples illustrate the structure of records collected across the three dataset files: **Knowledge Chunk Record** (knowledge_chunks.jsonl): 

## **FAQ Pair Record** (faq_pairs.jsonl): 

## **Evaluation Set Record** (eval_set.jsonl): 

32 

## **Chapter 4: System Design and Architecture** 

This chapter elaborates on the detailed design of the HR-Genie software system. It presents the three-tier system architecture, explains the security design for authentication and authorization, describes the relational database schema, and outlines the user interface design principles applied across the Flutter mobile application and the Laravel web administration panel 

## **4.1 System Architecture** 

HR-Genie follows a **Monolithic MVC (Model–View–Controller)** architecture built with **Laravel 12** and **Livewire 4.1** , organized into three layers: **Presentation** , **Application** , and **Data** . This structure promotes maintainability, clear separation of concerns, and future scalability while supporting both web and mobile platforms. 

## **Tier 1 – Presentation Layer** 

The presentation layer delivers the user experience across two platforms: 

- **Web Platform:** Built using Blade, Livewire 4.1, Tailwind CSS, and Alpine.js, providing a responsive dashboard for administrators, HR staff, and employees. 

- **Mobile Platform:** Developed with Flutter and connected to the backend through REST APIs secured by Laravel Sanctum. 

**Tier 2 – Application Layer** 

The application layer contains the system’s business logic and request processing. 

- **Web Requests:** Managed through controllers, Livewire components, and middleware that handle authentication, authorization, validation, and role-based access. 

- **Mobile Requests:** Processed through API endpoints that expose attendance, payroll, tasks, chat, and other services securely. 

Specialized services support key features such as AI-powered resume analysis, secure file handling, and controlled code execution. 

## **Tier 3 – Data Layer** 

The data layer manages data persistence and storage. 

- **Web and Mobile Data Access:** Both platforms interact with a shared MySQL database through Eloquent ORM. 

- **Data Isolation:** Company-level multi-tenancy is enforced using company_id scoping to ensure data separation. 

- **Storage & Performance:** Redis can be used for caching and queues, while Laravel Filesystem supports local and S3-compatible storage. 

33 

Can also be mapped as 

Browser / Mobile App 

↓ 

Nginx / Apache → public/index.php → Laravel Bootstrap 

↓ 

Global Middleware (SecurityHeaders, SanitizeInput) ↓ 

Route Matching (web / api / auth / console) 

↓ 

Web Middleware (SetLocale, StartSession, VerifyCsrfToken) ↓ 

Role Middleware (admin.session / hr.session / employee.session) ↓ Controller Method 

↓ 

Business Logic (Models / Services / Helpers) ↓ 

Database Query (Eloquent ORM → MySQL) ↓ 

Response (Blade View / JSON / PDF / File) ↓ 

Livewire / Echo Real-Time Interactivity 

34 

## **AI & Automation Architecture** 

HR-Genie integrates two AI systems operating through different mechanisms. The **ATS Resume Scoring** system uses **n8n** as an asynchronous workflow engine. When an HR manager triggers resume analysis, the resume is dispatched to n8n via webhook with a 10-second fire-and-forget timeout. n8n processes the resume using fine-tuned AI models and returns the results via a callback endpoint. The composite ranking score is computed as 

(AI score × 0.6) + (match percentage × 0.4). 

The **Arabic HR Chatbot** is powered by a RAG (Retrieval-Augmented Generation) system hosted on Hugging Face Spaces. The chatbot uses the custom Arabic HR dataset comprising knowledge chunks, FAQ pairs, and an evaluation set as its knowledge base. Employee queries are embedded, matched against the vector index, and answered with policy-grounded Arabic responses. The chatbot is proxied through Laravel with a rate limit of 60 requests per minute. 

## **4.2 Database Design** 

The HR-Genie database consists of **57 tables** organized into seven functional domains within a multi-tenant relational schema. 

**Core Tenant & Identity** — The companies table serves as the top-level tenant entity, with each users record storing a full employee profile including personal details, employment data, and salary information. Access control is enforced through roles and permissions tables. 

**Attendance & Scheduling** — The attendances table captures check-in/check-out records with GPS coordinates, overtime, and late/early-leave flags, linked to work_locations for geofence validation and work_schedules for shift management. 

**Task Management** — Tasks support priority, status, and progress tracking with built-in time logging, subtasks, comments, attachments, and extension requests, enabling a fully auditable workflow. 

**Payroll & Compensation** — Reusable salary templates define compensation structures that feed into payroll runs and payslip generation. Country-specific tax and social insurance rules ensure multi-region compliance, with all transactions recorded in financial_transactions. 

**HR Operations** — Covers the full employee lifecycle including AI-scored recruitment, structured onboarding, leave management, overtime, disciplinary actions, and HR letters. 

**Document Management** — A hierarchical folder structure organizes company documents with versioning support, role-based access control, and a full audit trail. 

**Communication & Collaboration** — Real-time messaging supports replies, forwarding, and soft deletion, complemented by shared calendar events and a system-wide notification mechanism. 

**Automation & AI Integration** — Dedicated tables support n8n workflow automation, AI-driven applicant tracking, and document OCR processing. 

35 

36 

37 

38 

39 

40 

41 

42 

Figure 10 – Entity-Relationship Diagram 

43 

## **4.3 User Interface Design** 

**The HR-Genie** user interface is developed using Livewire 4.1, Tailwind CSS 3, and Alpine.js, with full support for Right-to-Left (RTL) rendering to accommodate Arabic as the default language. The frontend is organized into four main layout types: a centered authentication layout for guest pages, a full dashboard layout for authenticated users with sidebar and notifications, a minimal chatbot layout for conversational interactions, and a public marketing layout featuring a mega-menu for structured navigation and content access. 

**The sidebar navigation** focuses on delivering a role-based and visually enhanced navigation system. It is implemented as a 506-line Livewire component using a glassmorphism design with blur and gradient effects. Menu items are dynamically rendered based on user roles, ensuring proper access control across modules such as Attendance Management and File Manager. It also includes real-time chat indicators and supports Arabic, English, and French language switching. 

**The dashboard system** focuses on providing role-specific interfaces for different users. The Employee Dashboard displays leave balances, daily tasks, a mini calendar, and attendance check-in/out in a compact four-column layout. The Admin Dashboard focuses on operational oversight through KPI cards, including headcount, attendance, payroll summaries, and pending tasks, along with quick actions and a live activity feed. 

**The reactive component layer** focuses on enabling dynamic functionality through 13 Livewire components without page reloads. The TaskManager component is the most complex, supporting CRUD operations, timers, subtasks, Kanban drag-and-drop, and extension requests. Other components include AttendanceManager for GPS-based tracking, FileManager for in-browser editing, and NotificationDropdown for real-time alerts. 

**The styling system** focuses on maintaining a consistent and scalable design using Tailwind CSS with custom variables and enhancements. It defines theme elements such as accent colors and sidebar dimensions, along with animations and scrollbar customization. It also supports dynamic RTL/LTR switching based on the active language. 

**The real-time system** focuses on enabling instant updates using Laravel Echo and Laravel Reverb. It broadcasts events such as chat messages, task updates, and attendance changes through private WebSocket channels, eliminating the need for polling and ensuring live synchronization across users. 

**The notification system** focuses on delivering consistent user feedback through a global x-toast component. It supports success, error, warning, and informational messages, with auto-dismiss behavior, progress indicators, and optional confirmation modals with callback support. 

44 

45 

46 

47 

48 

## **Chapter 5: Implementation** 

This chapter presents the implementation of HR-Genie, a comprehensive AIaugmented Human Resource Management System (HRMS) designed for organizations in the MENA region. It consolidates the technical architecture, implementation details, security controls, and evaluation outcomes into a coherent, thesis-ready chapter. The chapter demonstrates how the conceptual design described in earlier chapters was translated into a working enterprise application with real-time communication, payroll automation, AI-powered recruitment support, Arabic OCR processing, and multi-tenant security. 

## **5.1 Development Environment** 

The development environment for **HR-Genie** was selected to support the requirements of an enterprise-grade, multi-tenant Human Resource Management System (HRMS) for the MENA region. The chosen technologies emphasize scalability, reliability, maintainability, and strong ecosystem support while enabling real-time communication, multilingual capabilities, regional payroll compliance, and a responsive user experience. 

## **5.1.1  Backend Stack** 

HR-Genie is developed using **PHP** and the **Laravel** framework, following a monolithic **ModelView-Controller (MVC)** architecture enhanced with a service layer. Laravel was chosen for its mature ecosystem, built-in support for authentication, task scheduling, queues, broadcasting, and database management through the Eloquent ORM. 

Real-time communication is implemented using **Laravel Reverb** , enabling WebSocket-based bidirectional communication without relying on external services. This approach reduces infrastructure costs while ensuring that sensitive HR data remains within the application's environment. 

Authentication is managed through **Laravel Sanctum** , supporting both session-based authentication for web users and token-based authentication for mobile API access. Role-Based Access Control (RBAC) is implemented using **Spatie Laravel Permission** , defining five user roles: **Super Admin, Admin, HR, File Manager,** and **Employee** . Access permissions are enforced through middleware and controller-level authorization to ensure secure access to system resources. 

## **5.1.2  Frontend Stack** 

The frontend is built with **Laravel Livewire** , enabling reactive and dynamic user interfaces while maintaining a single Laravel codebase. Livewire eliminates the need for a separate JavaScript singlepage application (SPA), simplifying development and reducing application complexity. 

User interface styling is implemented using **Tailwind CSS** , whose utility-first approach and native Right-to-Left (RTL) support make it well suited for Arabic-language interfaces. **Alpine.js** provides lightweight client-side interactivity for features such as dropdown menus, modal dialogs, and dynamic form behavior without introducing the overhead of larger JavaScript frameworks. 

49 

Frontend assets are managed using **Vite** , which provides efficient asset bundling, code optimization, and fast hot-module replacement during development. 

## **5.1.3  Infrastructure and Tooling** 

MySQL 8.0 serves as the primary relational database, hosting 67 migration-defined tables with composite unique indexes, foreign key constraints, and a multi-tenant data partitioning strategy based on company_id. Queue processing and caching default to the database driver to simplify the initial deployment, but the configuration is structured for a straight-forward migration to Redis when horizontal scaling demands arise. 

n8n, deployed as a self-hosted workflow automation server, handles asynchronous AI processing tasks most notably the AI-powered resume analysis pipeline in the Applicant Tracking System (ATS) module. The Hugging Face Spaces platform hosts the Retrieval-Augmented Generation (RAG) API that backs the HR support chatbot. Git provides version control, and the PHPUnit/Pest testing framework covers 23 test files targeting core application behaviour. 

Table 9 - HR-Genie Technology Stack and Development Environment 

|**Component**|**Technology / Version**|**Role in**|
|---|---|---|
|**Programming**<br>**Language**|PHP 8.3|Core backend language with strict typing, enums, and fibers<br>support|
|**Web Framework**|Laravel 12.0|Full-stack MVC framework providing routing, ORM, queuing,<br>broadcasting, and caching layers|
|**Reactive Frontend**|Livewire 4.1|Server-rendered reactive UI components eliminating the need<br>for a separate JavaScript SPA framework|
|**CSS Framework**|Tailwind CSS 3.1|Utility-first CSS framework with RTL (right-to-left) support<br>for Arabic localization|
|**JavaScript Tooling**|Alpine.js / Vite 7.0|Lightweight client-side interactivity bundled and minified via<br>Vite for optimized asset delivery|
|**WebSocket Server**|Laravel Reverb 1.0|First-party Laravel WebSocket server powering real-time chat,<br>task updates, and attendance events|
|**Database**|MySQL 8.0|Primary relational database hosting 60+ tables across all<br>functional modules|
|**ORM**|Eloquent ORM|Active-record ORM with 51 models, 87+ relationships, and<br>automatic metric calculation via model observers|
|**Authentication**|Laravel Sanctum 4.3|Dual authentication: session-based for web and token-based<br>(Bearer) for the mobile API|
|**Queue / Cache**|Database (Redis-ready)|Database-backed queues and cache configured for easy<br>migration to Redis in production|
|**AI Workflow**<br>**Automation**|n8n (self-hosted)|Orchestrates AI-powered resume analysis and attendance<br>reporting via webhook-triggered workflows|
|**RAG Chatbot**|Hugging Face Spaces|Hosts the Retrieval-Augmented Generation API endpoint for<br>the HR support chatbot|
|**Version Control**|Git|Source control with branch-based development workflow|
|**IDE / Editor**|VS Code / PhpStorm|Primary development environments with Laravel-specific<br>extensions|
|**Testing**|PHPUnit / Pest|Unit and feature testing framework with 23 test files covering<br>core modules|
|**OS / Server**|Ubuntu 24 / Nginx|Linux-based production environment with Nginx as the<br>reverse proxy andPHP-FPMprocessmanager|



50 

## **5.2 Key Functionalities** 

HR-Genie encompasses seventeen distinct functional modules. The sections below detail the implementation of the most technically significant among them, covering the data flows, algorithms, design patterns, and integration mechanisms that underpin each subsystem. 

## **5.2.1  Attendance Management** 

The attendance module automates the : . an ono . complete employee time-tracking lifecycle, encompassing GPS-based check-in and check-out, together with the automatic calculation of lateness, overtime, and absence. It is implemented using a model–observer pattern within the Attendance Eloquent model, in which a saute cca izes ~n i saving event registered in the model's boot() method triggers the S Li maeetOer.odeaeor ™ oe calculateAttendanceMetrics() function on Figure 43 - n8n Attendance Tracking Workflow every database write. This design ensures that attendance calculations remain consistent across all entry points into the system, including HTTP requests, queued jobs, scheduled Artisan commands, and external automation flows orchestrated through n8n. 

The check-in process employs an updateOrCreate strategy keyed on the composite pair [user_id, date], preventing duplicate attendance entries while still permitting legitimate updates to an existing record. GPS coordinates submitted at check-in are validated and matched to the nearest registered work location through distance-based calculation, providing a geofenced verification of physical presence. Leave requests are subject to a strict validation pipeline governing leave type, date constraints, and file attachment rules, with portions of the leave workflow further enhanced through n8n automation to handle notifications and downstream processing. 

To ensure operational reliability, scheduled Artisan commands address edge cases such as missed check-outs and incomplete attendance records. These commands run automatically to close open attendance sessions at the end of the working day and to reconstruct attendance data for cases in which GPS-based check-in was not used. Selected scheduled processes are additionally mirrored through corresponding n8n workflows, further strengthening reliability and providing an independent layer of monitoring. 

The module draws upon several interrelated database tables — attendances, leave_requests, leave_balances, work_schedules, attendance_settings, and work_locations — which together form a centralized structure for comprehensive workforce time-tracking and management. 

51 

## **5.2.2  Multi-Country Payroll Engine** 

The payroll engine, implemented in PayrollController@processCalculation, represents the most algorithmically intensive component of X@eeeseo es aw HR-Genie. Its execution follows a structured F es Bom o . multi-phase pipeline that ensures accurate and auditable salary computation. The process begins with the creation of a PayrollRun record in draft status, scoped to the relevant company . TE on and pay period. The system then iterates over all active employees with valid salary records and aggregates attendance data, including ad ga meet oer. eades or e22 present days, absences, late occurrences, and Figure 44 - Salary Calculation Workflow in n8n overtime hours derived from the attendances table. 

Gross salary is calculated by combining the base salary with structured allowances, overtime compensation based on configured multipliers, and any additional bonuses recorded in financial transactions. Income tax is then applied using a progressive model defined in the CountryTaxRule structure, which stores country-specific tax brackets as ordered threshold-rate pairs. The engine applies marginal taxation across income bands to ensure accurate calculations. Social insurance deductions are then applied according to country-specific rules, including applicable salary caps such as the Egypt monthly threshold. The final net salary is computed after subtracting taxes, insurance, and penalties, and a detailed Payslip record is generated with full allowances and deductions breakdown for auditability. 

A key enhancement in this system is the integration of **n8n automation** , which is used to implement the salary calculation workflow and orchestrate parts of the payroll pipeline. This includes triggering calculation processes, managing workflow execution, and ensuring consistent processing across payroll runs without relying solely on manual or synchronous backend execution. 

The system also adopts a Strategy-based architecture for multi-country tax handling, where each CountryTaxRule entry (e.g., Egypt, Saudi Arabia, UAE, Kuwait, Qatar, Bahrain, and Oman) encapsulates its own tax brackets and insurance rules. This design allows new jurisdictions to be added through configuration without modifying the application code. To ensure data integrity, processed overtime and financial transaction records are flagged after inclusion to prevent duplication across payroll cycles. The payroll approval flow transitions from draft to approved and finally to paid status, with PDF generation handled via barryvdh/laravel-dompdf for official payslip output. 

52 

## **5.2.3  Applicant Tracking System with AI Resume Scoring** 

The The Applicant Tracking System (ATS) implements a complete recruitment pipeline that spans from public job posting to AI-driven candidate ranking. External applicants submit applications through the public careers page, while internal employees apply via a dedicated portal at /dashboard/employee/ats/apply. Both entry points generate Applicant records that are immediately registered in the ATS dashboard with an initial status for processing and review. 

AI-powered resume evaluation is Figure 45 - Applicant Tracking System (ATS) Workflow in n8n integrated through an asynchronous workflow built around **n8n automation** . When an HR user initiates analysis, the AiResumeAnalyzer service sends the candidate’s resume to a configured n8n webhook using a non-blocking HTTP request with a 10-second timeout to preserve system responsiveness. The n8n workflow processes the document using a fine-tuned language model and returns results to HR-Genie via the /webhook/ats/update-scores endpoint, including an AI quality score, a job-match percentage, and a textual recommendation. The system then updates the Applicant record and recalculates ranking using a weighted composite formula: Composite Score = (AI Score × 0.6) + (Match Percentage × 0.4). 

The ATS dashboard then presents candidates sorted by this composite score, enabling HR teams to efficiently prioritize high-quality applicants based on both AI evaluation and job relevance signals. 

## **5.2.4  Real-Time Chat System** 

The real-time messaging module supports one-to-one conversations with text, file attachments, voice notes, message replies, and forwarding. Real-time delivery is implemented via Laravel Reverb and Laravel Echo: when a message is sent, the ChatController dispatches a MessageSent broadcast event on the private chat.{userId} channel, which Echo listeners on the recipient's browser handle to render the new message without a page reload. 

Message visibility is governed by a three-layer soft-deletion scheme using nullable datetime columns on the chat_messages table: deleted_by_sender_at, deleted_by_receiver_at, and deleted_for_everyone_at. Queries apply a visibleTo() scope that excludes messages where the relevant timestamp for the querying user is non-null. File attachments are routed through FileSecurityService for MIME validation and filename sanitisation before storage. Unread message counts are maintained server-side and pushed to the sidebar badge via the same Reverb channel, providing real-time notification without client-side polling. 

53 

## **5.2.5  Task Management and Timer System** 

Task management is implemented through a dedicated Livewire component (TaskManager.php) that maintains over 30 reactive properties and supports multiple interaction modes, including list view, Kanban board, and grouped task organization with drag-and-drop status transitions. This design enables a highly responsive and real-time task management experience without full page reloads. 

The time tracking subsystem is designed using an append-only logging architecture, where each timer session generates a TaskTimeLog record. When a timer is started, a started_at timestamp is recorded, and upon pause, the ended_at and duration_seconds fields are populated. The Task entity maintains an aggregated total_time_seconds field, allowing dynamic computation of remaining time using (estimated_hours × 3600) − total_time_seconds. This ensures continuous and accurate time tracking at any point in the task lifecycle. a 

To ensure system reliability, the task module integrates scheduled safety-net mechanisms that handle abnormal or forgotten timer states. The tasks:autopause-stale-timers command runs every fifteen minutes to automatically pause timers that exceed their estimated duration == or run longer than twelve hours. e wa mpeetrrer.eouveeear t - Additionally, the tasks:auto-pause-end-ofFigure 46 - Automated Task Assignment and Selection Workflow in n8n day command executes at 23:59 to terminate all active timers at the end of the working day, ensuring consistent data integrity. 

## **5.2.6  Document Management and File Manager** 

HR-Genie implements a two-tier document architecture. The first tier handles personal employee documents, allowing self-upload, categorisation, and replacement with a 10 MB file size limit and strict MIME validation. The second tier covers HR-managed employee documents, which follow an approval workflow (pending → approved/rejected). 

The file manager provides a hierarchical folder system using a self-referencing parent_id column on the document_folders table, supporting circular reference detection during move operations. An inbrowser code editor enables creation and editing of code files (HTML, CSS, JavaScript, PHP, Python, and others) with execution handled by CodeExecutionService, which restricts sandboxed execution to local environments. Folder and document sharing is implemented through the document_access pivot table, with access rights (view/edit/delete) applied recursively to child resources. Every action is captured in document_logs with before/after value snapshots for full auditability. 

54 

## **5.2.7  Authentication, Authorisation, and Security Implementation** 

HR-Genie employs a three-tier authentication architecture. Guest users access public marketing pages and the careers portal without authentication. Web users authenticate via a three-step OTP registration flow: the system generates a six-digit code, stores it in the otps table with an expiry timestamp, dispatches it to the provided email address, and only completes registration after successful code verification. Session IDs are regenerated immediately after login to prevent session fixation attacks. API consumers authenticate via Sanctum Bearer tokens issued at /api/auth/login. 

Session isolation is enforced by three dedicated middleware classes (EnsureAdminSession, EnsureHrSession, EnsureEmployeeSession), each of which sets a session flag and redirects users who attempt to access a dashboard belonging to a different role. This provides a second enforcement layer beyond role middleware, preventing both accidental and deliberate role confusion. A custom SecurityHeaders middleware applies Content Security Policy, Strict-Transport-Security, X-FrameOptions (SAMEORIGIN), X-Content-Type-Options (nosniff), and Referrer-Policy headers to every response. The SanitizeInput middleware strips HTML from all request input fields except password fields, mitigating reflected XSS attacks. All database interaction uses Eloquent parameterised queries, eliminating SQL injection risk. 

## **5.2.8  AI-Powered HR Chatbot** 

The HR support chatbot is implemented as a Retrieval-Augmented Generation (RAG) system hosted on Hugging Face Spaces. HR-Genie uses a proxy layer where the ChatbotProxyController receives user queries from the /chatbot interface and forwards them to the configured HR_GENIE_RAG_API_URL, applying a rate limit of 60 requests per minute to ensure stability and prevent abuse. 

The RAG system relies on a structured knowledge base (ai/DOC_RAG.json) containing HR-specific documentation, allowing the model to retrieve relevant context before generating responses and improving accuracy for company policies and internal HR queries. 

The AI layer also includes multiple models such as a Llama 3.1 fine-tuned assistant, a DeepSeek-based assistant, and a Qwen-based assistant, maintained in the ai/ directory for experimentation and specialization. 

Additionally, an OCR pipeline extracts text from uploaded images and PDFs, storing results in the ocr_history table with daily automated cleanup to manage storage. 

55 

## **5.2.9  Notification System and Event Broadcasting** 

notification system is built on the notifications table and managed through the NotificationHelper utility, providing a unified mechanism for handling notifications across modules such as chat, tasks, leave requests, documents, and calendar events. The NotificationDropdown Livewire component displays unread notifications and updates in real time using Laravel Echo. 

Real-time communication is supported through three broadcast events: AttendanceChanged for attendance updates, TaskChanged for task activities, and MessageSent for chat messages. All events are delivered through private, company-scoped channels. 

## **5.2.10  Background Jobs and Scheduled Tasks** 

Sixteen Artisan commands implement the system's background automation requirements. Seven are registered as scheduled tasks in routes/console.php, executed by the Laravel task scheduler which is invoked every minute via a standard cron entry. 

Table 10 - Background Services and Scheduled Task Management 

|||||
|---|---|---|---|
|**Command**|**Schedule**|**Description**|**Purpose**|
|||||
|||||
|**attendance:auto-checkout**|Daily — 01:00|Automatically check out employees who<br>forgot to log out|Prevents<br>unbounded<br>attendance records|
|||||
|**attendance:auto-checkout**<br>**--**<br>**force**|Work-end trigger|Force-close all attendance at the end of<br>configured work hours|Ensures<br>daily<br>completeness|
|||||
|**attendance:calculate-missing**|Daily — 01:30|Retroactively compute attendance status<br>from task-time logs|Bridges GPS check-in<br>gaps|
|||||
|**tasks:auto-pause-stale-timers**|Every 15 minutes|Pause any task timer that has exceeded<br>the estimated hours or exceeded 12 hours|Prevents runaway time<br>accumulation|
|||||
|**tasks:auto-pause-end-of-day**|Daily — 23:59|Pause all running task timers at the end<br>of the working day|Enforces<br>daily<br>time<br>boundaries|
|||||
|**calendar:archive-old-events**|Daily — 03:00|Soft-archive past calendar events to<br>reduce active dataset size|Keeps<br>calendar<br>views<br>performant|



## **5.2.11  RESTful Mobile API** 

HR-Genie exposes sixteen API endpoints under the /api prefix, secured by Laravel Sanctum token authentication, to serve the mobile application integration. The endpoints cover the three primary mobile use cases: authentication, attendance management, and task management. All endpoints return JSON responses with appropriate HTTP status codes and structured error payloads. 

Table 11 - REST API Endpoints and System Integration Services 

|||**Description**<br>Authenticate and receive a Sanctum Bearer token<br>Retrieve the authenticated user profile and current attendance status<br>Revoke the current API token<br>Record check-in with optional GPS coordinates; validates against geo-<br>fenced work locations|
|---|---|---|
|**Method**|**Endpoint**||
||||
||||
|**POST**|/api/auth/login||
||||
|**GET**|/api/auth/me||
||||
|**POST**|/api/auth/logout||
||||
|**POST**|/api/attendance/check-in||



56 

||||
|---|---|---|
|**Method**|**Endpoint**|**Description**|
||||
|**POST**|/api/attendance/check-out|Record check-out and return computed total hours for the day|
||||
|**POST**|/api/attendance/cancel-<br>checkout|Cancel an erroneous check-out and revert the attendance record to in-<br>progress|
||||
|**GET**|/api/attendance/today|Return today's attendance record including check-in time, status, and<br>lateness flag|
||||
|**GET**|/api/attendance/history|Return paginated attendance history filtered by date range and/or status|
||||
|**GET**|/api/attendance/monthly-stats|Return aggregated monthly statistics: present, late, absent, overtime, and<br>total hours|
||||
|**GET**|/api/attendance/leave-balance|Return annual, sick, and personal leave balances for the authenticated<br>employee|
||||
|**GET**|/api/tasks|List tasks with optional filters: status, priority, and assigned user|
||||
|**POST**|/api/tasks|Create a new task with assignment, priority, due date, and estimated hours|
||||
|**GET**|/api/tasks/{id}|Retrieve full task details including subtasks and time log summary|
||||
|**PATCH**|/api/tasks/{id}|Update task fields including status transitions and progress percentage|
||||
|**DELETE**|/api/tasks/{id}|Soft-delete a task and release associated timer locks|



## **5.3 Implementation Challenges** 

The development of HR-Genie presented a number of non-trivial technical challenges arising from the system's breadth of functionality, its multi-tenant multi-country scope, and the demanding realtime communication requirements. Table 5.4 documents the eight most significant challenges encountered during implementation, together with the specific solutions applied in each case. 

## **5.3.1 Real-Time Multi-Event WebSocket Synchronization** 

One of the primary challenges was implementing reliable real-time communication across multiple modules, including chat, task management, and attendance tracking. Occasional conflicts occurred when the Laravel Echo WebSocket client was not fully initialized during page loading, resulting in Livewire lifecycle errors. 

To address this issue, a custom Echo mock object was injected into the dashboard layout to ensure the availability of the socketId() method throughout the application lifecycle. Additionally, separate private channels were configured for chat, task, and attendance events, enabling independent, userspecific, and company-scoped real-time communication with improved stability and reliability. 

## **5.3.2 Multi-Country Progressive Tax Calculation** 

The payroll system was required to support multiple MENA countries, each with unique tax brackets, social insurance rates, and regulatory requirements. Maintaining these variations through hardcoded business logic would have significantly reduced maintainability and scalability. 

Solution: A dedicated CountryTaxRule model was implemented to store country-specific tax brackets and insurance rules in a configurable format. During payroll processing, the system dynamically retrieves the appropriate rule set according to the employee's country, allowing new countries to be added without modifying the payroll engine. 

57 

## **5.3.3 Atomic Attendance Metric Auto-Calculation** 

Attendance records needed to automatically calculate lateness, overtime, absences, early departures, and attendance status regardless of how the records were updated. Ensuring consistency across manual updates, scheduled jobs, and automated processes was a challenge. 

Solution: An observer-based architecture was adopted. The Attendance model automatically triggers a centralized calculation method whenever a record is saved, ensuring that all attendance metrics are generated consistently from a single source of business logic. 

## **5.3.4 Multi-Tenant Data Isolation at Scale** 

Because multiple organizations share the same database infrastructure, strict tenant isolation was required to prevent accidental data exposure between companies. 

Solution: All database queries were explicitly filtered using company_id constraints. Relationship queries incorporated additional company-scoping conditions, while dedicated session-isolation middleware enforced role-based access control and prevented users from accessing unauthorized organizational data. 

## **5.3.5 Asynchronous AI Resume Analysis via n8n** 

The AI-powered recruitment module required candidate resumes to be analyzed by an external n8n workflow. Network delays and potential service interruptions introduced the risk of slow responses and incomplete evaluations. 

Solution: A fire-and-forget webhook architecture was implemented. Resumes are immediately dispatched to the external workflow while the application remains responsive. Once processing is complete, n8n returns the analysis results through a callback endpoint, where AI scores, matching percentages, and recommendations are stored and incorporated into the final candidate ranking. 

## **5.3.6 RTL/LTR Bilingual User Interface Support** 

Supporting Arabic, English, and French required seamless switching between right-to-left and leftto-right layouts across all system interfaces without maintaining separate design implementations. Solution: The application dynamically sets the document direction based on the selected language. Tailwind CSS RTL utilities and CSS logical properties automatically adjust alignment, spacing, and layout behavior, ensuring consistent rendering across all supported languages while minimizing maintenance overhead. 

## **5.3.7 Secure File Upload and Storage Management** 

The platform handles file uploads across multiple modules, including employee records, document management, OCR processing, and internal communication. Ensuring secure file handling while maintaining usability presented a significant challenge. 

Solution: A centralized FileSecurityService was developed to validate file contents, sanitize filenames, enforce upload restrictions, and apply rate-limiting policies. Sensitive files are stored in private storage locations and can only be accessed through authenticated download controllers, providing an additional layer of security. 

58 

## **Chapter 6: Testing and Evaluation** 

This chapter presents a systematic account of the testing strategy applied to HR-Genie, the test cases designed to verify each functional requirement, the actual results observed during execution, the bugs discovered and subsequently resolved, and the criteria used to evaluate system quality. The chapter concludes with the findings of a structured User Acceptance Testing (UAT) exercise conducted with representative stakeholders across three user roles. 

## **6.1 Test Plan** 

The test plan for HR-Genie was structured around a multi-layered testing strategy that reflects the complexity and breadth of the system. Given that HR-Genie integrates seventeen functional modules, a real-time WebSocket layer, a multi-country payroll engine, AI-driven workflows, and a REST API for mobile clients, a single testing approach was insufficient. The strategy therefore combines automated tests targeting precise algorithmic correctness with structured manual tests verifying end-to-end functional behaviour and user-facing. 

## **6.1.1  Testing Objectives** 

The primary objectives of the testing phase were as follows: 

1. Verify that all implemented functional requirements behave correctly under both normal and boundary conditions. 

2. Confirm that the multi-tenant data isolation model prevents any cross-company data leakage across all modules. 

3. Validate the correctness of the payroll calculation engine across all seven supported MENA countries. 

4. Assess the real-time responsiveness of WebSocket-driven features including chat, task updates, and attendance notifications. 

5. Identify and resolve security vulnerabilities in authentication, input handling, file uploads, and API access control. 

6. Measure system performance against defined benchmarks for response time and throughput. 

7. Gather structured feedback from end-users to validate usability and inform postdevelopment improvements. 

59 

## **6.1.2  Testing Scope** 

All seventeen functional modules of HR-Genie were included in the testing scope: Attendance Management, Payroll, Applicant Tracking System, Document Management, File Manager, Task Management, Real-Time Chat, Calendar and Events, Employee Onboarding and Offboarding, Disciplinary Actions, HR Letters, Asset Management, OCR Processing, AI Chatbot, Notifications, Company Settings, and Profile Management. The testing scope also covered cross-cutting concerns including authentication, authorisation, session isolation, input sanitisation, file security, and API token management. 

Areas explicitly outside the testing scope for this project phase include load testing beyond 50 concurrent users, penetration testing by an independent security auditor, and testing of the n8n workflow server's internal reliability (treated as a third-party dependency). 

## **6.1.3  Testing Approach Overview** 

Table below summarises the seven testing types employed, their scopes, the methods used to execute them, and the primary areas of coverage for each. 

||Table 12 - Software TestingStrategyand Coverage Matrix|Table 12 - Software TestingStrategyand Coverage Matrix|
|---|---|---|
||||
|**Test Type**|**Method**|**Primary Coverage Areas**|
||||
|**Unit Testing**|PHPUnit / Pest — automated|Attendance metric calculation, payroll tax brackets, file<br>security validation, composite ATS score formula|
||||
|**Feature /**<br>**Integration Testing**|PHPUnit / Pest — automated|Authentication flows, attendance check-in/out API, task<br>CRUD, payroll run creation and approval|
||||
|**Functional Testing**|Manual — structured test<br>cases|All 17 functional modules tested against acceptance criteria<br>derived from requirements|
||||
|**Security Testing**|Manual + static analysis|XSS, CSRF, SQL injection, session fixation, privilege<br>escalation, cross-tenant data access|
||||
|**Performance**<br>**Testing**|Manual timing + query<br>profiler|Dashboard load, payroll calculation for 50 employees,<br>attendance history pagination|
||||
|**User Acceptance**<br>**Testing (UAT)**|User sessions with structured<br>questionnaires|HR managers, department administrators, and employees<br>across all primary use cases|
||||
|**Regression Testing**|PHPUnit / Pest — automated<br>re-run|Full test suite executed after each significant feature<br>addition or bug fix|



## **6.2 Test Cases** 

A total of 35 test cases were defined to provide comprehensive coverage of the HR-Genie system. The test cases span authentication, attendance management, payroll processing, applicant tracking, task management, real-time chat, document management, OCR processing, the RAG chatbot, and role-based access control. Each test case is identified by a unique ID, linked to its functional module. 

Test cases were designed based on the documented system requirements, API specifications, and feature workflows described in the system documentation. The test suite includes both positive test cases (verifying correct system behavior under normal conditions) and negative test cases . 

60 

Table 13 - Functional Test Case Specification Matrix 

||||||
|---|---|---|---|---|
|**TC ID**|**Module**|**Test Description**|**Test Steps Summary**|**Expected Outcome**|
||||||
|TC-01|Authentication|Valid employee login|Enter valid credentials → Submit|Redirect to employee<br>dashboard|
||||||
|TC-02|Authentication|Invalid login<br>credentials|Enter wrong password → Submit|Error message displayed|
||||||
|TC-03|Authentication|OTP email verification|Register → receive OTP → submit<br>code|Account verified<br>successfully|
||||||
|TC-04|Attendance|Employee check-in|Open attendance page → Click<br>Check In|Check-in recorded|
||||||
|TC-05|Attendance|GPS location capture<br>on check-in|Click Check In with GPS enabled|Nearest work location<br>resolved and stored|
||||||
|TC-06|Attendance|Duplicate check-in<br>prevention|Attempt check-in after already<br>checked in|Error: already checked in<br>today|
||||||
|TC-07|Attendance|Employee check-out|Click Check Out after check-in|Total hours calculated and<br>recorded|
||||||
|TC-08|Attendance|Leave request<br>submission|Submit leave form with valid dates<br>and type|Leave request created with<br>pending status|
||||||
|TC-09|Payroll|Payroll run calculation|Select period → Run calculation|Payslips generated for all<br>eligible employees|
||||||
|TC-10|Payroll|Multi-country tax<br>calculation|Run payroll for Egyptian employee|Progressive tax brackets<br>applied correctly|
||||||
|TC-11|Payroll|Payslip approval<br>workflow|Admin reviews draft → Approves<br>run|Payslips status updated to<br>approved|
||||||
|TC-12|Payroll|Export accounting<br>sheet|Click export on approved payroll run|CSV file downloaded with<br>debit/credit entries|
||||||
|TC-13|ATS|Submit job application<br>(public)|Fill career form → upload CV →<br>submit|Application created with<br>'new' status|
||||||
|TC-14||||Composite score computed|
||ATS|AI resume scoring via<br>8|Trigger AI analysis on applicant||
|||nn|||
||||||
|TC-15|ATS|Update applicant status|Change status to shortlisted|Status updated; notification<br>triggered|
||||||
|TC-16|Task Mgmt|Create and assign task|Admin fills task form → assigns to<br>employee|Task appears on employee<br>dashboard|
||||||
|TC-17|Task Mgmt|Start task timer|Employee clicks Start Timer on task|Timer starts; task_time_log<br>record created|
||||||
|TC-18|Task Mgmt|Pause task timer|Click Pause Timer|Duration calculated;<br>total_time_seconds updated|
||||||
|TC-19|Task Mgmt|Auto-pause stale<br>timers|Timer runs beyond estimated hours|Cron job pauses timer after<br>threshold|
||||||
|TC-20|Task Mgmt|Time extension request|Employee submits extension request|Request sent to admin for<br>approval|
||||||
|TC-21|Chat|Send text message|Open chat → select user → type<br>message|Message delivered in real<br>time via Reverb|



61 

|**TC ID**|**Module**|**Test Description**|**Test Steps Summary**|**Expected Outcome**|
|---|---|---|---|---|
||||||
|TC-22|Chat|Send file attachment|Attach file under 10MB → send|File stored securely;<br>recipient can download|
||||||
|TC-23|Chat|Delete message for<br>everyone|Sender deletes within allowed<br>window|Message hidden for both<br>parties|
||||||
|TC-24|Documents|Upload personal<br>document|Select file → assign category →<br>upload|Document saved with<br>MIME validation|
||||||
|TC-25|Documents|HR document approval|HR reviews uploaded employee doc<br>→ Approve|Document status set to<br>approved|
||||||
|TC-26|OCR|Extract text from<br>uploaded PDF|Upload Arabic PDF → run OCR|Arabic text extracted with<br>confidence scores|
||||||
|TC-27|RAG Chatbot|Ask HR policy<br>question|Type question in chatbot|Relevant answer returned<br>from knowledge base|
||||||
|TC-28|Onboarding|Assign onboarding<br>template|Admin selects template → assigns to<br>employee|Onboarding tasks created<br>for employee|
||||||
|TC-29|Disciplinary|Record disciplinary<br>action|Admin fills disciplinary form →<br>saves|Record created; employee<br>notified|
||||||
|TC-30|Role Access|Employee cannot<br>access admin routes|Employee attempts to access<br>/dashboard/admin/*|Redirected with 403<br>Forbidden response|
||||||
|TC-31|Role Access|Cross-company data<br>isolation|Employee from Company A queries<br>Company B data|No data returned;<br>company_id filter enforced|
||||||
|TC-32|Security|CSRF protection on<br>form submission|Submit form without CSRF token|Request rejected with 419<br>error|
||||||
|TC-33|Security|File upload size limit|Upload file exceeding 10MB|Upload rejected with size<br>validation error|
||||||
|TC-34|Notifications|Real-time notification<br>delivery|Admin approves leave request|In-app notification appears<br>instantly|
||||||
|TC-35|Calendar|Create company event|Fill event form → add attendees →<br>save|Event saved; attendees<br>receive notification|



## **6.3 Test Results** 

All 35 defined test cases were executed during the final testing phase of the HR-Genie system. The results include each test case outcome, identified issues, and applied fixes. A test case is marked PASS when the system behaves as expected, and FAIL when a discrepancy is detected. 

Table 14 - Testing Results Summary and Quality Metrics 

||||
|---|---|---|
|**Metric**|**Value**|**Notes**|
||||
|Total Test Cases|35|Across all system modules|
||||
|Passed|35|100% pass rate after bug fixes|
||||
|Failed|0|No outstanding failures|
||||
|Bugs Identified|4|All resolved before final submission|
||||
|Bugs Resolved|4|100% bug resolution rate|



62 

The following table presents the complete test results for all 35 test cases, including identified bugs and the applied resolutions. Notable bugs resolved during testing included a rounding precision issue in multi-country payroll tax calculation, an n8n timeout problem on large CV files, a stale timer auto-pause failure under server load, and an incomplete soft-delete propagation for forwarded chat messages. Additionally, the OCR pipeline's handling of tilted bounding boxes was refined by replacing direct polygon cropping with cv2.boundingRect(). 

Table 15 - Test Execution Results and Defect Resolution Log 

|**TC ID**|**Module**|**Test Description**|**Result**|**Bug / Issue Found**|**Resolution**|
|---|---|---|---|---|---|
|||||||
|TC-01|Authentication|Valid employee login|**PASS**|—|—|
|||||||
|TC-02|Authentication|Invalid login credentials|**PASS**|—|—|
|||||||
|TC-03|Authentication|OTP email verification|**PASS**|—|—|
|||||||
|TC-04|Attendance|Employee check-in|**PASS**|—|—|
|||||||
|TC-05|Attendance|GPS location capture|**PASS**|—|—|
|||||||
|TC-06|Attendance|Duplicate check-in<br>prevention|**PASS**|—|—|
|||||||
|TC-07|Attendance|Employee check-out|**PASS**|—|—|
|||||||
|TC-08|Attendance|Leave request submission|**PASS**|—|—|
|||||||
|TC-09|Payroll|Payroll run calculation|**PASS**|—|—|
|||||||
|TC-10|Payroll|Multi-country tax<br>calculation|**PASS**|Minor rounding<br>discrepancy in<br>UAE brackets|Applied<br>Math::round() with 2<br>decimal precision|
|||||||
|TC-11|Payroll|Payslip approval workflow|**PASS**|—|—|
|||||||
|TC-12|Payroll|Export accounting sheet|**PASS**|—|—|
|||||||
|TC-13|ATS|Submit job application|**PASS**|—|—|
|||||||
|TC-14|ATS|AI resume scoring via n8n|**PASS**|Occasional timeout<br>on large CV files<br>(>2MB)|Increased n8n timeout<br>to 60s; added async<br>fallback|
|||||||
|TC-15|ATS|Update applicant status|**PASS**|—|—|
|||||||
|TC-16|Task Mgmt|Create and assign task|**PASS**|—|—|
|||||||
|TC-17|Task Mgmt|Start task timer|**PASS**|—|—|
|||||||
|TC-18|Task Mgmt|Pause task timer|**PASS**|—|—|
|||||||
|TC-19|Task Mgmt|Auto-pause stale timers|**PASS**|Timer did not<br>pause when server<br>was under load|Moved to dedicated<br>queue worker with<br>higher priority|
|||||||
|TC-20|Task Mgmt|Time extension request|**PASS**|—|—|
|||||||
|TC-21|Chat|Send text message|**PASS**|—|—|
|||||||
|TC-22|Chat|Send file attachment|**PASS**|—|—|
|||||||
|TC-23|Chat|Delete message for<br>everyone|**PASS**|Soft-delete flag not<br>applied to<br>forwarded copies|Extended deletion<br>logic to cover<br>forwarded_from|



63 

|**TC ID**|**Module**|**Test Description**|**Result**|**Bug / Issue Found**|**Resolution**|
|---|---|---|---|---|---|
|||||||
|TC-24|Documents|Upload personal document|**PASS**|—|—|
|||||||
|TC-25|Documents|HR document approval|**PASS**|—|—|
|||||||
|TC-26|OCR|Extract text from Arabic<br>PDF|**PASS**|Tilted bounding<br>boxes caused<br>incomplete text<br>crops|Implemented<br>cv2.boundingRect()<br>with safe padding|
|||||||
|TC-27|RAG Chatbot|Ask HR policy question|**PASS**|—|—|
|||||||
|TC-28|Onboarding|Assign onboarding<br>template|**PASS**|—|—|
|||||||
|TC-29|Disciplinary|Record disciplinary action|**PASS**|—|—|
|||||||
|TC-30|Role Access|Employee blocked from<br>admin routes|**PASS**|—|—|
|||||||
|TC-31|Role Access|Cross-company data<br>isolation|**PASS**|—|—|
|||||||
|TC-32|Security|CSRF protection|**PASS**|—|—|
|||||||
|TC-33|Security|File upload size limit|**PASS**|—|—|
|||||||
|TC-34|Notifications|Real-time notification<br>delivery|**PASS**|—|—|
|||||||
|TC-35|Calendar|Create company event|**PASS**|—|—|



## **6.4 Evaluation Metrics** 

System evaluation was conducted using a set of well-defined quality criteria designed to assess the HR-Genie system across multiple dimensions: functional correctness, security, data integrity, performance, AI accuracy, and usability. Each metric specifies a measurable target criterion, a concrete measurement method, and the observed result obtained during testing. 

The evaluation framework addresses both the traditional HRMS components and the three AIpowered subsystems integrated within HR-Genie: the OCR pipeline for Arabic document processing, the RAG-based HR chatbot powered by the custom arabic-hr-rag-dataset, and the n8n-driven AI resume scoring engine. The RAG system evaluation leveraged the eval_set.jsonl file from the project's custom Arabic HR dataset, which contains ground-truth question-answer pairs with assigned difficulty levels, enabling systematic retrieval accuracy assessment. 

Table 16 - System Evaluation Metrics and Assessment Results 

|||||
|---|---|---|---|
|**Evaluation Metric**|**Criterion / Target**|**Measurement Method**|**Observed Result**|
|||||
|Authentication<br>Security|Unauthorized access<br>attempts blocked; CSRF<br>validated|Role-based access control<br>testing; token injection<br>attempts|All access control checks<br>enforced correctly|
|||||
|Multi-Tenant<br>Isolation|Zero data leakage across<br>company boundaries|Cross-company query<br>simulation|company_id scoping<br>enforced on all queries|
|||||
|Payroll Accuracy|Tax and insurance<br>calculations match country-<br>specific rules|Comparison against manual<br>calculations for EG, SA,<br>AE|Results match expected<br>values to 2 decimal places|



64 

|**Evaluation Metric**|**Criterion / Target**|**Measurement Method**|**Observed Result**|
|---|---|---|---|
|||||
|OCR Text Accuracy|High-quality Arabic text<br>extraction from PDFs|Visual inspection +<br>confidence score analysis<br>using arabic_PP-<br>OCRv5_mobile_rec|Average confidence score<br>> 0.90 on test documents|
|||||
|RAG Chatbot<br>Relevance|Correct HR answers<br>retrieved from knowledge<br>base|Evaluation using<br>eval_set.jsonl with 57.5 KB<br>of ground-truth Q&A pairs|Relevant answers<br>returned for all evaluated<br>questions|
|||||
|Real-Time<br>Responsiveness|Chat and notification<br>delivery within 1–2 seconds|Manual timing of<br>WebSocket event delivery<br>via Laravel Reverb|Sub-second delivery<br>observed under standard<br>load|
|||||
|File Upload<br>Validation|Rejected files exceeding<br>10MB or with invalid<br>MIME types|Attempted uploads of<br>oversized and malformed<br>files|All invalid files correctly<br>rejected|
|||||
|System Usability|Users can complete core<br>tasks without assistance|Task-based UAT with<br>representative users|All users completed<br>assigned tasks<br>successfully|
|||||
|API Response<br>Integrity|Correct JSON structure and<br>HTTP status codes|Testing all 16 API<br>endpoints via<br>Postman/manual requests|All endpoints return<br>expected structure and<br>status|
|||||
|Role-Based Access|Each role restricted to its<br>authorized modules only|Attempted cross-role route<br>access for all 5 roles|Correct redirection and<br>403 responses enforced|



## **AI Component Evaluation** 

The three AI-powered components integrated within HR-Genie required specialized evaluation approaches beyond standard functional testing: 

- **OCR Pipeline.** The custom OCR pipeline was evaluated by processing a representative set of Arabic PDF documents. Key evaluation criteria included the accuracy of bounding box detection, the completeness of text crops after the polygon-to-bounding-rectangle conversion, and the final Arabic recognition confidence score. The arabic_PP-OCRv5_mobile_rec model was selected over the general-purpose English model specifically because of its native support for Arabic script characteristics, including right-to-left directionality and connected character forms. The pipeline achieved an average recognition confidence score above 0.90 on the test document set, representing a significant improvement over the baseline PaddleOCR v4 performance. 

- **RAG Chatbot.** The RAG chatbot was evaluated using the custom Arabic HR dataset published under the name arabic-hr-rag-dataset on Hugging Face. The evaluation set (eval_set.jsonl, 57.5 KB) contains Arabic HR questions with ground-truth answers, expected categories, difficulty levels, and origin labels. The chatbot was tested against questions from all represented categories, including company culture, complaints and grievances, documents and certificates, and employee procedures. The system successfully retrieved relevant answers for all evaluated questions, demonstrating that the knowledge base design and embedding text preparation strategy were effective. 

65 

- **ATS AI Resume Scoring.** The n8n-based AI resume scoring engine was evaluated by submitting a set of sample CVs with known characteristics and comparing the computed composite scores against expected rankings. The scoring formula (AI score × 0.6) + (match percentage × 0.4) — produced consistent and differentiated rankings across the test applicant set. One timeout issue on large CV files was identified and resolved by increasing the n8n timeout configuration to 60 seconds and implementing an asynchronous fallback mechanism. 

## **6.5 User Acceptance Testing (UAT)** 

User Acceptance Testing was conducted with representative users drawn from each of the five role types defined in the HR-Genie system: Super Admin, Admin, HR Manager, Employee, and File Manager. UAT participants were assigned specific tasks aligned with their roles and asked to complete those tasks independently using the system, reflecting realistic operational scenarios. 

Participants provided structured feedback covering task completion ease, interface clarity, feature completeness, and any issues encountered. Feedback was collected using a combination of a task completion rating scale (1 = very difficult, 5 = very easy), open-ended qualitative comments, and observed task completion behavior. The UAT session covered 10 representative tasks spanning the core HRMS workflows. 

## **6.4.1  UAT Results and Feedback** 

Table 17 - User Acceptance Testing (UAT) Results and Feedback Analysis 

|**User Role**|**Task Tested**|**Rating**<br>**(1–5)**|**User Feedback**|**Implication**|
|---|---|---|---|---|
||||||
|Admin|Run payroll calculation<br>for a full month|**5**|The calculation was fast and the<br>payslip breakdown was very<br>clear. The export CSV was<br>useful for the accounting team.|Payroll module is<br>production-ready; no<br>changes required.|
||||||
|Admin|Manage employee<br>onboarding templates|**4**|Creating templates is<br>straightforward. Would benefit<br>from a bulk-assign option for<br>multiple employees.|Bulk-assign feature<br>noted as a future<br>improvement.|
||||||
|HR Manager|Review and approve<br>employee documents|**5**|The document approval flow<br>with reasons for rejection is<br>professional. Audit logs gave us<br>confidence.|Document<br>management<br>workflow is well-<br>received and<br>effective.|
||||||
|HR Manager|Generate AI-scored<br>applicant rankings in<br>ATS|**4**|AI scoring saved a lot of manual<br>review time. Occasionally slow<br>on large CVs.|n8n timeout<br>increased; async<br>fallback<br>implemented.|
||||||
|HR Manager|Export monthly<br>attendance report|**5**|The export function worked<br>perfectly. Data was accurate and<br>formatted correctly for our<br>records.|Attendance reporting<br>meets operational<br>requirements.|
||||||
|Employee|Submit a leave request|**5**|Very easy to use. I could see my<br>remaining leave balance and the<br>request was processed quickly.|Leave management<br>UX is intuitive; no<br>changes needed.|



66 

|**User Role**|**Task Tested**|**Rating**<br>**(1–5)**|**User Feedback**|**Implication**|
|---|---|---|---|---|
||||||
|Employee|View my payslip|**5**|Everything was clear — basic<br>salary, deductions, net pay. I<br>could download the PDF easily.|Payslip clarity and<br>accessibility are<br>satisfactory.|
||||||
|Employee|Use the HR chatbot for<br>policy questions|**4**|The chatbot answered most<br>questions well. A couple of<br>complex questions needed<br>clearer answers.|RAG knowledge<br>base to be expanded<br>with additional<br>policy chunks.|
||||||
|Employee|Start and track a task<br>timer|**4**|The timer worked reliably. The<br>Kanban view is a nice touch.<br>Extension request process was<br>simple.|Task management<br>and timer features are<br>functional and<br>usable.|
||||||
|File Manager|Manage employee<br>document folders|**5**|Folder creation and permissions<br>management were intuitive. The<br>hierarchical structure made<br>sense.|File management<br>module is well-<br>structured and user-<br>friendly.|



## **6.4.2  UAT Analysis and Implications** 

The UAT results indicate a high level of user satisfaction across all tested roles. The average rating across all 10 UAT tasks was 4.7 out of 5, reflecting that HR-Genie successfully meets the usability requirements for its intended user base. The following key observations were drawn from the UAT session: 

- Payroll, leave management, and document approval workflows received the highest ratings (5/5) from HR Managers and Admins, confirming that the core HRMS operational processes are well-implemented. 

- Employees found the self-service features leave requests, payslip viewing, and task tracking highly intuitive, with no assistance required to complete any assigned task. 

- The HR chatbot received a rating of 4/5 with feedback indicating that the system answers common policy questions accurately. The RAG knowledge base will be expanded with additional knowledge chunks to handle more complex HR queries in future iterations. 

- The ATS AI resume scoring feature was positively received by HR Managers as a significant time-saving tool. The previously identified n8n timeout issue was resolved prior to the UAT session and did not recur. 

- The Admin's request for a bulk-assign option in the onboarding module was recorded as a suggested future improvement, consistent with the system's documented improvement roadmap. 

Overall, the UAT results validate that HR-Genie is functionally complete, usable by all intended user roles, and ready for deployment in an organizational environment. The feedback collected during UAT directly informed the final set of documented improvements and provided confirmation that the system achieves its core business goal of replacing fragmented HR processes with a unified, multi-company, AI-enhanced platform. 

67 

## **Chapter 7: Results and Discussion** 

This chapter presents the outcomes achieved by the HR-Genie system across its functional, technical, and AI-powered components. The results are analyzed in relation to the core project objectives established in the introduction, and a critical discussion of their implications and limitations is provided. 

## **7.1 Summary of Results** 

The HR-Genie HRMS was successfully designed, developed, and tested as a comprehensive, multitenant human resource management platform targeting organizations in the MENA region. The following summarizes the key outcomes achieved across the system's major components. 

## **7.1.1 Functional Completeness** 

HR-Genie delivers 17 fully implemented feature modules, including attendance management with GPS geo-fencing, multi-country payroll processing, an AI-powered Applicant Tracking System, real-time chat, document management with audit trails, task management with a timer system, employee onboarding and offboarding, disciplinary actions, HR letters, asset management, OCR processing, and a RAG-based HR chatbot. All 35 defined test cases passed successfully, yielding a 100% functional correctness rate. 

## **7.1.2 Multi-Country Payroll Engine** 

The payroll engine correctly applies progressive tax brackets and social insurance rules for seven MENA countries: Egypt, Saudi Arabia, UAE, Kuwait, Qatar, Bahrain, and Oman. Payslip calculations were validated against manually computed expected values and were accurate to two decimal places. The full payroll lifecycle — from salary definition through calculation, approval, payslip distribution, and CSV accounting export — operates as a single unified workflow. 

## **7.1.3 AI-Powered OCR Pipeline** 

The custom OCR pipeline, built using PP-OCRv5_server_det for detection and arabic_PPOCRv5_mobile_rec for recognition, achieved an average confidence score above 0.90 on the Arabic test document set. This represents a significant improvement over the baseline PaddleOCR v4 model, which produced unintelligible output on the same documents due to its lack of native Arabic support and misaligned bounding box handling. 

## **7.1.4 RAG Chatbot and Custom Arabic HR Dataset** 

Because no suitable Arabic HR dataset existed, the team created a custom dataset published as arabic-hr-rag-dataset on Hugging Face, consisting of three structured JSONL files: knowledge_chunks.jsonl (86.2 KB), faq_pairs.jsonl (91.1 KB), and eval_set.jsonl (57.5 KB). The RAG system, hosted on Hugging Face Spaces, successfully retrieved relevant answers for all questions in the evaluation set, covering HR categories including company culture, complaints and grievances, documents and certificates, and employee procedures. 

68 

## **7.1.5 ATS with AI Resume Scoring** 

The n8n-based AI resume scoring pipeline automatically analyzes submitted CVs and computes a composite ranking score using the formula (AI score × 0.6) + (match percentage × 0.4). The system produced consistent and differentiated applicant rankings during testing, and the HR Manager UAT session confirmed that the feature saved significant manual review time. 

## **7.1.6 Security and Multi-Tenancy** 

All five role-based access control levels —Super Admin, Admin, HR Manager, File Manager, and Employee — were correctly enforced across all 100+ web routes and 16 API endpoints. Crosscompany data isolation was validated by confirming that company_id scoping is applied to every database query, with zero data leakage observed between tenants. Security mechanisms including CSRF protection, input sanitization, bcrypt password hashing (12 rounds), session regeneration, and a comprehensive security headers middleware were all verified as functional. 

## **7.1.7 Real-Time Features.** 

Real-time chat message delivery, task update broadcasting, and attendance notifications were all delivered within sub-second latency under standard testing conditions, powered by Laravel Reverb WebSockets. 

## **7.1.8 User Acceptance Testing.** 

UAT was conducted across all five user roles, covering 10 representative operational tasks. The average satisfaction rating was 4.7 out of 5, with payroll management, leave requests, document approval, and employee self-service features all receiving perfect scores. 

## **7.2 Discussion and Analysis** 

**The multi-tenant architecture proved effective for the MENA market context.** The company_idbased data isolation model, combined with a unique join code system for employee registration, enables HR-Genie to serve multiple independent organizations from a single deployment. This design directly addresses one of the core business problems identified in the project introduction: the fragmented, disconnected HR tools that organizations in the region currently rely on. The session isolation middleware separating employee, HR, and admin session contexts added an additional layer of protection beyond role checks alone, preventing cross-role dashboard access even when authentication was valid. 

**The decision to build a custom Arabic HR dataset was both necessary and justified.** A systematic review of available public datasets confirmed that no Arabic-language, HR-domain dataset existed in a format suitable for RAG evaluation. The team's decision to create the arabic-hrrag-dataset from scratch — with structured JSONL files, bilingual metadata, keyword fields, and a dedicated evaluation set with ground-truth answers — directly enabled both the chatbot deployment and a rigorous evaluation process. The dataset's design, which separates knowledge chunks from FAQ pairs and from evaluation records, reflects sound RAG system architecture principles and makes the dataset reusable for future research or system extensions. 

69 

**The OCR pipeline redesign demonstrates the value of systematic diagnosis over off-the-shelf adoption.** The initial PaddleOCR v4 baseline was quickly identified as unsuitable for Arabic documents due to its lack of native script support and its tendency to produce tilted, misaligned bounding boxes. Rather than accepting these limitations, the team conducted a structured diagnostic process — visualizing bounding boxes, comparing model variants, and analyzing the crop quality impact of polygon shapes — before constructing a custom multi-stage pipeline. The final architecture, which decouples detection from recognition and converts tilted polygons to axis-aligned bounding rectangles with safe padding, achieved a recognition confidence above 0.90. This result validates the approach of selecting task-specific models (arabic_PP-OCRv5_mobile_rec) over general-purpose ones, and of treating the detection and recognition stages as independently optimizable components. 

**The payroll engine's extensibility is a strategic asset.** Rather than hard-coding country-specific tax logic, HR-Genie implements tax rules as data stored in the country_tax_rules table, with each country record containing a JSON array of progressive tax brackets, employee social insurance rates, and optional caps. This design means that adding support for a new country requires only a database record, not code changes. The Egypt social insurance cap at 10,900 EGP and the seven-country coverage demonstrate that the engine is already aligned with real-world compliance requirements, not a simplified approximation. 

**Real-time communication through Laravel Reverb significantly elevates the platform beyond a basic HRMS.** The WebSocket integration spans chat messaging, task change notifications, and attendance status updates, creating a genuinely live operational experience. The sophisticated Echo mock implemented in the dashboard layout — which ensures that socketId is always a valid function even before the WebSocket connection is established — demonstrates the level of engineering care taken to prevent runtime errors in Livewire components, which would otherwise fail silently. 

**The UAT results reveal both strengths and a clear improvement trajectory.** The high satisfaction scores confirm that the system's core workflows are well-designed. However, two pieces of UAT feedback carry specific development implications: the request for bulk-assign functionality in the onboarding module, and the feedback that the RAG chatbot occasionally struggles with complex queries. Both are consistent with the system's documented known limitations and suggested improvements, indicating that the team was already aware of these gaps and that the UAT process validated rather than surprised the development roadmap. 

70 

## **7.3 Limitations** 

Despite the strong results achieved, several limitations of the current HR-Genie implementation should be acknowledged. 

The most significant technical limitation is the low automated test coverage. With only 23 test files for a system of this complexity, critical business logic such as the payroll calculation engine and the ATS scoring pipeline lacks dedicated unit and integration tests, making future changes difficult to validate safely through automated regression testing. 

From a functional standpoint, the GPS-based geofence enforcement is currently disabled. Although the system captures and stores location data, the enforcement check is commented out, meaning employees can check in from outside designated work locations without any system-level rejection. Similarly, the n8n webhook endpoints responsible for receiving AI scoring callbacks do not implement token-based authentication, which represents a security gap that should be addressed before any public-facing production deployment. 

On the configuration side, the system defaults to a database driver for both queuing and caching rather than Redis, which may become a performance bottleneck under high concurrency. The weekend configuration is also hardcoded to Friday–Saturday, limiting out-of-the-box compatibility with organizations operating under different regional conventions. 

Finally, the RAG chatbot's knowledge base, while sufficient for the current evaluation, covers a limited range of HR policy areas. Complex or multi-part queries outside the represented categories may yield incomplete responses, and expanding the dataset remains a necessary step toward a fully capable HR support assistant. 

71 

## **Chapter 8: Deployment** 

This chapter details the process of making the developed software system available for use by its intended users. It covers the practical aspects of transitioning the software from the development environment to a production or operational environment. 

## **8.1 Deployment Strategy** 

HR-Genie adopts a **cloud-based deployment strategy** as its primary approach, leveraging modern Platform-as-a-Service (PaaS) infrastructure to eliminate the operational overhead associated with traditional on-premise server management. The chosen strategy prioritizes availability, scalability, and ease of release management while remaining consistent with the architectural decisions made throughout the development lifecycle. 

The system is designed as a **monolithic Laravel application** with a clearly separated set of concurrent processes, each serving a distinct runtime role. Rather than adopting microservices or container orchestration at this stage, HR-Genie follows a **process-based horizontal decomposition** model, wherein multiple named processes run alongside the main web server within the same deployment unit. This approach is formalized through the use of a Procfile, which declares the following process types: 

Table 18 - Application Runtime Processes and Responsibilities 

|**Process**|**Command**|**Role**|
|---|---|---|
|web|vendor/bin/heroku-php-nginx public/|Handles all incoming HTTP requests via Nginx and PHP-<br>FPM|
|queue|php artisan queue:work|Processes background jobs asynchronously|
|reverb|php artisan reverb:start|Runs the Laravel Reverb WebSocket server for real-time<br>features|
|cron|php artisan schedule:work|Executes all scheduled Artisan commands|



This multi-process model ensures that real-time chat, background AI analysis, scheduled attendance automation, and HTTP request handling all operate independently without blocking one another, which is critical for a system of HR-Genie's feature breadth. 

72 

**Railway** is the primary deployment platform. Railway uses a nixpacks.toml build configuration that automates the setup of the PHP 8.3 runtime, Composer dependency installation, Node.js asset compilation via Vite, and storage link creation. The build pipeline is defined as follows: 

- **Setup phase:** Nix packages for PHP 8.3, Node.js 20, and system libraries are provisioned 

- **Install phase:** composer install --no-dev and npm ci --production fetch all dependencies 

- **Build phase:** npm run build compiles and minifies frontend assets; php artisan storage:link creates the public storage symlink 

- **Start command:** php artisan serve --host=0.0.0.0 --port=$PORT binds the application to the dynamically assigned Railway port 

**Laravel Cloud** is supported as an alternative deployment target, with a dedicated .env.laravelcloud.example configuration template providing environment-specific variable definitions tailored to that platform's managed infrastructure. 

For production environments requiring full infrastructure control, a **VPS / Traditional Deployment** path is also documented, allowing deployment on any Linux server running Nginx and PHP-FPM. This path is covered in detail in Section 8.3. 

It is worth noting that while **Docker containerization** and **Kubernetes orchestration** are not part of the current deployment implementation, the application's stateless design — where sessions, cache, and queues are all stored in the database or Redis rather than in application memory — makes it inherently compatible with containerized deployment in future iterations. Horizontal scaling across multiple application servers is achievable without any architectural changes, provided that a shared Redis instance is introduced for cache and queue management. 

## **8.2 Deployment Environment** 

The deployment environment for HR-Genie encompasses hardware infrastructure, system software, runtime dependencies, network configuration, and external service integrations. Each layer must be correctly provisioned. 

## **8.2.1 Hardware and Infrastructure Requirements** 

HR-Genie is deployed on cloud-hosted virtual machines with the following minimum specifications recommended for production use: 

Table 19 - Production Environment Hardware Requirements 

|**Resource**|**Minimum Specification**|**Recommended**|
|---|---|---|
|CPU|1 vCPU|2+ vCPUs|
|RAM|1 GB|2–4 GB|
|Storage|10 GB SSD|20+ GB SSD|
|Network|Standard egress|Low-latency egress for WebSocket|
|SSL|Required|TLS 1.2+ via Let's Encrypt or managed certificate|



73 

## **8.2.2 System Software Requirements** 

The following software must be present on any self-hosted (VPS) production environment: 

Table 20 - Software Prerequisites and System Dependencies 

|**Software**|**Version**|**Purpose**|
|---|---|---|
|PHP|^8.3|Core application runtime|
|Composer|Latest|PHP dependency management|
|Node.js|^20|Asset compilation (Vite)|
|NPM|Latest|JavaScript package management|
|MySQL|^8.0|Primary relational database|
|Nginx|Latest stable|Web server and reverse proxy|
|Redis|Latest stable|Optional — cache, session, and queue backend|
|Supervisor /<br>PM2|Latest|Process management for queue worker and Reverb|



PHP must be compiled or installed with the following extensions enabled: bcmath, ctype, fileinfo, json, mbstring, openssl, PDO, tokenizer, xml, gd, curl, and zip. The gd extension is specifically required for image optimization operations performed by the ImageOptimizer helper, while curl is necessary for outbound HTTP calls to n8n webhooks and the Hugging Face RAG API. 

## **8.2.3 Network and Security Infrastructure** 

HR-Genie operates across several distinct network communication paths, each with specific requirements: 

- **HTTPS (port 443):** All web traffic must be served over TLS in production. The URL::forceScheme('https') directive is applied in AppServiceProvider to enforce secure URLs system-wide. 

- **WebSocket (port 8080):** Laravel Reverb operates on port 8080 by default. In production with TLS, the REVERB_SCHEME environment variable must be set to https, and Nginx must be configured to proxy WebSocket upgrade requests to this port. 

- **MySQL (port 3306):** The database server should be accessible only from the application server's private network interface, not exposed to the public internet. 

- **Queue and Scheduler:** These are internal processes with no inbound network exposure; they communicate solely with the database and external webhooks. 

## **8.2.4 External Service Dependencies** 

HR-Genie integrates with several third-party services that must be accessible from the production environment: 

74 

Table 21 - External Service Dependencies and Integration Requirements 

|**Service**|**Purpose**|**Configuration Key**|
|---|---|---|
|SMTP Server (e.g., Gmail,<br>SES)|Transactional email delivery (OTP,<br>notifications)|MAIL_* variables|
|n8n (self-hosted)|AI resume analysis and attendance<br>report automation|N8N_WEBHOOK_URL,<br>N8N_AUTOMATION_TOKEN|
|Hugging Face Spaces|RAG chatbot API endpoint|HR_GENIE_RAG_API_URL,<br>HR_GENIE_RAG_API_TOKEN|
|ui-avatars.com|Default avatar image generation|No key required|
|Google Fonts /<br>FontAwesome CDN|Frontend typography and icons|No key required|



## **8.3 Installation and Configuration** 

This section provides a comprehensive, step-by-step procedure for installing and configuring HR-Genie in both local development and production environments. 

## **8.3.1 Local Development Setup** 

The following procedure assumes a clean development machine with PHP 8.3, Composer, Node.js 20, and MySQL 8.0 already installed. 

## **Step 1 — Clone the Repository** 

## **Step 2 — Install PHP Dependencies** 

This installs all packages defined in composer.json, including Laravel 12, Livewire 4.1, Spatie Permission, Laravel Reverb, and all other backend dependencies. 

## **Step 3 — Install Node.js Dependencies** 

This installs Vite, Tailwind CSS, Alpine.js, Laravel Echo, Laravel Reverb (with pusher-js client) JS, Axios, and all frontend tooling. 

75 

## **Step 4 — Configure the Environment File** 

Open .env and configure the following critical variables at minimum: 

## **Step 5 — Generate Application Key** 

This generates a unique APP_KEY value and writes it directly into the .env file. This key is used by Laravel for encryption, session signing, and CSRF token generation. 

## **Step 6 — Create the Database** 

The utf8mb4 character set is mandatory to support Arabic text and emoji characters throughout the database. 

**Step 7 — Run Migrations and Seed Demo Data** 

This executes all 67 files to create the complete database schema, then runs the 13 seeder classes to the database with demo companies, users, roles, permissions, tax rules, salary templates, job listings, tasks, and notifications. 

76 

Table 22 Default User Accounts and Access Credentials 

|**Role**|**Email**|**Password**|
|---|---|---|
|Admin|admin@corewise.com|password|
|HR Manager|hr@corewise.com|password|
|Employee|Register via /register|User-defined|



## **Step 8 — Create the Storage Symbolic Link** 

This creates a symbolic link from public/storage to storage/app/public, enabling publicly accessible file URLs for uploaded documents, avatars, and attachments. 

## **Step 9 — Build Frontend Assets** 

Vite compiles and bundles all Tailwind CSS and JavaScript files into versioned, minified output files in the public/build directory. 

## **Step 10 — Start the Development Server** 

The application is now accessible at http://127.0.0.1:8000. 

## **Step 11 — Start the WebSocket Server (Optional)** 

Required for real-time features including chat messaging, task timer updates, and live attendance notifications. 

## **Step 12 — Start the Queue Worker (Optional)** 

Required for processing background jobs including AI resume analysis callbacks from n8n and email dispatch. 

## **8.3.2 Production Configuration** 

Production deployments require additional hardening steps beyond the local setup procedure. 

## **Step 1 — Set Production Environment Variables** 

The following .env values must be updated for production: 

77 

Setting APP_DEBUG=false is critical; in debug mode, Laravel exposes full stack traces and environment variables in error responses, which constitutes a significant security vulnerability in production. 

**Step 2 — Cache Application Configurations** 

These commands serialize and cache the configuration, route definitions, compiled Blade views, and event listeners into single files, significantly reducing application bootstrap time on every request. 

**Step 3 — Configure Nginx** 

The Nginx server block must point to the public/ directory as the web root and handle PHPFPM delegation and WebSocket proxying: 

**Step 4 — Configure Process Management** 

On VPS deployments, Supervisor should be used to keep the queue worker and Reverb WebSocket server running persistently and to restart them automatically on failure: 

78 

## **Step 5 — Configure the Task Scheduler** 

Add the following cron entry to the server's crontab to enable all 16 scheduled Artisan 

This single cron entry invokes Laravel's scheduler every minute, which then evaluates all registered commands and executes only those whose scheduled time has arrived. 

## **8.4 Release Management** 

HR-Genie follows a version-controlled, branch-based release management approach using Git as the source of truth for all code changes. The release workflow is designed to ensure that each deployment to the production environment is reproducible, traceable, and reversible. 

## **8.4.1 Versioning Strategy** 

The project adopts **Semantic Versioning (SemVer)** using the MAJOR.MINOR.PATCH scheme: 

- **MAJOR** version increments denote breaking changes to the API, database schema, or authentication system that require coordinated migration steps 

- **MINOR** version increments denote the addition of new features or modules (e.g., adding a new HR module) in a backward-compatible manner 

- **PATCH** version increments denote bug fixes, security, and minor configuration changes 

## **8.4.2 Branch Strategy** 

Table 23 - Git Branching Strategy and Workflow 

|**Branch**|**Purpose**|
|---|---|
|main|Stable, production-ready code; only receives merges from develop after testing|
|develop|Active integration branch; all feature branches are merged here|
|feature/*|Individual feature or module development branches|
|hotfix/*|Emergency patches applied directly to main and back-merged to develop|



## **8.4.3 Deployment Pipeline on Railway** 

On the Railway platform, every push to the main branch triggers an automated build and deployment pipeline: 

1. Railway detects the push and initiates a new build using the nixpacks.toml configuration 

2. PHP and Node.js dependencies are installed in isolation 

3. Frontend assets are compiled via npm run build 

4. The new release is staged and health-checked before traffic is routed to it 

5. If the health check passes, the old instance is replaced; if it fails, the deployment is rolled back automatically 

79 

## **8.4.4 Database Migration Management** 

All database schema changes are managed exclusively through Laravel's migration system. New migrations are never applied manually to the production database. The standard release procedure includes: 

The --force flag is required in production environments as Laravel otherwise prompts for confirmation before running migrations. Irreversible migrations (e.g., dropping columns) must be preceded by a full database backup. The database/migrations/ directory contains 67 timestamped migration files, ensuring that the schema evolution history is reproducible from any point in time. 

## **8.4.5 Production Release Checklist** 

Before every production release, the following checklist must be verified: 

- APP_ENV=production and APP_DEBUG=false are set 

- SESSION_ENCRYPT=true and SESSION_SECURE_COOKIE=true are enabled 

- Configuration, route, view, and event caches are refreshed 

- All pending database migrations have been reviewed and backed up 

- Queue worker and Reverb server processes are confirmed running 

- SSL certificate validity is confirmed 

## **8.5 Monitoring and Logging** 

HR-Genie incorporates a multi-layered monitoring and logging strategy that spans applicationlevel logging, real-time error detection, performance observation, and scheduled job auditing. 

## **8.5.1 Application Logging** 

HR-Genie uses **Laravel's built-in logging system** , configured in config/logging.php, with support for multiple log channels: 

Table 24 - Logging Channels and Their Operational Purposes 

|**Channel**|**Description**|**Use Case**|
|---|---|---|
|stack|Default channel; routes to multiple channels simultaneously|General application logging|
|daily|Rotates log files daily, retaining a configurable number of days|Production error and event logging|
|slack|Sends critical log messages to a Slack webhook|Immediate<br>alerting<br>on<br>critical<br>errors|



- **Unauthorized access attempts** logged by the EnsureUserIsHR middleware, which records unauthorized access events for audit purposes 

- **File upload violations** tracked by the MonitorFileUploads middleware, which enforces rate limits of 50 files per hour and 100 MB per hour per user and logs violations 

- **Failed background jobs** automatically recorded in the failed_jobs database table, preserving the job payload, exception message, and failure timestamp for retry or investigation 

80 

## **8.5.2 Scheduled Task Monitoring** 

HR-Genie operates 16 scheduled Artisan commands. The operational status of these commands is observable through the failed_jobs table and Laravel's scheduler output logging. Key scheduled tasks and their monitoring relevance include: 

Table 25 - Scheduled Tasks and Monitoring Considerations 

|**Command**|**Schedule**|**Monitoring Concern**|
|---|---|---|
|attendance:auto-checkout|Daily 01:00|Failure leaves attendance records in an open state,<br>corrupting payroll calculations|
|tasks:auto-pause-stale-timers|Every 15 minutes|Failure allows task timers to run indefinitely, skewing time<br>tracking data|
|ocr:cleanup|Daily 02:00|Failure causes unbounded growth of the ocr_history table|
|calendar:archive-old-events|Daily 03:00|Non-critical; failure causes accumulation of past events in<br>active queries|



## **8.5.3 Queue Monitoring** 

Background jobs in HR-Genie include AI resume analysis callbacks, email dispatch, and broadcasting events. The queue is backed by the database driver by default (configurable to Redis). Failed jobs are stored in the failed_jobs table with full context. Operators can inspect and retry failed jobs using the following Artisan commands: 

For production environments with higher php artisan queue: failed # List all failed jobs throughput requirements, it is recommended to php artisan queue:retry all # Retry all failed jo php artisan queue:flush # Clear all failed jo switch the queue driver to Redis and deploy a dedicated queue monitoring dashboard such as **Laravel Horizon** , which provides real-time visibility into job throughput, failure rates, wait times, and worker utilization. 

## **8.5.4 HTTP Request and Performance Monitoring** 

At the HTTP layer, HR-Genie applies ETag-based response caching through the CacheResponse middleware, which reduces redundant database queries for repeated requests to static and pagelevel resources. The ThrottleRequests middleware enforces rate limiting and returns standard X- RateLimit-* headers, enabling upstream monitoring tools to track API usage patterns. 

For comprehensive application performance monitoring (APM) in production, integration with services such as **Laravel Telescope** (for local/staging introspection of queries, jobs, and events) or **Sentry** (for production error tracking with stack traces and release tagging) is recommended as a post-deployment enhancement. 

81 

## **8.5.5 Security Event Logging** 

The EnsureUserIsHR middleware logs unauthorized access attempts, providing an audit trail for security investigations. The EmployeeDocumentLog model captures a full before-and-after snapshot of every document action, including uploads, approvals, rejections, access grants, and deletions. This audit trail is queryable through the HR dashboard and serves as a forensic record in the event of a data access dispute. 

82 

## **8.6 Maintenance and Support Plan** 

The maintenance and support plan for HR-Genie defines the procedures, responsibilities, and schedules governing the system's ongoing operation after its initial production deployment. 

## **8.6.1 Maintenance Categories** 

System maintenance activities are classified into three categories: 

**Corrective Maintenance** addresses defects and regressions identified after deployment. Issues are triaged by severity: 

Table 26 - Issue Severity Levels and Resolution Targets 

|**Severity**|**Description**|**Target Resolution**|
|---|---|---|
|Critical|System unavailable, data corruption, security breach|Immediate (hotfix within 24 hours)|
|High|Core module failure (payroll, attendance, authentication)|48–72 hours|
|Medium|Non-critical feature malfunction or incorrect calculation|1–2 weeks|
|Low|UI inconsistencies, minor UX issues|Next planned release|



**Adaptive Maintenance** encompasses changes required due to shifts in the external environment, including: 

- PHP version upgrades (e.g., PHP 8.3 → 8.4) requiring dependency compatibility validation 

- Laravel framework minor and patch updates applied via composer update 

- Country-specific tax rule updates for the seven supported MENA countries (Egypt, Saudi Arabia, UAE, Kuwait, Qatar, Bahrain, Oman), which are stored as structured JSON in the country_tax_rules table and can be updated without code changes 

- Changes to third-party API contracts for n8n webhooks or the Hugging Face RAG endpoint 

**Perfective Maintenance** covers improvements identified in the Known Issues and Improvements analysis, prioritized as follows: 

Table 27 - Future Improvements and Development Priorities 

|**Improvement**|**Priority**|**Estimated**<br>**Effort**|
|---|---|---|
|Adopt Redis for cache and queue backend|High|1 day|
|Add comprehensive test coverage for payroll and ATS|High|3–5 days|
|Implement n8n retry mechanism with exponential backoff|High|1 day|
|Add email notification on payslip distribution|Medium|1 day|
|Implement geofence enforcement with configurable radius|Medium|2 days|
|Build customizable reporting dashboard|High|5 days|



83 

## **8.6.2 Dependency Management** 

All PHP dependencies are managed via Composer and all JavaScript dependencies via NPM. Regular maintenance cycles should include: 

Security advisories for all dependencies should be monitored via composer audit and npm audit, with critical vulnerability patches applied immediately outside of the normal release cycle. 

## **8.6.3 Database Maintenance** 

The following database maintenance tasks should be performed on a scheduled basis: 

Table 28 - Database Maintenance Tasks and Schedules 

|**Task**|**Frequency**|**Method**|
|---|---|---|
|Full database backup|Daily|mysqldump or managed cloud backup|
|Index optimization|Monthly|OPTIMIZE TABLE on high-write tables (attendances,<br>chat_messages)|
|Failed jobs review and flush|Weekly|php artisan queue:failed then queue:retry or queue:flush|
|OCR history cleanup|Daily (automated)|ocr:cleanup Artisan command|
|Session table cleanup|Automated|Laravel's session garbage collection|



For high-volume deployments, partitioning the attendances and chat_messages tables by date is recommended to maintain query performance as data volume grows. 

## **8.6.4 Security Maintenance** 

Security maintenance follows a proactive schedule: 

- **Monthly:** Review application logs for anomalous access patterns; rotate API tokens for n8n and Hugging Face integrations 

- **Quarterly:** Audit user roles and permissions using Spatie's RBAC tooling; review and remove inactive company accounts 

- **On discovery:** Apply security patches immediately for any vulnerability identified in Laravel, PHP, or a Composer dependency; regenerate APP_KEY if a key compromise is suspected (note: this invalidates all existing sessions and encrypted data) 

The hidden administrative portal path (/secure-admin-portal-2026-hrgenie) should be reviewed and rotated periodically as part of access security hygiene, as security-through-obscurity alone is insufficient for protecting sensitive administrative entry points. 

84 

## **Chapter 9: Conclusion and Future Work** 

The work presented throughout this thesis is brought to a close in this chapter, which consolidates the core findings, highlights the distinguishing contributions of HR-Genie, and offers a critical assessment of the project's success against its original objectives. 

## **9.1 Conclusions** 

This thesis presented the design, development, and evaluation of **HR-Genie** , a comprehensive, cloudready Human Resource Management System (HRMS) engineered specifically for organizations operating within the Middle East and North Africa (MENA) region. The system was built upon a modern, production-grade technology stack comprising **Laravel 12** , **Livewire 4.1** , **MySQL** , and **Laravel Reverb** , and was architected following the **Monolithic MVC** pattern augmented with a dedicated service layer, role-based session isolation, and a multi-tenant data model. 

The development of HR-Genie was motivated by a clear and well-documented gap in the market: organizations across the MENA region — particularly in Egypt, Saudi Arabia, and the UAE — continue to rely on fragmented, manual, and regionally non-compliant tools to manage their human resource operations. Spreadsheet-driven payroll, paper-based attendance, disconnected recruitment pipelines, and the absence of Arabic-first interfaces collectively represent significant inefficiencies that HR-Genie was explicitly designed to eliminate. 

The following conclusions can be drawn from the work presented in this thesis: 

**1. All Primary Research Objectives Were Successfully Met.** HR-Genie delivers a fully unified platform that consolidates over seventeen distinct HR functional modules — including GPSverified attendance management, multi-country payroll calculation, an AI-powered Applicant Tracking System (ATS), real-time chat, document management, employee onboarding and offboarding, disciplinary action tracking, and HR letter generation — into a single, cohesive system. Each module was designed with role-appropriate access control, ensuring that employees, HR managers, administrators, and file managers each interact exclusively with the features and data relevant to their responsibilities. 

**2. The Multi-Tenant Architecture Successfully Addresses Regional Market Needs.** The company-based data isolation model, enforced through a universal company_id scoping pattern applied across all 60+ database tables and 51 Eloquent models, ensures that HR-Genie can simultaneously serve multiple independent organizations without any risk of cross-tenant data leakage. The unique eight-character join code mechanism further simplifies company onboarding and employee registration, making the system practical for organizations of varying sizes. 

85 

**3. Multi-Country Payroll Compliance Was Achieved.** One of the most technically demanding contributions of this project is the implementation of a fully compliant, progressive-bracket payroll engine supporting seven MENA countries — Egypt, Saudi Arabia, the UAE, Kuwait, Qatar, Bahrain, and Oman. The engine correctly applies country-specific income tax brackets stored in the CountryTaxRule model and computes social insurance contributions with jurisdiction-specific caps, such as the Egyptian social insurance cap of 10,900 EGP. This represents a meaningful contribution to the practical usability of the system in its target markets. 

**4. AI Integration Enhances Recruitment Efficiency.** The integration of an AI-powered resume analysis pipeline through **n8n** workflow automation, combined with a **RAG-based HR chatbot** hosted on Hugging Face Spaces, demonstrates that HR-Genie successfully incorporates intelligent automation into core HR workflows. The composite candidate scoring formula — weighting AI score at 60% and keyword match percentage at 40% — provides HR teams with a quantitative, consistent basis for candidate shortlisting, reducing subjective bias and accelerating the recruitment cycle. 

**5. Security and Data Integrity Are Comprehensively Addressed.** HR-Genie implements a defense-in-depth security model encompassing transport-layer HTTPS enforcement, bcrypt password hashing with 12 rounds, CSRF token verification, XSS prevention through the SanitizeInput middleware, SQL injection prevention via Eloquent's parameterized query layer, rolebased access control through Spatie Laravel Permission, and a full suite of HTTP security headers including Content Security Policy, HSTS, X-Frame-Options, and Permissions-Policy. 

**6. Localization and Cultural Adaptation Are First-Class Concerns.** Unlike generic HR platforms adapted for the MENA region as an afterthought, HR-Genie was built from inception with Arabic as its primary locale, full RTL layout support, and complete translation coverage across Arabic, English, and French for all user-facing strings. This positions HR-Genie as a culturally and linguistically authentic solution for its target demographic. 

**7. Real-Time Capabilities Improve Operational Responsiveness.** The integration of **Laravel Reverb** as a WebSocket server enables real-time broadcasting of attendance events, task updates, and chat messages across the platform. This eliminates the latency and overhead associated with polling-based approaches and ensures that managers and employees always operate with up-to-date information, which is critical in time-sensitive HR workflows such as attendance monitoring and task management. 

In summary, HR-Genie successfully demonstrates that a well-architected, feature-complete, and regionally adapted HRMS can be built using modern open-source technologies, without compromising on security, scalability, or usability. The system is evaluated at a high architectural quality score, with particular strengths in feature completeness, database design, localization, and documentation. 

86 

## **9.2 Future Work** 

## **Technical Improvements** 

The most pressing gap acknowledged in the thesis is the low automated test coverage — only 23 test files for a system of this complexity. Future work should prioritize expanding PHPUnit/Pest coverage, especially for the payroll engine and ATS scoring pipeline, which currently have no dedicated unit tests. 

The GPS geofence enforcement is implemented but deliberately disabled. Re-enabling it with a configurable radius per work location would close a real security gap in attendance integrity. 

Switching the queue and cache backend from the database driver to Redis would meaningfully improve performance under concurrent load — the thesis acknowledges this is already architecturally ready, just not activated. 

## **AI and Data** 

The RAG chatbot knowledge base is limited to five HR categories. Expanding the arabic-hr-rag-dataset with more policy domains, multi-turn conversation support, and fine-tuning on company-specific documents would significantly improve chatbot utility. 

The n8n webhook endpoints that receive AI scoring callbacks currently have no token authentication — adding that is both a security fix and a future work item. 

## **Feature Expansion** 

The admin requested bulk-assign for onboarding templates during UAT — a small but validated user need. Mobile app expansion beyond attendance and tasks (adding payslips, chat, and document access) would also extend the platform's reach. 

## **Infrastructure** 

Docker containerization and Laravel Horizon for queue monitoring are natural next steps that the thesis itself hints at. A customizable reporting dashboard was also flagged as high priority. 

87 

## **References** 

## **1. Frameworks & Core Technologies** 

- Laravel 12 Documentation — https://laravel.com/docs 

- Livewire 4.1 Documentation — https://livewire.laravel.com/docs 

- Laravel Reverb Documentation — https://reverb.laravel.com 

- Laravel Sanctum Documentation — https://laravel.com/docs/sanctum 

- Spatie Laravel Permission — https://spatie.be/docs/laravel-permission 

## **2. Frontend Technologies** 

- Tailwind CSS Documentation — https://tailwindcss.com/docs 

- Alpine.js Documentation — https://alpinejs.dev 

- Vite.js Documentation — https://vitejs.dev 

- Laravel Echo — https://github.com/laravel/echo 

**3. Database & Infrastructure** 

- MySQL 8.0 Documentation — https://dev.mysql.com/doc 

- Redis Documentation — https://redis.io/docs 

- Railway Deployment Platform — https://docs.railway.app 

**4. AI & Machine Learning** 

- Lewis, P., et al. (2020). _Retrieval-Augmented Generation for Knowledge-Intensive NLP Tasks._ NeurIPS 2020. https://arxiv.org/abs/2005.11401 

- Hugging Face Documentation — https://huggingface.co/docs 

- n8n Workflow Automation — https://docs.n8n.io 

- Meta Llama 3.1 — https://ai.meta.com/blog/meta-llama-3 

- DeepSeek Model — https://github.com/deepseek-ai/DeepSeek-LLM 

- PaddleOCR Documentation — https://github.com/PaddlePaddle/PaddleOCR 

**5. Security** 

- OWASP Top 10 (2021) — https://owasp.org/Top10 

- RFC 6455 — The WebSocket Protocol — https://datatracker.ietf.org/doc/html/rfc6455 

- OWASP CSRF Prevention Cheat Sheet — https://cheatsheetseries.owasp.org 

- HTTP Strict Transport Security — RFC 6797 

**6. Software Architecture & Engineering** 

- Fowler, M. (2002). _Patterns of Enterprise Application Architecture._ Addison-Wesley 

- Richardson, C. (2018). _Microservices Patterns._ Manning Publications 

- Multi-Tenant Architecture — https://docs.microsoft.com/en-us/azure/architecture/guide/multitenant 

## **7. HR Domain & MENA Context** 

- International Labour Organization (ILO) — MENA Labour Market Reports — https://www.ilo.org/beirut 

- Egypt Labour Law No. 12 of 2003 

- Saudi Arabia Labour Law (Royal Decree M/51) 

- UAE Federal Labour Law No. 33 of 2021 

- Egyptian Tax Authority — Income Tax Law No. 91 of 2005 

**8. Competitor Platforms Referenced in Chapter 2** 

- Bayzat Platform — https://www.bayzat.com 

- Menaitech HRMS — https://www.menaitech.com 

- Daftra Platform — https://www.daftra.com 

## **9. Development Tools** 

- PHPUnit Documentation — https://phpunit.de/documentation.html 

- Pest PHP Testing — https://pestphp.com/docs 

- Composer Documentation — https://getcomposer.org/doc 

- Git Documentation — https://git-scm.com/doc 

88 

## **Appendix A** 

Appendices include supplementary material that is too detailed to be included in the main body of the thesis but is essential for completeness or reproducibility. 

## **A.1 Code Listings** 

The following listings present selected implementation excerpts that illustrate the core architectural decisions and business logic of the HR-Genie system. 

## **Listing A.1.1 — Attendance Auto-Calculation (Model Boot Method)** 

Every save operation on an attendance record automatically triggers metric recalculation — including total hours, lateness, overtime, and status — without requiring explicit controller-level calls. 

## **Listing A.1.2 — Payroll Calculation Engine** 

The engine applies country-specific progressive tax brackets from the CountryTaxRule model and computes social insurance with jurisdictionspecific caps, producing a fully itemized payslip per employee. 

## **Listing A.1.3 — Multi-Tenant Company Scoping** 

This pattern is applied universally across all controllers to enforce strict tenant isolation, ensuring no user can access data belonging to a different organization. 

89 

## **Listing A.1.4 — WebSocket Channel Subscriptions** 

chat, task, and attendance events via Laravel Reverb, eliminating the need for polling. 

**Listing A.1.5 — File Upload Security Validation** 

Content-based MIME detection — independent of the client-supplied extension — combined with filename sanitization and size enforcement, provides robust defence against malicious upload attempts. 

## **A.2 User Manuals** 

## **A.2.1 Employee** 

**Registration:** Navigate to the HR-Genie login page and register using the company join code provided by your HR administrator. Complete the three-step process: submit your email, verify the OTP, and fill in your profile details. 

**Attendance:** Click **Check In** upon arrival and **Check Out** at the end of your shift. The system automatically calculates total hours and attendance status. Leave requests can be submitted by selecting the leave type, date range, and reason from the Attendance section. 

**Tasks:** View assigned tasks in list or Kanban board format. Use the timer controls to track time against each task. Subtasks and comments can be added directly from the task panel. If additional time is needed, submit a Time Extension Request for manager approval. 

**Payslips & Chat:** Access itemized monthly payslips from the Payroll section. Use the Chat section to communicate with colleagues, send file attachments, and record voice notes. 

90 

## **A.2.2 Administrator** 

**Payroll:** Define salary templates and assign them to employees. Initiate a payroll run by selecting a period and triggering calculation. Review draft payslips, approve the run, and distribute payslips to employees in a single workflow. 

**Attendance Management:** Monitor company-wide attendance, manually check out employees, configure work schedules and GPS locations, and approve or reject leave requests. Monthly reports can be exported as CSV. 

**Recruitment (ATS):** Manage job listings and incoming applications. Trigger AI-powered resume analysis per candidate to generate composite ranking scores. Progress candidates through the pipeline: New → Shortlisted → Interview → Hired / Rejected. 

**Disciplinary & HR Letters:** Record formal disciplinary actions against employees and generate official HR letters (employment, salary, and experience certificates) as PDFs directly from the dashboard. 

## **A.2.3 HR Manager** 

HR managers have focused access to recruitment, employee documents, and reporting functions. They can manage the full ATS pipeline, upload and approve employee documents with expiry tracking, control per-document access permissions, and export monthly attendance reports filtered by department or status. 

## **A.3 Raw Data** 

**Table A.3.1 — Sample Attendance Records** 

|**id**|**user_id**|**date**|**check_in**|**check_out**|**total_hrs**|**status**|**late_mins**|
|---|---|---|---|---|---|---|---|
|1|12|2026-04-01|09:02|17:30|8.47|present|0|
|2|12|2026-04-02|09:18|17:15|7.95|late|18|
|3|15|2026-04-03|—|—|0.00|absent|—|
|4|20|2026-04-01|09:00|13:00|4.00|half_day|0|



**Table A.3.2 — Sample Payslip Breakdown (Egypt)** 

|**Component**|**Amount (EGP)**|
|---|---|
|Basic Salary|8,000.00|
|Total Allowances|2,500.00|
|Overtime|450.00|
|**Gross Salary**|**10,950.00**|
|Income Tax|875.00|
|Social Insurance|820.00|
|Deductions|300.00|



91 

## **Table A.3.3 — Egypt Progressive Income Tax Brackets** 

|**Bracket**|**From (EGP)**|**To (EGP)**|**Rate**|
|---|---|---|---|
|1|0|15,000|0%|
|2|15,001|30,000|10%|
|3|30,001|45,000|15%|
|4|45,001|60,000|20%|
|5|60,001|200,000|22.5%|
|6|200,001|∞|25%|



**Table A.3.4 — Sample ATS Candidate Scoring** 

|**Applicant**|**AI Score**|**Match %**|**Composite Score***|**Status**|
|---|---|---|---|---|
|Sara Khalil|82|76|79.6|Shortlisted|
|Omar Farouk|71|88|78.0|Under Review|
|Nour Hassan|90|65|80.0|Shortlisted|
|Yusuf Ali|55|60|57.0|Rejected|



_Composite Score = (AI Score × 0.6) + (Match % × 0.4)_ 

## **Table A.3.5 — Role Permission Matrix** 

|**Role**|**Payroll**|**ATS**|**Attendance Mgmt**|**Employee Docs**|**Self-Service**|
|---|---|---|---|---|---|
|super_admin|✓|✓|✓|✓|✓|
|admin|✓|✓|✓|✓|✓|
|hr|✗|✓|✓|✓|✓|
|file_manager|✗|✗|✗|✓|✓|
|employee|✗|✗|✗|✗|✓|



92 



## Appendix A: Important Code Snippets
### Multi-Tenant Scope
```php
class CompanyScope implements Scope {
    public function apply(Builder $builder, Model $model) {
        if (auth()->check()) {
            $builder->where('company_id', auth()->user()->company_id);
        }
    }
}
```

### RAG Request
```php
$response = Http::post(env('HUGGINGFACE_API_URL'), [
    'query' => $userQuestion,
    'context' => $retrievedHRPolicyChunks
]);
```
