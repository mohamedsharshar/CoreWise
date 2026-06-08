# Security Documentation - Corewise System

## Overview
This document outlines the security measures, best practices, and guidelines implemented in the HR Management System.

---

## System Capacity

### Users Scale
- **Recommended Maximum**: 10,000 active users
- **Maximum Concurrent Users**: 1,000 users
- **Number of Companies**: Unlimited (Multi-tenant support)
- **Users per Company**: Unlimited

### Database Performance
- **Database Type**: MySQL 8.0+
- **Maximum Records**: 10 million records
- **Response Time**: Less than 200ms for simple queries
- **Backup**: Daily automatic

---

## File Management System

### Total Storage Capacity
- **Default Storage**: Unlimited (depends on server)
- **Recommended Storage**: 100 GB - 1 TB
- **Storage Type**: Local Storage / Cloud Storage (S3 Compatible)
- **Storage Path**: `storage/app/public/`

### Upload Limits

#### Maximum File Size per Upload
- **General Documents**: 10 MB (10,240 KB)
- **Resumes**: 5 MB (5,120 KB)
- **OCR Files (PDF/Images)**: 20 MB (20,480 KB)
- **Leave Attachments**: 5 MB (5,120 KB)
- **PHP Maximum**: 50 MB (configurable)

#### Supported File Types
**Documents:**
- PDF, DOC, DOCX
- XLS, XLSX
- PPT, PPTX
- TXT

**Images:**
- JPG, JPEG, PNG, GIF, WEBP
- BMP, TIFF (OCR only)

**Compressed Files:**
- ZIP, RAR

#### Multiple Upload Limits
- **Number of Files in OCR**: Up to 5 files at once
- **Maximum POST Size**: 50 MB
- **Maximum Execution Time**: 300 seconds (5 minutes)
- **Memory Limit**: 256 MB

### PHP File Settings
```ini
upload_max_filesize = 50M
post_max_size = 50M
max_execution_time = 300
memory_limit = 256M
```

### File Security
- **File Type Validation**: MIME type validation
- **Extension Checking**: Whitelist approach
- **Virus Protection**: Recommended (ClamAV)
- **Encryption**: Optional for sensitive files
- **Access Logging**: Full tracking of all operations

--- Authentication & Authorization

### Authentication Methods
- Session-based authentication for web users
- OTP (One-Time Password) verification for sensitive operations
- Role-based access control (RBAC) using Spatie Laravel Permission

### User Roles
- **HR**: Full access to HR management features
- **Employee**: Limited access to personal data and assigned tasks
- **Admin**: System-wide administrative privileges

### Session Management
- Secure session handling with HTTP-only cookies
- Session timeout configuration
- CSRF protection on all state-changing requests

## Middleware Security

### Implemented Middleware
1. **SecurityHeaders**: Adds security headers (CSP, X-Frame-Options, etc.)
2. **SanitizeInput**: Sanitizes user input to prevent XSS attacks
3. **VerifyCsrfToken**: CSRF token verification
4. **ThrottleRequests**: Rate limiting to prevent brute force attacks
5. **CheckHrRole**: Role-based access control
6. **EnsureEmployeeSession**: Employee session validation
7. **EnsureHrSession**: HR session validation

## Data Protection

### Sensitive Data Handling
- Passwords hashed using bcrypt
- Personal information encrypted at rest
- Secure file upload validation
- Document access logging

### File Upload Security
- File type validation
- File size limits
- Virus scanning (recommended)
- Secure storage paths
- Access control on uploaded files

## API Security

### N8N Integration
- API key authentication
- Request validation
- Rate limiting
- Secure webhook endpoints

### Input Validation
- Server-side validation for all inputs
- Type checking and sanitization
- SQL injection prevention through Eloquent ORM
- XSS prevention through output escaping

## Database Security

### Best Practices
- Parameterized queries (Eloquent ORM)
- Least privilege principle for database users
- Regular backups
- Encrypted connections

## Logging & Monitoring

### Security Logging
- Document access logs
- Authentication attempts
- Failed login tracking
- Suspicious activity monitoring

### Audit Trail
- Document modifications tracked
- User action logging
- Change history for sensitive data

## Compliance

### Data Privacy
- GDPR considerations
- Data retention policies
- Right to be forgotten implementation
- Data export capabilities

### Document Security
- Access control lists (ACL)
- Document encryption
- Secure sharing mechanisms
- Expiration dates for shared links

## Security Headers

