# Software Requirements Specification (SRS)
# HR Genie - Human Resource Management System

## Document Information

| Item | Details |
|------|---------|
| Project Name | HR Genie |
| Document Type | Software Requirements Specification |
| Version | 1.0 |
| Date | 2026 |
| Status | Final |
| Prepared By | Development Team |

---

## Table of Contents

1. [Introduction](#1-introduction)
2. [Overall Description](#2-overall-description)
3. [System Features](#3-system-features)
4. [External Interface Requirements](#4-external-interface-requirements)
5. [System Requirements](#5-system-requirements)
6. [Non-Functional Requirements](#6-non-functional-requirements)
7. [Database Requirements](#7-database-requirements)
8. [Appendices](#8-appendices)

---

## 1. Introduction

### 1.1 Purpose

This Software Requirements Specification (SRS) document provides a comprehensive description of the HR Genie Human Resource Management System. It details the functional and non-functional requirements, system features, and constraints that will guide the development and implementation of the system.

The intended audience includes:
- Development team members
- Project stakeholders
- Quality assurance team
- System administrators
- End users (HR personnel and employees)

### 1.2 Scope

**Product Name**: HR Genie

**Product Description**: HR Genie is a comprehensive web-based Human Resource Management System (HRMS) designed to streamline and automate HR operations for small to medium-sized enterprises (10-500 employees).

**Key Objectives**:
- Automate recruitment and applicant tracking processes
- Manage employee attendance with GPS tracking and automatic calculations
- Process payroll with tax and insurance calculations
- Provide secure document management with access control
- Enable task management with time tracking
- Facilitate real-time communication between employees
- Generate comprehensive HR reports and analytics

**Benefits**:
- Reduce manual HR workload by 60%
- Improve data accuracy and consistency
- Enhance employee self-service capabilities
- Ensure compliance with labor laws and regulations
- Provide real-time insights into workforce metrics
- Streamline communication and collaboration

### 1.3 Definitions, Acronyms, and Abbreviations

| Term | Definition |
|------|------------|
| ATS | Applicant Tracking System |
| HRMS | Human Resource Management System |
| GPS | Global Positioning System |
| OCR | Optical Character Recognition |
| OTP | One-Time Password |
| RBAC | Role-Based Access Control |
| API | Application Programming Interface |
| CRUD | Create, Read, Update, Delete |
| SaaS | Software as a Service |
| WebSocket | Full-duplex communication protocol |
| ACID | Atomicity, Consistency, Isolation, Durability |
| MVC | Model-View-Controller |
| ORM | Object-Relational Mapping |

### 1.4 References

- Laravel 12 Documentation: https://laravel.com/docs/12.x
- MySQL 8.0 Reference Manual
- Livewire 4 Documentation
- Tailwind CSS Documentation
- N8n Automation Documentation
- OWASP Security Guidelines

### 1.5 Overview

This SRS document is organized into eight main sections:
- Section 1 provides an introduction to the document
- Section 2 describes the product perspective and features
- Section 3 details specific system features and requirements
- Section 4 specifies external interface requirements
- Section 5 outlines system requirements
- Section 6 defines non-functional requirements
- Section 7 describes database requirements
- Section 8 contains appendices and additional information

---

## 2. Overall Description

### 2.1 Product Perspective

HR Genie is a self-contained web-based system built on the Laravel 12 framework. It operates as a multi-tenant SaaS platform where each company has isolated data and configurations.

**System Context**:
```
┌─────────────────────────────────────────────────────────┐
│                     HR Genie System                      │
├─────────────────────────────────────────────────────────┤
│  ┌──────────┐  ┌──────────┐  ┌──────────┐  ┌─────────┐│
│  │   ATS    │  │Attendance│  │ Payroll  │  │Documents││
│  └──────────┘  └──────────┘  └──────────┘  └─────────┘│
│  ┌──────────┐  ┌──────────┐  ┌──────────┐  ┌─────────┐│
│  │  Tasks   │  │   Chat   │  │ Calendar │  │ Reports ││
│  └──────────┘  └──────────┘  └──────────┘  └─────────┘│
└─────────────────────────────────────────────────────────┘
         │              │              │
         ▼              ▼              ▼
    ┌────────┐    ┌─────────┐    ┌─────────┐
    │ MySQL  │    │   N8n   │    │   AWS   │
    │Database│    │Workflow │    │   S3    │
    └────────┘    └─────────┘    └─────────┘
```

**External Systems**:
- N8n Automation Platform (AI resume analysis)
- SMTP Email Services (notifications)
- AWS S3 (optional file storage)
- OCR Services (document text extraction)
- Pusher/Laravel Reverb (WebSocket communication)

### 2.2 Product Functions

The system provides the following major functions:

1. **Applicant Tracking System (ATS)**
   - Job posting management
   - Public career portal
   - Resume upload and parsing
   - AI-powered candidate evaluation
   - Interview scheduling
   - Candidate pipeline management

2. **Attendance Management**
   - Check-in/check-out with GPS tracking
   - Automatic calculation of late, early leave, and overtime
   - Work schedule configuration
   - Leave request management
   - Attendance reports

3. **Payroll Processing**
   - Salary template management
   - Financial transactions (income/deductions)
   - Overtime calculation
   - Tax and insurance calculations
   - Payslip generation and distribution
   - Payroll run processing

4. **Document Management**
   - Hierarchical folder structure
   - Document versioning
   - Access control and permissions
   - Audit logging
   - OCR text extraction
   - Secure file storage

5. **Task Management**
   - Task creation and assignment
   - Time tracking with built-in timer
   - Subtask support
   - Progress tracking
   - Comments and attachments
   - Time extension requests

6. **Communication**
   - Real-time chat messaging
   - Notification system
   - Calendar events
   - Company announcements

7. **Employee Self-Service**
   - Profile management
   - Document access
   - Attendance viewing
   - Payslip download
   - Leave requests
   - Task tracking

### 2.3 User Classes and Characteristics

#### 2.3.1 Employee
- **Description**: Regular company employees
- **Technical Expertise**: Basic computer literacy
- **Frequency of Use**: Daily
- **Primary Functions**:
  - View personal information
  - Check-in/check-out attendance
  - View payslips
  - Manage assigned tasks
  - Access personal documents
  - Submit leave requests
  - Chat with colleagues

#### 2.3.2 HR Personnel
- **Description**: Human resource department staff
- **Technical Expertise**: Intermediate computer skills
- **Frequency of Use**: Daily, intensive
- **Primary Functions**:
  - Manage employee records
  - Process recruitment
  - Review attendance
  - Process payroll
  - Manage documents
  - Generate reports
  - Handle employee requests

#### 2.3.3 System Administrator
- **Description**: IT staff managing the system
- **Technical Expertise**: Advanced technical skills
- **Frequency of Use**: As needed
- **Primary Functions**:
  - System configuration
  - User management
  - Security settings
  - Backup and maintenance
  - Integration management
  - Performance monitoring

### 2.4 Operating Environment

**Client-Side Requirements**:
- Modern web browser (Chrome 90+, Firefox 88+, Safari 14+, Edge 90+)
- JavaScript enabled
- Minimum screen resolution: 1280x720
- Internet connection (minimum 1 Mbps)

**Server-Side Requirements**:
- Operating System: Linux (Ubuntu 20.04+ recommended) or Windows Server
- Web Server: Nginx 1.18+ or Apache 2.4+
- PHP: 8.3 or higher
- Database: MySQL 5.7+ or MariaDB 10.3+
- Node.js: 18+ (for asset compilation)
- Memory: Minimum 2GB RAM (4GB+ recommended)
- Storage: Minimum 20GB (depends on file uploads)

### 2.5 Design and Implementation Constraints

**Technical Constraints**:
- Must use Laravel 12 framework
- Must use MySQL as primary database
- Must support Arabic, English, and French languages
- Must be responsive for mobile devices
- Must comply with GDPR and data protection regulations

**Business Constraints**:
- Development timeline: 6 months
- Budget limitations for third-party services
- Must support multi-tenancy
- Must handle up to 500 concurrent users per company

**Security Constraints**:
- All passwords must be hashed using bcrypt
- HTTPS required for production
- CSRF protection on all forms
- SQL injection prevention
- XSS protection
- Rate limiting on authentication endpoints

### 2.6 Assumptions and Dependencies

**Assumptions**:
- Users have basic computer literacy
- Stable internet connection available
- Company has email infrastructure
- Users have modern web browsers
- Company provides accurate employee data

**Dependencies**:
- Laravel framework updates
- MySQL database availability
- Third-party service uptime (N8n, email, storage)
- PHP version compatibility
- Browser compatibility

---

## 3. System Features

### 3.1 User Authentication and Authorization

#### 3.1.1 Description
Secure user authentication system with role-based access control.

#### 3.1.2 Functional Requirements

**FR-AUTH-001**: User Registration
- System shall allow HR to register new employees
- System shall require email verification via OTP
- System shall enforce strong password policy (min 8 characters, mixed case, numbers)
- System shall assign default employee role

**FR-AUTH-002**: User Login
- System shall authenticate users via email and password
- System shall support "Remember Me" functionality
- System shall lock account after 5 failed login attempts
- System shall log all login attempts

**FR-AUTH-003**: Password Management
- System shall allow users to reset forgotten passwords
- System shall send password reset link via email
- System shall expire reset links after 60 minutes
- System shall prevent password reuse (last 3 passwords)

**FR-AUTH-004**: Role-Based Access Control
- System shall support three roles: Employee, HR, Admin
- System shall restrict features based on user role
- System shall allow permission customization per role
- System shall log all permission changes

**FR-AUTH-005**: Session Management
- System shall maintain secure sessions
- System shall expire sessions after 120 minutes of inactivity
- System shall allow single sign-on per user
- System shall provide logout functionality

#### 3.1.3 Priority
High - Critical for system security

### 3.2 Applicant Tracking System (ATS)

#### 3.2.1 Description
Comprehensive recruitment management system with AI-powered candidate evaluation.

#### 3.2.2 Functional Requirements

**FR-ATS-001**: Job Posting Management
- System shall allow HR to create job postings
- System shall support job details (title, description, requirements, salary range)
- System shall allow job status (active, closed, draft)
- System shall display active jobs on public career page

**FR-ATS-002**: Public Application Portal
- System shall provide public career page at /careers
- System shall display all active job postings
- System shall allow candidates to view job details
- System shall provide application form for each job

**FR-ATS-003**: Resume Upload
- System shall accept PDF, DOC, DOCX formats
- System shall limit file size to 5MB
- System shall store resumes securely
- System shall extract text from resumes using PDF parser

**FR-ATS-004**: AI Resume Analysis
- System shall send resume to N8n workflow via webhook
- System shall receive AI analysis scores
- System shall store AI score (0-100)
- System shall rank candidates by score

**FR-ATS-005**: Candidate Pipeline
- System shall support stages: New, Reviewing, Shortlisted, Interview, Hired, Rejected
- System shall allow HR to move candidates between stages
- System shall track stage change history
- System shall send notifications on stage changes

**FR-ATS-006**: Candidate Evaluation
- System shall display candidate ranking by AI score
- System shall allow HR to add manual notes
- System shall support candidate comparison
- System shall generate candidate reports

#### 3.2.3 Priority
High - Core business function

### 3.3 Attendance Management

#### 3.3.1 Description
Automated attendance tracking with GPS verification and metric calculations.

#### 3.3.2 Functional Requirements

**FR-ATT-001**: Check-In/Check-Out
- System shall allow employees to check-in at work start
- System shall allow employees to check-out at work end
- System shall record timestamp for each action
- System shall capture GPS coordinates
- System shall record IP address

**FR-ATT-002**: Work Schedule Configuration
- System shall allow HR to define work schedules per employee
- System shall support different schedules per day of week
- System shall define start time, end time, and working days
- System shall support overnight shifts

**FR-ATT-003**: Automatic Metric Calculation
- System shall calculate late minutes if check-in after start time + grace period
- System shall calculate early leave minutes if check-out before end time
- System shall calculate overtime hours if total hours exceed expected hours
- System shall mark as absent if no check-in recorded
- System shall calculate total working hours

**FR-ATT-004**: Grace Period
- System shall support configurable grace period (default 15 minutes)
- System shall not mark as late within grace period
- System shall allow HR to modify grace period

**FR-ATT-005**: Work Location Tracking
- System shall support multiple work locations
- System shall link attendance to work location
- System shall verify GPS coordinates against work location
- System shall alert if check-in outside work location radius

**FR-ATT-006**: Attendance Reports
- System shall generate daily attendance reports
- System shall generate monthly attendance summaries
- System shall calculate attendance statistics (late count, absent count, overtime total)
- System shall export reports to PDF/Excel

**FR-ATT-007**: Leave Management
- System shall allow employees to request leaves
- System shall support leave types (vacation, sick, personal)
- System shall track leave balance per employee
- System shall require manager approval for leaves
- System shall deduct approved leaves from balance

#### 3.3.3 Priority
High - Core business function

### 3.4 Payroll Management

#### 3.4.1 Description
Comprehensive payroll processing with automatic tax and insurance calculations.

#### 3.4.2 Functional Requirements

**FR-PAY-001**: Salary Template Management
- System shall allow HR to create salary templates
- System shall support basic salary and allowances
- System shall support fixed deductions
- System shall allow template assignment to employees

**FR-PAY-002**: Financial Transactions
- System shall support income transactions (bonus, commission, allowance)
- System shall support deduction transactions (fine, advance, loan)
- System shall categorize transactions
- System shall mark transactions as taxable/non-taxable
- System shall require approval for transactions

**FR-PAY-003**: Overtime Management
- System shall record overtime hours from attendance
- System shall allow manual overtime entry
- System shall calculate overtime amount based on hourly rate
- System shall require manager approval
- System shall include approved overtime in payroll

**FR-PAY-004**: Tax Calculation
- System shall support country-specific tax rules
- System shall calculate tax based on income brackets
- System shall support tax exemptions
- System shall generate tax reports

**FR-PAY-005**: Insurance Calculation
- System shall calculate social insurance contributions
- System shall support employee and employer portions
- System shall apply insurance to eligible income
- System shall generate insurance reports

**FR-PAY-006**: Payroll Run Processing
- System shall allow HR to create monthly payroll run
- System shall calculate gross salary (basic + allowances + overtime)
- System shall calculate deductions (tax + insurance + other)
- System shall calculate net salary (gross - deductions)
- System shall generate payslips for all employees
- System shall support payroll approval workflow

**FR-PAY-007**: Payslip Generation
- System shall generate detailed payslip per employee
- System shall include all income and deduction items
- System shall display gross, deductions, and net amounts
- System shall allow PDF download
- System shall send payslip via email

**FR-PAY-008**: Payroll Reports
- System shall generate payroll summary reports
- System shall generate tax reports
- System shall generate insurance reports
- System shall export reports to PDF/Excel

#### 3.4.3 Priority
Critical - Financial accuracy required

### 3.5 Document Management

#### 3.5.1 Description
Secure document storage with access control and version tracking.

#### 3.5.2 Functional Requirements

**FR-DOC-001**: Folder Structure
- System shall support hierarchical folder structure
- System shall allow folder creation, rename, delete
- System shall support unlimited nesting levels
- System shall display folder tree navigation

**FR-DOC-002**: Document Upload
- System shall support multiple file formats (PDF, DOC, DOCX, XLS, XLSX, images)
- System shall limit file size to 10MB per file
- System shall scan files for viruses (optional)
- System shall store files securely

**FR-DOC-003**: Document Versioning
- System shall track document versions
- System shall store previous versions
- System shall allow version comparison
- System shall allow version restoration

**FR-DOC-004**: Access Control
- System shall support document-level permissions
- System shall support folder-level permissions
- System shall support permission types: View, Download, Edit, Delete, Share
- System shall inherit folder permissions to documents
- System shall allow permission override per document

**FR-DOC-005**: Audit Logging
- System shall log all document operations
- System shall record user, timestamp, and action
- System shall support audit log viewing
- System shall export audit logs

**FR-DOC-006**: OCR Text Extraction
- System shall extract text from PDF documents
- System shall extract text from images
- System shall store extracted text
- System shall enable full-text search
- System shall track OCR history

**FR-DOC-007**: Document Search
- System shall support search by filename
- System shall support search by content (OCR text)
- System shall support search by tags
- System shall support advanced filters

**FR-DOC-008**: Employee Documents
- System shall separate company documents from employee documents
- System shall allow employees to upload personal documents
- System shall allow HR to upload employee documents
- System shall restrict employee access to own documents only

#### 3.5.3 Priority
High - Data security critical

### 3.6 Task Management

#### 3.6.1 Description
Task assignment and tracking with built-in time tracking.

#### 3.6.2 Functional Requirements

**FR-TASK-001**: Task Creation
- System shall allow task creation with title and description
- System shall support task assignment to employee
- System shall support priority levels (Urgent, High, Medium, Low)
- System shall support due date setting
- System shall support estimated hours setting

**FR-TASK-002**: Task Status
- System shall support statuses: To Do, In Progress, Review, Done, Cancelled
- System shall allow status updates
- System shall track status change history
- System shall auto-update status based on timer

**FR-TASK-003**: Time Tracking
- System shall provide built-in timer per task
- System shall allow start/pause timer
- System shall record time log entries
- System shall calculate total time spent
- System shall compare estimated vs actual time
- System shall alert when time exceeded

**FR-TASK-004**: Subtasks
- System shall support subtask creation
- System shall track subtask completion
- System shall calculate progress based on subtasks
- System shall support subtask reordering

**FR-TASK-005**: Comments and Attachments
- System shall allow comments on tasks
- System shall support @mentions in comments
- System shall allow file attachments
- System shall notify mentioned users

**FR-TASK-006**: Time Extension Requests
- System shall allow employees to request time extension
- System shall require justification
- System shall notify manager for approval
- System shall track extension request history

**FR-TASK-007**: Task Reports
- System shall generate task completion reports
- System shall generate time tracking reports
- System shall generate employee productivity reports
- System shall export reports to PDF/Excel

#### 3.6.3 Priority
Medium - Productivity enhancement

### 3.7 Communication System

#### 3.7.1 Description
Real-time messaging and notification system.

#### 3.7.2 Functional Requirements

**FR-COMM-001**: Real-Time Chat
- System shall support one-on-one messaging
- System shall deliver messages in real-time via WebSocket
- System shall store message history
- System shall support message search
- System shall display read/unread status

**FR-COMM-002**: Notifications
- System shall send notifications for important events
- System shall support notification types: Task, Attendance, Payroll, Document, Leave
- System shall deliver notifications in real-time
- System shall send email notifications
- System shall allow notification preferences

**FR-COMM-003**: Calendar Events
- System shall support company calendar
- System shall support event types: Meeting, Holiday, Training, Other
- System shall allow event creation with attendees
- System shall send event reminders
- System shall support event RSVP

#### 3.7.3 Priority
Medium - Communication enhancement

---

## 4. External Interface Requirements

### 4.1 User Interfaces

#### 4.1.1 General UI Requirements
- System shall provide responsive web interface
- System shall support Arabic (RTL), English, and French languages
- System shall use consistent color scheme and branding
- System shall provide intuitive navigation
- System shall display loading indicators for async operations
- System shall provide helpful error messages

#### 4.1.2 Dashboard
- System shall display role-specific dashboard
- System shall show key metrics and statistics
- System shall display recent activities
- System shall provide quick action buttons

#### 4.1.3 Forms
- System shall validate input fields
- System shall display validation errors inline
- System shall support auto-save for long forms
- System shall provide clear submit/cancel buttons

#### 4.1.4 Tables and Lists
- System shall support pagination
- System shall support sorting by columns
- System shall support filtering
- System shall support bulk actions
- System shall display row count

### 4.2 Hardware Interfaces

#### 4.2.1 GPS Device
- System shall access device GPS for attendance check-in
- System shall request location permission
- System shall handle GPS unavailability gracefully

#### 4.2.2 Camera (Optional)
- System shall access device camera for document scanning
- System shall request camera permission

### 4.3 Software Interfaces

#### 4.3.1 Database Interface
- System shall connect to MySQL database
- System shall use Laravel Eloquent ORM
- System shall support database transactions
- System shall handle connection failures

#### 4.3.2 N8n Automation Platform
- System shall send HTTP POST requests to N8n webhooks
- System shall receive HTTP POST callbacks from N8n
- System shall handle webhook failures with retry logic
- Webhook URL: `/webhook/ats/apply`
- Callback URL: `/webhook/ats/update-scores`

#### 4.3.3 Email Service
- System shall connect via SMTP protocol
- System shall support TLS encryption
- System shall queue emails for background processing
- System shall handle email failures with retry logic

#### 4.3.4 File Storage
- System shall support local file storage
- System shall support AWS S3 storage (optional)
- System shall use Laravel Storage abstraction

#### 4.3.5 WebSocket Service
- System shall connect to Laravel Reverb or Pusher
- System shall broadcast events for real-time updates
- System shall handle connection failures gracefully

### 4.4 Communication Interfaces

#### 4.4.1 HTTP/HTTPS
- System shall use HTTPS in production
- System shall support HTTP/2
- System shall implement proper CORS headers

#### 4.4.2 WebSocket
- System shall use WSS (WebSocket Secure) in production
- System shall implement reconnection logic
- System shall handle message queuing during disconnection

---

## 5. System Requirements

### 5.1 Functional Requirements Summary

| ID | Requirement | Priority |
|----|-------------|----------|
| FR-001 | User authentication and authorization | Critical |
| FR-002 | Applicant tracking system | High |
| FR-003 | Attendance management | High |
| FR-004 | Payroll processing | Critical |
| FR-005 | Document management | High |
| FR-006 | Task management | Medium |
| FR-007 | Communication system | Medium |
| FR-008 | Reporting and analytics | Medium |
| FR-009 | Multi-language support | High |
| FR-010 | Multi-tenancy support | High |

### 5.2 Performance Requirements

**PR-001**: Response Time
- Page load time shall not exceed 3 seconds
- API response time shall not exceed 1 second
- Database queries shall not exceed 500ms

**PR-002**: Throughput
- System shall support 500 concurrent users per company
- System shall process 1000 attendance check-ins per minute
- System shall handle 100 file uploads simultaneously

**PR-003**: Capacity
- System shall support up to 10,000 employees per company
- System shall store up to 1TB of documents per company
- System shall retain data for minimum 7 years

**PR-004**: Scalability
- System shall scale horizontally by adding servers
- Database shall support read replicas
- File storage shall support CDN distribution

### 5.3 Safety Requirements

**SR-001**: Data Backup
- System shall perform daily automated backups
- System shall retain backups for 30 days
- System shall test backup restoration monthly

**SR-002**: Disaster Recovery
- System shall have recovery time objective (RTO) of 4 hours
- System shall have recovery point objective (RPO) of 1 hour
- System shall maintain disaster recovery plan

**SR-003**: Error Handling
- System shall log all errors
- System shall display user-friendly error messages
- System shall notify administrators of critical errors

### 5.4 Security Requirements

**SEC-001**: Authentication
- System shall enforce strong password policy
- System shall implement account lockout after failed attempts
- System shall support two-factor authentication (future)

**SEC-002**: Authorization
- System shall implement role-based access control
- System shall enforce principle of least privilege
- System shall log all permission changes

**SEC-003**: Data Protection
- System shall encrypt passwords using bcrypt
- System shall encrypt sensitive data at rest
- System shall use HTTPS for data in transit
- System shall implement CSRF protection
- System shall sanitize all user inputs

**SEC-004**: Audit Trail
- System shall log all user actions
- System shall log all data modifications
- System shall retain audit logs for 2 years

**SEC-005**: Session Management
- System shall use secure session cookies
- System shall implement session timeout
- System shall invalidate sessions on logout

---

## 6. Non-Functional Requirements

### 6.1 Usability

**US-001**: Learnability
- New users shall complete basic tasks within 30 minutes of training
- System shall provide contextual help
- System shall provide user documentation

**US-002**: Efficiency
- Experienced users shall complete common tasks in under 2 minutes
- System shall minimize number of clicks required
- System shall provide keyboard shortcuts

**US-003**: Accessibility
- System shall support screen readers
- System shall provide sufficient color contrast
- System shall support keyboard navigation
- System shall follow WCAG 2.1 Level AA guidelines

### 6.2 Reliability

**REL-001**: Availability
- System shall maintain 99.5% uptime
- Planned maintenance shall occur during off-peak hours
- System shall notify users of scheduled downtime

**REL-002**: Fault Tolerance
- System shall handle database connection failures
- System shall handle third-party service failures
- System shall queue failed operations for retry

**REL-003**: Recoverability
- System shall recover from crashes within 5 minutes
- System shall not lose data during failures
- System shall maintain data consistency

### 6.3 Maintainability

**MAINT-001**: Modularity
- System shall follow MVC architecture
- System shall use dependency injection
- System shall separate business logic from presentation

**MAINT-002**: Testability
- System shall achieve 80% code coverage
- System shall provide unit tests for critical functions
- System shall provide integration tests

**MAINT-003**: Documentation
- System shall maintain API documentation
- System shall maintain database schema documentation
- System shall maintain deployment documentation

### 6.4 Portability

**PORT-001**: Platform Independence
- System shall run on Linux and Windows servers
- System shall support multiple database engines (MySQL, MariaDB, PostgreSQL)
- System shall support multiple web servers (Nginx, Apache)

**PORT-002**: Browser Compatibility
- System shall support Chrome, Firefox, Safari, Edge
- System shall support mobile browsers
- System shall degrade gracefully on older browsers

---

## 7. Database Requirements

### 7.1 Database Management System

**Requirement**: MySQL 5.7+ or MariaDB 10.3+

**Justification**:
- ACID compliance for financial transactions
- Strong support for relationships and foreign keys
- Excellent performance for read/write operations
- Wide hosting support
- Mature and stable
- Large community and documentation

### 7.2 Data Integrity

**DI-001**: Referential Integrity
- All foreign keys shall be enforced
- Cascade delete/update shall be configured appropriately
- Orphaned records shall be prevented

**DI-002**: Data Validation
- All data shall be validated before insertion
- Data types shall be strictly enforced
- Constraints shall prevent invalid data

**DI-003**: Transaction Management
- Financial operations shall use database transactions
- Transactions shall follow ACID properties
- Failed transactions shall be rolled back completely

### 7.3 Data Types

**DT-001**: Monetary Values
- All monetary values shall use DECIMAL type
- Precision shall be set to 2 decimal places
- FLOAT/DOUBLE shall not be used for money

**DT-002**: Dates and Times
- All dates shall use DATE type
- All timestamps shall use DATETIME type
- Timezone shall be stored when relevant

**DT-003**: Text Data
- Short text shall use VARCHAR
- Long text shall use TEXT type
- Character set shall be UTF8MB4

### 7.4 Performance Optimization

**PERF-001**: Indexing
- Primary keys shall be indexed automatically
- Foreign keys shall be indexed
- Frequently queried columns shall be indexed
- Composite indexes shall be used for multi-column queries

**PERF-002**: Query Optimization
- N+1 query problems shall be avoided using eager loading
- SELECT * shall be avoided
- Pagination shall be used for large result sets

---

## 8. Appendices

### 8.1 Technology Stack

| Layer | Technology | Version |
|-------|------------|---------|
| Backend Framework | Laravel | 12.x |
| Programming Language | PHP | 8.3+ |
| Database | MySQL | 5.7+ |
| Frontend Framework | Livewire | 4.1 |
| CSS Framework | Tailwind CSS | 3.1 |
| Build Tool | Vite | 7.0 |
| WebSocket | Laravel Reverb | 1.0 |
| Authentication | Laravel Breeze | 2.3 |
| Authorization | Spatie Permission | 6.24 |
| PDF Parser | Smalot PDF Parser | 2.12 |
| Localization | Spatie Translatable | 6.12 |

### 8.2 Glossary

**Applicant**: A person who has applied for a job position
**Attendance**: Record of employee presence at work
**Check-in**: Action of recording arrival at work
**Check-out**: Action of recording departure from work
**Grace Period**: Allowed time buffer before marking late
**Gross Salary**: Total salary before deductions
**Net Salary**: Final salary after all deductions
**Overtime**: Hours worked beyond regular schedule
**Payroll Run**: Monthly batch processing of salaries
**Payslip**: Document showing salary breakdown
**Subtask**: Smaller task within a main task
**Webhook**: HTTP callback for event notifications

### 8.3 Revision History

| Version | Date | Author | Description |
|---------|------|--------|-------------|
| 1.0 | 2026 | Development Team | Initial SRS document |

---

**Document End**
