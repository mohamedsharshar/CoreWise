# HR Genie - Project Documentation

This folder contains comprehensive documentation for the HR Genie Human Resource Management System.

## 📚 Documentation Files

### 1. PROJECT_DOCUMENTATION_AR.md (Arabic)
**التوثيق الكامل للمشروع بالعربية**

Complete project documentation in Arabic covering:
- نظرة عامة على المشروع (Project Overview)
- التقنيات المستخدمة وأسباب اختيارها (Technologies Used and Why)
- البنية المعمارية (Architecture)
- الميزات الرئيسية (Key Features)
- قاعدة البيانات MySQL (Database Design)
- الأمان والحماية (Security)
- الأداء والتحسين (Performance)
- البيئة والإعداد (Environment Setup)
- الأوامر المخصصة (Custom Commands)
- الاستضافة والنشر (Hosting and Deployment)

**Target Audience**: Arabic-speaking stakeholders, developers, and project reviewers

---

### 2. SRS_DOCUMENT.md (English)
**Software Requirements Specification**

Formal SRS document in English including:
- Introduction and Scope
- Overall Description
- System Features (detailed functional requirements)
- External Interface Requirements
- System Requirements
- Non-Functional Requirements
- Database Requirements
- Appendices

**Target Audience**: Technical team, project managers, QA team, stakeholders

**Standards**: Follows IEEE 830-1998 SRS standard

---

### 3. SOFTWARE_DESIGN.md (English)
**Software Design Document with Mermaid Diagrams**

Complete software design with visual diagrams:
- System Architecture
- Database Design (ERD)
- Component Design
- Sequence Diagrams
- State Diagrams
- Deployment Architecture

**All diagrams are in Mermaid format** - can be rendered in:
- GitHub (native support)
- Mermaid Live Editor: https://mermaid.live
- VS Code with Mermaid extension
- Any Mermaid-compatible tool

**Target Audience**: Developers, architects, technical leads

---

## 🎯 Purpose

These documents serve multiple purposes:

1. **Graduation Project Defense**: Comprehensive documentation for academic presentation
2. **Development Reference**: Technical guide for development team
3. **Stakeholder Communication**: Clear explanation of system capabilities
4. **Maintenance Guide**: Reference for future maintenance and updates
5. **Onboarding**: Help new team members understand the system

---

## 📖 How to Use

### For Graduation Project Defense

1. **Start with**: `PROJECT_DOCUMENTATION_AR.md` - explains everything in Arabic
2. **Reference**: `SRS_DOCUMENT.md` - formal requirements specification
3. **Visualize**: `SOFTWARE_DESIGN.md` - show architecture diagrams

### For Development

1. **Understand Requirements**: Read `SRS_DOCUMENT.md`
2. **Understand Design**: Study `SOFTWARE_DESIGN.md`
3. **Implementation Details**: Refer to `PROJECT_DOCUMENTATION_AR.md`

### For Stakeholders

1. **Arabic Speakers**: `PROJECT_DOCUMENTATION_AR.md`
2. **English Speakers**: `SRS_DOCUMENT.md` (sections 1-3)
3. **Visual Overview**: `SOFTWARE_DESIGN.md` (diagrams)

---

## 🔍 Key Topics Covered

### Technologies Explained

Each document explains WHY specific technologies were chosen:

- **Laravel 12**: Why this framework?
- **MySQL**: Why not PostgreSQL or MongoDB?
- **Livewire**: Why not Vue.js or React?
- **Tailwind CSS**: Why not Bootstrap?
- **N8n**: Why this automation platform?
- **Laravel Reverb**: Why WebSocket?

### System Features

Detailed coverage of all modules:
- ✅ Applicant Tracking System (ATS) with AI
- ✅ Attendance Management with GPS
- ✅ Payroll Processing with Tax Calculation
- ✅ Document Management with OCR
- ✅ Task Management with Time Tracking
- ✅ Real-time Chat and Notifications
- ✅ Calendar and Events
- ✅ Employee Self-Service Portal

### Architecture

Multiple architectural views:
- High-level system architecture
- MVC pattern implementation
- Layered architecture
- Component design
- Database schema
- Deployment architecture

---

## 🎨 Viewing Mermaid Diagrams

### Option 1: GitHub
Simply view `SOFTWARE_DESIGN.md` on GitHub - diagrams render automatically

### Option 2: Mermaid Live Editor
1. Go to https://mermaid.live
2. Copy any diagram code from `SOFTWARE_DESIGN.md`
3. Paste into the editor
4. View and export as PNG/SVG

### Option 3: VS Code
1. Install "Markdown Preview Mermaid Support" extension
2. Open `SOFTWARE_DESIGN.md`
3. Click "Open Preview" (Ctrl+Shift+V)

### Option 4: Online Markdown Viewers
- https://dillinger.io (supports Mermaid)
- https://stackedit.io (supports Mermaid)

---

## 📋 Document Structure