### Implemented Headers
```
Content-Security-Policy: default-src 'self'
X-Frame-Options: SAMEORIGIN
X-Content-Type-Options: nosniff
Referrer-Policy: strict-origin-when-cross-origin
Permissions-Policy: geolocation=(), microphone=(), camera=()
```

## Vulnerability Management

### Regular Updates
- Keep Laravel and dependencies updated
- Monitor security advisories
- Apply security patches promptly

### Security Testing
- Regular penetration testing
- Automated security scans
- Code review for security issues

## Incident Response

### Reporting Security Issues
If you discover a security vulnerability, please email: [security@company.com]

### Response Process
1. Acknowledge receipt within 24 hours
2. Investigate and assess severity
3. Develop and test fix
4. Deploy patch
5. Notify affected users if necessary

## Best Practices for Developers

### Code Security
- Never commit sensitive data (API keys, passwords)
- Use environment variables for configuration
- Validate and sanitize all user input
- Use prepared statements for database queries
- Implement proper error handling without exposing sensitive information

### Authentication
- Enforce strong password policies
- Implement multi-factor authentication where appropriate
- Use secure session management
- Implement account lockout after failed attempts

### Authorization
- Follow principle of least privilege
- Check permissions on every request
- Use middleware for route protection
- Validate user permissions in controllers

## Configuration Security

### Environment Variables
- Keep .env file secure and never commit to version control
- Use strong, unique keys for APP_KEY
- Rotate secrets regularly
- Use different credentials for each environment

### Production Checklist
- [ ] Debug mode disabled (APP_DEBUG=false)
- [ ] HTTPS enforced
- [ ] Security headers configured
- [ ] Rate limiting enabled
- [ ] Error logging configured
- [ ] Database credentials secured
- [ ] File permissions set correctly
- [ ] Backup strategy implemented

## Third-Party Integrations

### Security Considerations
- Validate all external API responses
- Use HTTPS for all external communications
- Implement timeout mechanisms
- Log all external API calls
- Monitor for unusual activity

## Maintenance

### Regular Security Tasks
- Review access logs weekly
- Update dependencies monthly
- Security audit quarterly
- Penetration testing annually
- Review and update security policies

## Contact

For security concerns or questions, contact:
- Security Team: [security@company.com]
- Emergency: [emergency-contact]

---

**Last Updated**: February 2026
**Version**: 1.0


---

## User Roles & Permissions

### 1. Employee Role
**Permissions:**
- View personal dashboard
- Manage attendance (check-in/check-out)
- Request leaves
- View personal documents
- Use chat system
- View assigned tasks
- View personal salary and transactions

**Restrictions:**
- Cannot view other employees' data
- Cannot access system settings
- Cannot manage job applicants
- Cannot view administrative reports

### 2. HR Role
**Permissions:**
- All Employee permissions +
- View HR dashboard
- Manage all employees
- View and edit employee documents
- Manage Applicant Tracking System (ATS)
- Review leave requests
- Manage payroll and financial transactions
- View reports and statistics
- Manage attendance for all employees

**Restrictions:**
- Cannot modify core system settings
- Cannot delete company
- Cannot manage admin permissions

### 3. Admin/Super-Admin Role
**Permissions:**
- All HR permissions +
- Manage complete system settings
- Manage companies
- Create and delete users
- Modify roles and permissions
- Access all records and reports
- Manage backups
- Monitor system performance

**Restrictions:**
- Must login from special admin page
- All sensitive operations are logged in Audit Log

---

## Case Studies

### Case Study 1: Employee View

**Scenario:**
Employee named "Ahmed Mohamed" works in Marketing Department

**Dashboard:**
- Leave Balance: 15 annual days, 10 sick days
- Today's Attendance: Checked in at 9:00 AM
- Pending Tasks: 3 tasks
- Unread Messages: 2 messages

**Available Actions:**
1. Check out
2. Request leave
3. View personal documents (contract, certificates)
4. Chat with colleagues
5. View monthly salary

**Restrictions:**
- Cannot see other employees' data
- Cannot access applicants page
- Cannot modify company settings

---

### Case Study 2: HR View

**Scenario:**
HR employee "Sara Ahmed" manages 50 employees

**HR Dashboard:**
- Total Employees: 50
- Present Today: 45
- Pending Leave Requests: 3
- New Applicants: 12
- Expired Documents: 2

**Available Actions:**
1. **Employee Management:**
   - View all employees list
   - Add new employee
   - Edit employee data
   - Upload documents for employees

