# Software Design Document
# HR Genie - Human Resource Management System

## Document Information

| Item | Details |
|------|---------|
| Project Name | HR Genie |
| Document Type | Software Design Document |
| Version | 1.0 |
| Date | 2026 |
| Prepared By | Development Team |

---

## Table of Contents

1. [System Architecture](#1-system-architecture)
2. [Database Design](#2-database-design)
3. [Component Design](#3-component-design)
4. [Sequence Diagrams](#4-sequence-diagrams)
5. [State Diagrams](#5-state-diagrams)
6. [Deployment Architecture](#6-deployment-architecture)

---

## 1. System Architecture

### 1.1 High-Level Architecture

```mermaid
graph TB
    subgraph "Client Layer"
        Browser[Web Browser]
        Mobile[Mobile Browser]
    end
    
    subgraph "Presentation Layer"
        Blade[Blade Templates]
        Livewire[Livewire Components]
        Assets[CSS/JS Assets]
    end
    
    subgraph "Application Layer"
        Controllers[Controllers]
        Middleware[Middleware]
        Services[Services]
        Events[Events]
    end
    
    subgraph "Domain Layer"
        Models[Eloquent Models]
        Repositories[Repositories]
        BusinessLogic[Business Logic]
    end
    
    subgraph "Data Layer"
        MySQL[(MySQL Database)]
        FileStorage[File Storage]
        Cache[Cache Store]
    end
    
    subgraph "External Services"
        N8n[N8n Automation]
        Email[SMTP Email]
        S3[AWS S3]
        Reverb[Laravel Reverb]
    end
    
    Browser --> Blade
    Mobile --> Blade
    Blade --> Livewire
    Livewire --> Controllers
    Controllers --> Middleware
    Middleware --> Services
    Services --> Models
    Models --> MySQL
    Services --> FileStorage
    Services --> Cache
    Controllers --> Events
    Events --> N8n
    Events --> Email
    FileStorage --> S3
    Livewire --> Reverb
```

### 1.2 MVC Architecture Pattern

```mermaid
graph LR
    subgraph "MVC Pattern"
        View[Views<br/>Blade Templates<br/>Livewire Components]
        Controller[Controllers<br/>HTTP Handlers<br/>Request Processing]
        Model[Models<br/>Eloquent ORM<br/>Business Logic]
    end
    
    User[User] --> View
    View --> Controller
    Controller --> Model
    Model --> DB[(Database)]
    Model --> Controller
    Controller --> View
    View --> User
```


### 1.3 Layered Architecture

```mermaid
graph TD
    subgraph "Layer 1: Presentation"
        UI[User Interface]
        Blade[Blade Templates]
        Livewire[Livewire Components]
    end
    
    subgraph "Layer 2: Application"
        Routes[Routes]
        Controllers[Controllers]
        Middleware[Middleware]
        Requests[Form Requests]
    end
    
    subgraph "Layer 3: Business Logic"
        Services[Services]
        Events[Events]
        Listeners[Listeners]
        Jobs[Queue Jobs]
    end
    
    subgraph "Layer 4: Data Access"
        Models[Eloquent Models]
        Migrations[Migrations]
        Seeders[Seeders]
    end
    
    subgraph "Layer 5: Infrastructure"
        Database[(MySQL)]
        Storage[File Storage]
        Cache[Cache]
        Queue[Queue]
    end
    
    UI --> Routes
    Routes --> Controllers
    Controllers --> Middleware
    Middleware --> Requests
    Requests --> Services
    Services --> Events
    Events --> Jobs
    Services --> Models
    Models --> Database
    Services --> Storage
    Services --> Cache
    Jobs --> Queue
```

---

## 2. Database Design

### 2.1 Entity Relationship Diagram (ERD)

```mermaid
erDiagram
    COMPANIES ||--o{ USERS : has
    COMPANIES ||--o{ APPLICANTS : has
    COMPANIES ||--o{ DOCUMENTS : has
    
    USERS ||--o{ ATTENDANCES : records
    USERS ||--o{ TASKS : "assigned to"
    USERS ||--o{ TASKS : "assigned by"
    USERS ||--o{ DOCUMENTS : owns
    USERS ||--o{ PAYSLIPS : receives
    USERS ||--o{ CHAT_MESSAGES : sends
    USERS ||--o{ FINANCIAL_TRANSACTIONS : has
    USERS ||--o{ OVERTIME_RECORDS : has
    USERS ||--o{ LEAVE_REQUESTS : submits
    USERS ||--o{ USERS : manages
    USERS ||--|| EMPLOYEE_SALARY : has
    
    TASKS ||--o{ SUBTASKS : contains
    TASKS ||--o{ TASK_COMMENTS : has
    TASKS ||--o{ TASK_ATTACHMENTS : has
    TASKS ||--o{ TASK_TIME_LOGS : has
    TASKS ||--o{ TIME_EXTENSION_REQUESTS : has
    
    DOCUMENTS ||--o{ DOCUMENT_LOGS : has
    DOCUMENTS }o--|| DOCUMENT_FOLDERS : "belongs to"
    DOCUMENTS }o--o{ USERS : "accessed by"
    
    PAYROLL_RUNS ||--o{ PAYSLIPS : generates
    PAYROLL_RUNS ||--o{ FINANCIAL_TRANSACTIONS : includes
    PAYROLL_RUNS ||--o{ OVERTIME_RECORDS : includes
    
    ATTENDANCES }o--|| WORK_LOCATIONS : "at"
    USERS ||--o{ WORK_SCHEDULES : has
    
    APPLICANTS }o--|| N8N_JOBS : "applies for"
    
    COMPANIES {
        int id PK
        string name
        string join_code
        timestamp created_at
    }
    
    USERS {
        int id PK
        int company_id FK
        int manager_id FK
        string name
        string email UK
        string password
        string role
        string employee_id
        string department
        string job_title
        decimal salary
        date hire_date
        timestamp created_at
    }
    
    ATTENDANCES {
        int id PK
        int user_id FK
        int work_location_id FK
        date date
        datetime check_in_time
        datetime check_out_time
        decimal total_hours
        int late_minutes
        int early_leave_minutes
        decimal overtime_hours
        boolean is_absent
        boolean is_late
        decimal check_in_latitude
        decimal check_in_longitude
    }
    
    TASKS {
        int id PK
        int assigned_to FK
        int assigned_by FK
        string title
        text description
        enum priority
        enum status
        date due_date
        decimal estimated_hours
        decimal actual_hours
        int progress
        boolean timer_running
        datetime timer_started_at
        int total_time_seconds
    }
    
    PAYSLIPS {
        int id PK
        int user_id FK
        int payroll_run_id FK
        string period
        decimal basic_salary
        decimal allowances
        decimal overtime_amount
        decimal deductions
        decimal tax_amount
        decimal insurance_amount
        decimal gross_salary
        decimal net_salary
        enum status
    }
    
    DOCUMENTS {
        int id PK
        int user_id FK
        int folder_id FK
        string name
        string path
        string type
        int size
        int version
        timestamp created_at
    }
    
    APPLICANTS {
        int id PK
        int company_id FK
        int job_id FK
        string name
        string email
        string phone
        string position
        string resume_path
        decimal ai_score
        decimal ranking_score
        enum status
        timestamp applied_at
    }
```

### 2.2 Database Schema - Core Tables

```mermaid
classDiagram
    class users {
        +int id
        +int company_id
        +int manager_id
        +string name
        +string name_en
        +string email
        +string password
        +string role
        +string employee_id
        +string department
        +string job_title
        +decimal salary
        +date hire_date
        +date birth_date
        +string phone
        +string avatar
        +json skills
        +timestamps
    }
    
    class attendances {
        +int id
        +int user_id
        +int work_location_id
        +date date
        +datetime check_in_time
        +datetime check_out_time
        +decimal total_hours
        +int late_minutes
        +int early_leave_minutes
        +decimal overtime_hours
        +boolean is_absent
        +boolean is_late
        +boolean is_early_leave
        +boolean has_overtime
        +decimal check_in_latitude
        +decimal check_in_longitude
        +string check_in_ip
        +timestamps
    }
    
    class tasks {
        +int id
        +int assigned_to
        +int assigned_by
        +string title
        +text description
        +enum priority
        +enum status
        +date due_date
        +decimal estimated_hours
        +decimal actual_hours
        +int progress
        +string category
        +json tags
        +boolean timer_running
        +datetime timer_started_at
        +int total_time_seconds
        +datetime started_at
        +datetime completed_at
        +timestamps
    }
    
    class payslips {
        +int id
        +int user_id
        +int payroll_run_id
        +string period
        +decimal basic_salary
        +decimal allowances
        +decimal overtime_amount
        +decimal deductions
        +decimal tax_amount
        +decimal insurance_amount
        +decimal gross_salary
        +decimal net_salary
        +date payment_date
        +enum status
        +timestamps
    }
    
    class documents {
        +int id
        +int user_id
        +int folder_id
        +string name
        +string path
        +string type
        +int size
        +string mime_type
        +int version
        +text description
        +json metadata
        +timestamps
    }
    
    class applicants {
        +int id
        +int company_id
        +int job_id
        +string name
        +string email
        +string phone
        +string position
        +string resume_path
        +text cover_letter
        +decimal ai_score
        +decimal ranking_score
        +enum status
        +string source
        +datetime applied_at
        +timestamps
    }
```

---

## 3. Component Design

### 3.1 Attendance Management Component

```mermaid
graph TB
    subgraph "Attendance System"
        UI[Attendance UI<br/>Livewire Component]
        Controller[AttendanceController]
        Model[Attendance Model]
        Schedule[WorkSchedule Model]
        Location[WorkLocation Model]
        Settings[AttendanceSetting Model]
        
        UI -->|Check-in/out| Controller
        Controller -->|Validate| Schedule
        Controller -->|Verify Location| Location
        Controller -->|Get Settings| Settings
        Controller -->|Save| Model
        Model -->|Calculate Metrics| Model
        Model -->|Rules Engine| Model
    end
    
    subgraph "Rules Engine"
        CheckAbsent[Check Absent]
        CalcLate[Calculate Late]
        CalcEarly[Calculate Early Leave]
        CalcOvertime[Calculate Overtime]
        
        Model --> CheckAbsent
        CheckAbsent --> CalcLate
        CalcLate --> CalcEarly
        CalcEarly --> CalcOvertime
    end
```

### 3.2 Payroll Processing Component

```mermaid
graph TB
    subgraph "Payroll System"
        UI[Payroll UI]
        Controller[PayrollController]
        PayrollRun[PayrollRun Model]
        Payslip[Payslip Model]
        Salary[EmployeeSalary Model]
        Transaction[FinancialTransaction Model]
        Overtime[OvertimeRecord Model]
        Tax[CountryTaxRule Model]
        
        UI -->|Create Run| Controller
        Controller -->|Initialize| PayrollRun
        PayrollRun -->|For Each Employee| Salary
        Salary -->|Get Base| Payslip
        Transaction -->|Add Income/Deductions| Payslip
        Overtime -->|Add Overtime| Payslip
        Tax -->|Calculate Tax| Payslip
        Payslip -->|Calculate Net| Payslip
        Payslip -->|Save| PayrollRun
    end
    
    subgraph "Calculation Flow"
        Basic[Basic Salary]
        Allow[+ Allowances]
        OT[+ Overtime]
        Gross[= Gross Salary]
        Deduct[- Deductions]
        TaxCalc[- Tax]
        Insurance[- Insurance]
        Net[= Net Salary]
        
        Basic --> Allow
        Allow --> OT
        OT --> Gross
        Gross --> Deduct
        Deduct --> TaxCalc
        TaxCalc --> Insurance
        Insurance --> Net
    end
```

### 3.3 ATS (Applicant Tracking) Component

```mermaid
graph TB
    subgraph "ATS System"
        Public[Public Career Page]
        Form[Application Form]
        Controller[AtsController]
        Applicant[Applicant Model]
        Job[N8nJob Model]
        Webhook[N8n Webhook]
        AI[AI Analysis Service]
        
        Public -->|View Jobs| Job
        Public -->|Apply| Form
        Form -->|Submit| Controller
        Controller -->|Save| Applicant
        Controller -->|Send Resume| Webhook
        Webhook -->|Analyze| AI
        AI -->|Return Score| Webhook
        Webhook -->|Update| Applicant
    end
    
    subgraph "Candidate Pipeline"
        New[New]
        Review[Reviewing]
        Short[Shortlisted]
        Interview[Interview]
        Decision{Decision}
        Hired[Hired]
        Rejected[Rejected]
        
        New --> Review
        Review --> Short
        Short --> Interview
        Interview --> Decision
        Decision -->|Accept| Hired
        Decision -->|Reject| Rejected
    end
```

### 3.4 Task Management Component

```mermaid
graph TB
    subgraph "Task System"
        UI[Task UI<br/>Livewire Component]
        Controller[TaskController]
        Task[Task Model]
        Subtask[Subtask Model]
        TimeLog[TaskTimeLog Model]
        Comment[TaskComment Model]
        Attachment[TaskAttachment Model]
        Extension[TimeExtensionRequest Model]
        
        UI -->|CRUD| Controller
        Controller -->|Manage| Task
        Task -->|Has| Subtask
        Task -->|Has| TimeLog
        Task -->|Has| Comment
        Task -->|Has| Attachment
        Task -->|Has| Extension
    end
    
    subgraph "Timer System"
        Start[Start Timer]
        Running{Timer Running?}
        Pause[Pause Timer]
        Calculate[Calculate Duration]
        Update[Update Total Time]
        Check{Time Exceeded?}
        Alert[Alert User]
        
        Start --> Running
        Running -->|Yes| Pause
        Pause --> Calculate
        Calculate --> Update
        Update --> Check
        Check -->|Yes| Alert
    end
```

### 3.5 Document Management Component

```mermaid
graph TB
    subgraph "Document System"
        UI[Document UI<br/>Livewire Component]
        Controller[DocumentController]
        Document[Document Model]
        Folder[DocumentFolder Model]
        Access[DocumentAccess Model]
        Log[DocumentLog Model]
        OCR[OcrProcessor]
        Storage[File Storage]
        
        UI -->|Browse| Controller
        Controller -->|List| Folder
        Controller -->|Manage| Document
        Document -->|Check| Access
        Document -->|Store| Storage
        Document -->|Extract Text| OCR
        Document -->|Log Action| Log
    end
    
    subgraph "Access Control"
        User[User Request]
        CheckPerm{Has Permission?}
        FolderPerm[Check Folder Permission]
        DocPerm[Check Document Permission]
        Allow[Allow Access]
        Deny[Deny Access]
        
        User --> CheckPerm
        CheckPerm --> FolderPerm
        FolderPerm --> DocPerm
        DocPerm -->|Yes| Allow
        DocPerm -->|No| Deny
    end
```

---

## 4. Sequence Diagrams

### 4.1 User Login Sequence

```mermaid
sequenceDiagram
    actor User
    participant Browser
    participant LoginController
    participant Auth
    participant Database
    participant Session
    
    User->>Browser: Enter credentials
    Browser->>LoginController: POST /login
    LoginController->>Auth: attempt(credentials)
    Auth->>Database: SELECT user WHERE email
    Database-->>Auth: User record
    Auth->>Auth: verify password
    alt Password valid
        Auth->>Session: create session
        Session-->>Auth: session_id
        Auth-->>LoginController: authenticated
        LoginController-->>Browser: redirect /dashboard
        Browser-->>User: Show dashboard
    else Password invalid
        Auth-->>LoginController: failed
        LoginController-->>Browser: error message
        Browser-->>User: Show error
    end
```

### 4.2 Attendance Check-in Sequence

```mermaid
sequenceDiagram
    actor Employee
    participant UI as Livewire UI
    participant Controller
    participant GPS
    participant Attendance
    participant WorkSchedule
    participant Database
    
    Employee->>UI: Click Check-in
    UI->>GPS: Request location
    GPS-->>UI: Coordinates
    UI->>Controller: checkIn(user_id, coordinates)
    Controller->>WorkSchedule: getSchedule(user_id, today)
    WorkSchedule-->>Controller: Schedule data
    Controller->>Attendance: create(data)
    Attendance->>Attendance: calculateMetrics()
    Attendance->>Database: save()
    Database-->>Attendance: saved
    Attendance-->>Controller: attendance record
    Controller-->>UI: success
    UI-->>Employee: Check-in successful
```

### 4.3 Payroll Processing Sequence

```mermaid
sequenceDiagram
    actor HR
    participant UI
    participant Controller
    participant PayrollRun
    participant Employee
    participant Salary
    participant Transaction
    participant Overtime
    participant Tax
    participant Payslip
    participant Email
    
    HR->>UI: Create Payroll Run
    UI->>Controller: createPayrollRun(month)
    Controller->>PayrollRun: create(month)
    PayrollRun->>Employee: getAll()
    loop For each employee
        PayrollRun->>Salary: getSalary(employee)
        PayrollRun->>Transaction: getTransactions(employee, month)
        PayrollRun->>Overtime: getOvertime(employee, month)
        PayrollRun->>Tax: calculateTax(gross)
        PayrollRun->>Payslip: create(employee, calculations)
        Payslip->>Email: queue(payslip)
    end
    PayrollRun-->>Controller: completed
    Controller-->>UI: success
    UI-->>HR: Payroll processed
```

### 4.4 Job Application with AI Analysis Sequence

```mermaid
sequenceDiagram
    actor Candidate
    participant CareerPage
    participant Controller
    participant Applicant
    participant Storage
    participant N8n
    participant AI
    participant Database
    
    Candidate->>CareerPage: Fill application
    Candidate->>CareerPage: Upload resume
    CareerPage->>Controller: submitApplication(data, file)
    Controller->>Storage: store(resume)
    Storage-->>Controller: file_path
    Controller->>Applicant: create(data)
    Applicant->>Database: save()
    Controller->>N8n: POST /webhook (applicant_data)
    N8n->>AI: analyze(resume)
    AI-->>N8n: scores
    N8n->>Controller: POST /callback (scores)
    Controller->>Applicant: update(scores)
    Applicant->>Database: save()
    Controller-->>CareerPage: success
    CareerPage-->>Candidate: Application submitted
```

### 4.5 Task Timer Sequence

```mermaid
sequenceDiagram
    actor Employee
    participant UI
    participant Task
    participant TimeLog
    participant Database
    
    Employee->>UI: Click Start Timer
    UI->>Task: startTimer(user_id)
    Task->>Task: Check if already running
    alt Not running
        Task->>Task: Set timer_running = true
        Task->>Task: Set timer_started_at = now
        Task->>TimeLog: create(task_id, user_id, started_at)
        Task->>Database: save()
        Database-->>Task: saved
        Task-->>UI: Timer started
        UI-->>Employee: Timer running
    else Already running
        Task-->>UI: Already running
        UI-->>Employee: Timer already active
    end
    
    Note over Employee,Database: Later...
    
    Employee->>UI: Click Pause Timer
    UI->>Task: pauseTimer()
    Task->>Task: Calculate duration
    Task->>Task: Add to total_time_seconds
    Task->>Task: Set timer_running = false
    Task->>TimeLog: update(ended_at, duration)
    Task->>Database: save()
    Database-->>Task: saved
    Task-->>UI: Timer paused
    UI-->>Employee: Timer stopped
```

---

## 5. State Diagrams

### 5.1 Task Status State Diagram

```mermaid
stateDiagram-v2
    [*] --> ToDo: Create Task
    
    ToDo --> InProgress: Start Work
    InProgress --> Review: Submit for Review
    Review --> InProgress: Request Changes
    Review --> Done: Approve
    InProgress --> Done: Complete
    
    ToDo --> Cancelled: Cancel
    InProgress --> Cancelled: Cancel
    Review --> Cancelled: Cancel
    
    Done --> [*]
    Cancelled --> [*]
    
    note right of InProgress
        Timer can be running
        Time tracking active
    end note
    
    note right of Done
        Timer auto-stops
        Calculate final metrics
    end note
```

### 5.2 Applicant Status State Diagram

```mermaid
stateDiagram-v2
    [*] --> New: Submit Application
    
    New --> Reviewing: HR Reviews
    Reviewing --> Shortlisted: Pass Initial Review
    Reviewing --> Rejected: Fail Review
    
    Shortlisted --> Interview: Schedule Interview
    Interview --> Hired: Pass Interview
    Interview --> Rejected: Fail Interview
    Interview --> Reviewing: Need More Review
    
    Hired --> [*]
    Rejected --> [*]
    
    note right of New
        AI analysis triggered
        Ranking score calculated
    end note
    
    note right of Shortlisted
        Top candidates
        Ready for interview
    end note
```

### 5.3 Payroll Run Status State Diagram

```mermaid
stateDiagram-v2
    [*] --> Draft: Create Payroll Run
    
    Draft --> Draft: Add/Edit Payslips
    Draft --> Approved: HR Approves
    Draft --> Cancelled: Cancel
    
    Approved --> Paid: Process Payment
    Approved --> Draft: Revert to Draft
    
    Paid --> [*]
    Cancelled --> [*]
    
    note right of Draft
        Payslips can be modified
        Calculations can be adjusted
    end note
    
    note right of Approved
        Payslips locked
        Ready for payment
    end note
    
    note right of Paid
        Payment completed
        Payslips sent to employees
    end note
```

### 5.4 Document Access State Diagram

```mermaid
stateDiagram-v2
    [*] --> CheckPermission: User Requests Document
    
    CheckPermission --> CheckFolder: Has Document Permission?
    CheckFolder --> CheckInherit: Has Folder Permission?
    CheckInherit --> GrantAccess: Permission Found
    CheckInherit --> DenyAccess: No Permission
    
    GrantAccess --> LogAccess: Log Action
    LogAccess --> ReturnDocument: Return Document
    ReturnDocument --> [*]
    
    DenyAccess --> LogDenial: Log Denial
    LogDenial --> Return403: Return 403 Error
    Return403 --> [*]
    
    note right of CheckPermission
        Check document-level permissions first
    end note
    
    note right of CheckFolder
        Check folder-level permissions
        Permissions can be inherited
    end note
```

### 5.5 Attendance Calculation State Diagram

```mermaid
stateDiagram-v2
    [*] --> CheckIn: Employee Checks In
    
    CheckIn --> GetSchedule: Get Work Schedule
    GetSchedule --> CheckAbsent: Has Check-in?
    
    CheckAbsent --> MarkAbsent: No Check-in
    CheckAbsent --> CalculateLate: Has Check-in
    
    CalculateLate --> CheckGrace: Compare with Start Time
    CheckGrace --> MarkLate: After Grace Period
    CheckGrace --> MarkOnTime: Within Grace Period
    
    MarkLate --> WaitCheckout
    MarkOnTime --> WaitCheckout
    MarkAbsent --> [*]
    
    WaitCheckout --> CheckOut: Employee Checks Out
    CheckOut --> CalculateEarly: Compare with End Time
    CalculateEarly --> MarkEarlyLeave: Before End Time
    CalculateEarly --> CalculateOvertime: After End Time
    
    MarkEarlyLeave --> CalculateTotal
    CalculateOvertime --> CalculateTotal
    
    CalculateTotal --> SaveRecord: Calculate Total Hours
    SaveRecord --> [*]
    
    note right of CheckGrace
        Grace period default: 15 minutes
        Configurable per company
    end note
    
    note right of CalculateOvertime
        Overtime = Total Hours - Expected Hours
    end note
```

---

## 6. Deployment Architecture

### 6.1 Production Deployment Diagram

```mermaid
graph TB
    subgraph "Client Devices"
        Desktop[Desktop Browser]
        Mobile[Mobile Browser]
    end
    
    subgraph "CDN Layer"
        CDN[CloudFlare CDN]
    end
    
    subgraph "Load Balancer"
        LB[Nginx Load Balancer]
    end
    
    subgraph "Application Servers"
        App1[Laravel App Server 1]
        App2[Laravel App Server 2]
        App3[Laravel App Server 3]
    end
    
    subgraph "WebSocket Server"
        Reverb[Laravel Reverb Server]
    end
    
    subgraph "Queue Workers"
        Worker1[Queue Worker 1]
        Worker2[Queue Worker 2]
    end
    
    subgraph "Database Cluster"
        DBMaster[(MySQL Master)]
        DBSlave1[(MySQL Slave 1)]
        DBSlave2[(MySQL Slave 2)]
    end
    
    subgraph "Cache Layer"
        Redis[(Redis Cache)]
    end
    
    subgraph "File Storage"
        S3[AWS S3 Bucket]
    end
    
    subgraph "External Services"
        N8n[N8n Automation]
        SMTP[Email Service]
    end
    
    Desktop --> CDN
    Mobile --> CDN
    CDN --> LB
    LB --> App1
    LB --> App2
    LB --> App3
    
    App1 --> DBMaster
    App2 --> DBMaster
    App3 --> DBMaster
    
    App1 --> DBSlave1
    App2 --> DBSlave2
    App3 --> DBSlave1
    
    App1 --> Redis
    App2 --> Redis
    App3 --> Redis
    
    App1 --> S3
    App2 --> S3
    App3 --> S3
    
    App1 --> Reverb
    App2 --> Reverb
    App3 --> Reverb
    
    Worker1 --> DBMaster
    Worker2 --> DBMaster
    Worker1 --> S3
    Worker2 --> S3
    
    App1 --> N8n
    Worker1 --> SMTP
    Worker2 --> SMTP
    
    DBMaster -.Replication.-> DBSlave1
    DBMaster -.Replication.-> DBSlave2
```

### 6.2 Development Environment

```mermaid
graph TB
    subgraph "Developer Machine"
        Code[Source Code]
        Composer[Composer]
        NPM[NPM]
        Artisan[Artisan CLI]
    end
    
    subgraph "Local Services"
        LocalDB[(MySQL Local)]
        LocalRedis[(Redis Local)]
        LocalMail[Mailhog]
    end
    
    subgraph "Development Server"
        DevServer[php artisan serve]
        Vite[Vite Dev Server]
        Queue[Queue Worker]
    end
    
    Code --> Composer
    Code --> NPM
    Composer --> DevServer
    NPM --> Vite
    
    DevServer --> LocalDB
    DevServer --> LocalRedis
    DevServer --> LocalMail
    
    Artisan --> LocalDB
    Queue --> LocalDB
```

### 6.3 CI/CD Pipeline

```mermaid
graph LR
    subgraph "Development"
        Dev[Developer]
        Git[Git Repository]
    end
    
    subgraph "CI/CD Pipeline"
        Trigger[Webhook Trigger]
        Test[Run Tests]
        Build[Build Assets]
        Deploy[Deploy]
    end
    
    subgraph "Staging"
        StagingServer[Staging Server]
    end
    
    subgraph "Production"
        ProdServer[Production Server]
    end
    
    Dev -->|Push Code| Git
    Git -->|Trigger| Trigger
    Trigger --> Test
    Test -->|Pass| Build
    Build --> Deploy
    Deploy -->|Auto| StagingServer
    StagingServer -->|Manual Approval| ProdServer
```

---

## Document End

**Note**: All Mermaid diagrams in this document can be rendered using any Mermaid-compatible viewer or editor. Copy the code blocks and paste them into:
- Mermaid Live Editor: https://mermaid.live
- GitHub (supports Mermaid in markdown)
- VS Code with Mermaid extension
- Any documentation tool that supports Mermaid