### PROJECT_DOCUMENTATION_AR.md
```
1. نظرة عامة
2. التقنيات المستخدمة
3. الميزات الرئيسية
4. قاعدة البيانات
5. الأمان
6. الأداء
7. البيئة والإعداد
8. الأوامر
9. الاستضافة
10. الخلاصة
```

### SRS_DOCUMENT.md
```
1. Introduction
2. Overall Description
3. System Features
4. External Interface Requirements
5. System Requirements
6. Non-Functional Requirements
7. Database Requirements
8. Appendices
```

### SOFTWARE_DESIGN.md
```
1. System Architecture
2. Database Design
3. Component Design
4. Sequence Diagrams
5. State Diagrams
6. Deployment Architecture
```

---

## 🎓 For Graduation Project Discussion

### Expected Questions and Answers

All documents include answers to common questions:

**Q: Why Laravel?**
- See: PROJECT_DOCUMENTATION_AR.md - Section 1.1
- See: SRS_DOCUMENT.md - Section 8.1

**Q: Why MySQL?**
- See: PROJECT_DOCUMENTATION_AR.md - Section 4.1
- See: SRS_DOCUMENT.md - Section 7.1

**Q: How does the system ensure data security?**
- See: PROJECT_DOCUMENTATION_AR.md - Section 5
- See: SRS_DOCUMENT.md - Section 6.4

**Q: How does the attendance calculation work?**
- See: PROJECT_DOCUMENTATION_AR.md - Section 3.2
- See: SOFTWARE_DESIGN.md - Section 3.1 & 5.5

**Q: How does the payroll system work?**
- See: PROJECT_DOCUMENTATION_AR.md - Section 3.3
- See: SOFTWARE_DESIGN.md - Section 3.2 & 4.3

**Q: What is the system architecture?**
- See: SOFTWARE_DESIGN.md - Section 1

**Q: How is the database designed?**
- See: SOFTWARE_DESIGN.md - Section 2

---

## 📊 Diagrams Included

### System Architecture Diagrams
- High-level architecture
- MVC pattern
- Layered architecture

### Database Diagrams
- Entity Relationship Diagram (ERD)
- Database schema
- Table relationships

### Component Diagrams
- Attendance management
- Payroll processing
- ATS system
- Task management
- Document management

### Sequence Diagrams
- User login flow
- Attendance check-in flow
- Payroll processing flow
- Job application with AI flow
- Task timer flow

### State Diagrams
- Task status states
- Applicant status states
- Payroll run states
- Document access states
- Attendance calculation states

### Deployment Diagrams
- Production deployment
- Development environment
- CI/CD pipeline

---

## 🔧 Technical Details

### Technologies Stack

| Component | Technology | Version |
|-----------|------------|---------|
| Backend | Laravel | 12.x |
| Language | PHP | 8.3+ |
| Database | MySQL | 5.7+ |
| Frontend | Livewire | 4.1 |
| CSS | Tailwind CSS | 3.1 |
| Build Tool | Vite | 7.0 |
| WebSocket | Laravel Reverb | 1.0 |
| Auth | Laravel Breeze | 2.3 |
| Permissions | Spatie Permission | 6.24 |

### System Requirements

**Server**:
- PHP 8.3+
- MySQL 5.7+
- 2GB RAM minimum
- 20GB storage

**Client**:
- Modern browser (Chrome 90+, Firefox 88+, Safari 14+)
- JavaScript enabled
- 1280x720 minimum resolution

---

## 📝 Notes

### Document Maintenance

These documents should be updated when:
- New features are added
- Architecture changes
- Technology stack updates
- Requirements change

### Version Control

All documentation is version controlled with the code:
- Track changes in Git
- Review documentation in pull requests
- Keep docs in sync with code

### Feedback

For questions or suggestions about documentation:
- Create an issue in the repository
- Contact the development team
- Submit a pull request with improvements

---

## 🌟 Quick Reference

### Most Important Sections

For **quick understanding**:
1. PROJECT_DOCUMENTATION_AR.md - Section 1 (Overview)
2. SOFTWARE_DESIGN.md - Section 1.1 (Architecture diagram)
3. SRS_DOCUMENT.md - Section 2.2 (Product Functions)

For **technical details**:
1. SOFTWARE_DESIGN.md - Section 2 (Database)
2. PROJECT_DOCUMENTATION_AR.md - Section 4 (Database)
3. SRS_DOCUMENT.md - Section 3 (Features)

For **implementation**:
1. PROJECT_DOCUMENTATION_AR.md - Section 7 (Setup)
2. SRS_DOCUMENT.md - Section 5 (Requirements)
3. SOFTWARE_DESIGN.md - Section 3 (Components)

---

## 📞 Support

For documentation-related questions:
- Review the FAQ sections in each document
- Check the glossary in SRS_DOCUMENT.md
- Refer to the appendices for additional information

---

**Last Updated**: 2024
**Version**: 1.0
**Status**: Complete

---

## 📄 License

This documentation is part of the HR Genie project and follows the same license as the main project (MIT License).