2. **Applicant Tracking System (ATS):**
   - View all applicants
   - Review resumes
   - Update applicant status (accepted/rejected/under review)
   - Send notifications to applicants

3. **Attendance Management:**
   - View attendance records for all employees
   - Edit check-in/check-out times
   - Review leave requests
   - Approve or reject requests

4. **Payroll Management:**
   - View all employees' salaries
   - Add financial transactions
   - Create monthly payslips
   - View financial reports

5. **Documents:**
   - Upload documents for employees
   - Categorize documents by type
   - Track expired documents
   - Manage access permissions

**Practical Example:**
```
Situation: Employee submitted leave request for 3 days

HR Steps:
1. Login to HR Dashboard
2. Navigate to "Leave Requests"
3. Review request and check leave balance
4. Verify no conflict with other tasks
5. Approve request
6. Automatic notification sent to employee
7. Days deducted from leave balance
```

---

### Case Study 3: Admin View

**Scenario:**
System Admin "Mohamed Ali" manages 3 companies on the platform

**Admin Dashboard:**
- Number of Companies: 3
- Total Users: 150
- Storage Used: 45 GB / 100 GB
- Performance Rate: 98%
- Last Backup: 2 hours ago

**Available Actions:**
1. **Company Management:**
   - Add new company
   - Edit company data
   - Generate join codes
   - Delete company (with all data)

2. **User Management:**
   - View all users across companies
   - Assign roles and permissions
   - Create HR accounts
   - Disable/enable accounts

3. **System Settings:**
   - Configure attendance settings
   - Payroll and tax settings
   - Email configuration
   - Security settings

4. **Monitoring & Reports:**
   - View system logs
   - Monitor performance
   - Usage reports
   - Security analysis

5. **Backup:**
   - Create manual backup
   - Schedule automatic backups
   - Restore data
   - Export data

**Practical Example:**
```
Situation: New company wants to join the platform

Admin Steps:
1. Login from special admin page
2. Navigate to "Company Management"
3. Add new company:
   - Company Name: "Advanced Tech Company"
   - Email: info@techco.com
   - Expected Employees: 30
4. Generate unique join code
5. Create HR account for company:
   - Name: "HR Manager"
   - Email: hr@techco.com
   - Role: HR
6. Send login credentials to company
7. Configure company-specific attendance settings
8. Activate account
```

**Special Permissions:**
- Access all data across companies
- Modify database settings
- Manage external integrations (N8N, APIs)
- Review security logs
- Manage backups

---

## Session Management

### Session Settings
- **Session Duration**: 120 minutes (2 hours)
- **Storage Type**: Database
- **Encryption**: Disabled (for performance)
- **Cookies**: HTTP-only, Secure (HTTPS)
- **SameSite**: Lax
- **CSRF Protection**: Enabled

### Session Security
- Automatic Session ID regeneration after login
- Automatic termination of old sessions
- Track IP Address and User Agent
- Prevent Session Fixation attacks

---

## Security Middleware

### Implemented Middleware
1. **SecurityHeaders**: Add security headers
2. **SanitizeInput**: Clean inputs from XSS
3. **VerifyCsrfToken**: Verify CSRF token
4. **ThrottleRequests**: Rate limiting
5. **CheckHrRole**: Verify HR permissions
6. **EnsureEmployeeSession**: Verify employee session
7. **EnsureHrSession**: Verify HR session

### Rate Limiting
- **Login**: 5 attempts per minute
- **HR Login**: 3 attempts per minute
- **Registration**: 3 attempts per minute
- **Password Reset**: 5 attempts per minute
- **Send OTP**: 2 attempts per minute

---

## Quick Comparison Table

| Feature | Employee | HR | Admin |
|---------|----------|-----|-------|
| View Personal Dashboard | ✅ | ✅ | ✅ |
| View HR Dashboard | ❌ | ✅ | ✅ |
| Manage Personal Attendance | ✅ | ✅ | ✅ |
| Manage Others' Attendance | ❌ | ✅ | ✅ |
| View Personal Documents | ✅ | ✅ | ✅ |
| View Others' Documents | ❌ | ✅ | ✅ |
| Manage ATS | ❌ | ✅ | ✅ |
| Manage Payroll | ❌ | ✅ | ✅ |
| Manage Companies | ❌ | ❌ | ✅ |
| System Settings | ❌ | ❌ | ✅ |
| View Reports | ❌ | ✅ | ✅ |
| Backup Management | ❌ | ❌ | ✅ |

---

**Last Updated**: February 2026
**Version**: 2.0
**Language**: English
