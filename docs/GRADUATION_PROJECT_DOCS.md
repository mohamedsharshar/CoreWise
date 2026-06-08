# 🎓 Corewise - Graduation Project Documentation

## مستندات مشروع التخرج - Corewise

---

## 📚 الملفات الرئيسية للمشروع

### 1️⃣ التوثيق الكامل بالعربية
**📄 ملف: `PROJECT_DOCUMENTATION_AR.md`**

التوثيق الشامل للمشروع باللغة العربية يشمل:
- ✅ نظرة عامة على المشروع
- ✅ شرح مفصل لكل التقنيات المستخدمة ولماذا تم اختيارها
- ✅ MySQL - لماذا استخدمناها وليس قواعد بيانات أخرى
- ✅ Laravel - لماذا هذا الإطار بالتحديد
- ✅ جميع الميزات والوظائف
- ✅ البنية المعمارية
- ✅ الأمان والحماية
- ✅ خطوات التثبيت والنشر
- ✅ أسئلة وأجوبة متوقعة للمناقشة

**🎯 استخدمه في**: العرض التقديمي والمناقشة بالعربية

---

### 2️⃣ Software Requirements Specification (SRS)
**📄 ملف: `SRS_DOCUMENT.md`**

مستند المتطلبات الرسمي باللغة الإنجليزية يشمل:
- ✅ Introduction and Scope
- ✅ System Features (Functional Requirements)
- ✅ Non-Functional Requirements
- ✅ Database Requirements
- ✅ Security Requirements
- ✅ Performance Requirements
- ✅ Interface Requirements

**🎯 استخدمه في**: المستندات الرسمية والمراجع الأكاديمية

---

### 3️⃣ Software Design with Mermaid Charts
**📄 ملف: `SOFTWARE_DESIGN.md`**

التصميم البرمجي الكامل مع رسومات Mermaid:
- ✅ System Architecture Diagram
- ✅ Database ERD (Entity Relationship Diagram)
- ✅ Component Diagrams
- ✅ Sequence Diagrams
- ✅ State Diagrams
- ✅ Deployment Architecture

**🎯 استخدمه في**: عرض التصميم المعماري والرسومات

**🔧 كيفية عرض الرسومات**:
1. افتح الملف على GitHub (يعرض الرسومات تلقائياً)
2. أو استخدم: https://mermaid.live
3. أو VS Code مع إضافة Mermaid

---

## 🎯 دليل الاستخدام للمناقشة

### للعرض التقديمي (Presentation)

**الترتيب المقترح**:

1. **المقدمة** (5 دقائق)
   - اقرأ من: `PROJECT_DOCUMENTATION_AR.md` - القسم 1
   - اشرح: ما هو المشروع ولماذا مهم

2. **التقنيات المستخدمة** (10 دقائق)
   - اقرأ من: `PROJECT_DOCUMENTATION_AR.md` - القسم 1
   - اشرح: كل تقنية ولماذا اخترناها
   - **مهم جداً**: اشرح لماذا MySQL وليس غيرها

3. **البنية المعمارية** (10 دقائق)
   - اعرض من: `SOFTWARE_DESIGN.md` - Section 1
   - اعرض الرسومات البيانية
   - اشرح كيف تتفاعل المكونات

4. **قاعدة البيانات** (10 دقائق)
   - اعرض من: `SOFTWARE_DESIGN.md` - Section 2
   - اعرض ERD Diagram
   - اشرح العلاقات بين الجداول

5. **الميزات الرئيسية** (15 دقائق)
   - اقرأ من: `PROJECT_DOCUMENTATION_AR.md` - القسم 3
   - اشرح كل نظام:
     - نظام التوظيف (ATS)
     - نظام الحضور
     - نظام الرواتب
     - إدارة المستندات
     - إدارة المهام

6. **الأمان** (5 دقائق)
   - اقرأ من: `PROJECT_DOCUMENTATION_AR.md` - القسم 5
   - اشرح كيف نحمي البيانات

7. **الخلاصة** (5 دقائق)
   - اقرأ من: `PROJECT_DOCUMENTATION_AR.md` - القسم 10

---

### للإجابة على الأسئلة

#### ❓ لماذا استخدمت Laravel؟
**الإجابة في**: `PROJECT_DOCUMENTATION_AR.md` - القسم 1.1

**الإجابة المختصرة**:
- إطار عمل قوي وآمن
- يوفر أدوات متكاملة
- مجتمع ضخم وتوثيق ممتاز
- يسرع التطوير
- يضمن جودة الكود

---

#### ❓ لماذا MySQL وليس PostgreSQL أو MongoDB؟
**الإجابة في**: `PROJECT_DOCUMENTATION_AR.md` - القسم 4.1

**الإجابة المختصرة**:
- **ACID Compliance**: مهم جداً للمعاملات المالية (الرواتب)
- **العلاقات القوية**: Foreign Keys لضمان سلامة البيانات
- **DECIMAL Type**: دقة عالية للأموال (لا نستخدم Float)
- **الأداء**: ممتاز للقراءة والكتابة
- **الدعم**: متوفر في كل الاستضافات
- **المجتمع**: ضخم وتوثيق شامل
- **التكلفة**: مجاني ومفتوح المصدر

**مثال عملي**:
```sql
-- خطأ: استخدام FLOAT للأموال
FLOAT: 1500.50 * 0.1 = 150.04999999 ❌

-- صحيح: استخدام DECIMAL
DECIMAL(10,2): 1500.50 * 0.1 = 150.05 ✅
```

---

#### ❓ كيف يعمل نظام الحضور؟
**الإجابة في**: 
- `PROJECT_DOCUMENTATION_AR.md` - القسم 3.2
- `SOFTWARE_DESIGN.md` - Section 3.1 & 5.5

**الإجابة المختصرة**:
1. الموظف يسجل حضور (Check-in) مع GPS
2. النظام يحصل على جدول العمل
3. محرك القواعد يحسب:
   - التأخير (إذا بعد وقت البداية + فترة السماح)
   - المغادرة المبكرة (إذا قبل وقت الانصراف)
   - الوقت الإضافي (إذا أكثر من الساعات المتوقعة)
   - الغياب (إذا لم يسجل حضور)
4. كل شيء تلقائي!

---

#### ❓ كيف يعمل نظام الرواتب؟
**الإجابة في**:
- `PROJECT_DOCUMENTATION_AR.md` - القسم 3.3
- `SOFTWARE_DESIGN.md` - Section 3.2 & 4.3

**الإجابة المختصرة**:
1. الراتب الأساسي + البدلات + الوقت الإضافي = الإجمالي
2. الإجمالي - الخصومات - الضرائب - التأمينات = الصافي
3. كل شيء يحسب تلقائياً
4. يستخدم Transactions لضمان الدقة
5. يستخدم DECIMAL لدقة الأموال

---

#### ❓ كيف تضمن أمان البيانات؟
**الإجابة في**: `PROJECT_DOCUMENTATION_AR.md` - القسم 5

**الإجابة المختصرة**:
- تشفير كلمات المرور (Bcrypt)
- HTTPS للاتصال
- CSRF Protection
- SQL Injection Prevention
- XSS Protection
- Rate Limiting
- عزل بيانات الشركات
- سجل تدقيق كامل

---

#### ❓ ما هي البنية المعمارية؟
**الإجابة في**: `SOFTWARE_DESIGN.md` - Section 1

**اعرض الرسم البياني من الملف**

---

#### ❓ كيف صممت قاعدة البيانات؟
**الإجابة في**: `SOFTWARE_DESIGN.md` - Section 2

**اعرض ERD Diagram من الملف**

---

## 📊 الرسومات البيانية المتوفرة

جميع الرسومات في ملف `SOFTWARE_DESIGN.md`:

### 1. System Architecture
- High-level architecture
- MVC pattern
- Layered architecture

### 2. Database Design
- Entity Relationship Diagram (ERD)
- Database schema
- Table relationships

### 3. Component Diagrams
- Attendance management component
- Payroll processing component
- ATS component
- Task management component
- Document management component

### 4. Sequence Diagrams
- User login sequence
- Attendance check-in sequence
- Payroll processing sequence
- Job application with AI sequence
- Task timer sequence

### 5. State Diagrams
- Task status states
- Applicant status states
- Payroll run states
- Document access states
- Attendance calculation states

### 6. Deployment Architecture
- Production deployment
- Development environment
- CI/CD pipeline

---

## 🎨 كيفية عرض الرسومات

### الطريقة 1: GitHub
1. ارفع الملفات على GitHub
2. افتح `SOFTWARE_DESIGN.md`
3. الرسومات ستظهر تلقائياً

### الطريقة 2: Mermaid Live Editor
1. اذهب إلى: https://mermaid.live
2. انسخ كود أي رسم من `SOFTWARE_DESIGN.md`
3. الصقه في المحرر
4. احفظ كصورة PNG أو SVG

### الطريقة 3: VS Code
1. ثبت إضافة "Markdown Preview Mermaid Support"
2. افتح `SOFTWARE_DESIGN.md`
3. اضغط Ctrl+Shift+V

---

## 📋 قائمة التحقق للمناقشة

### قبل المناقشة

- [ ] قرأت `PROJECT_DOCUMENTATION_AR.md` كاملاً
- [ ] فهمت لماذا استخدمنا كل تقنية
- [ ] فهمت لماذا MySQL بالتحديد
- [ ] راجعت جميع الرسومات في `SOFTWARE_DESIGN.md`
- [ ] فهمت كيف يعمل نظام الحضور
- [ ] فهمت كيف يعمل نظام الرواتب
- [ ] فهمت البنية المعمارية
- [ ] فهمت تصميم قاعدة البيانات
- [ ] حضرت إجابات للأسئلة المتوقعة

### أثناء المناقشة

- [ ] ابدأ بنظرة عامة
- [ ] اشرح التقنيات ولماذا
- [ ] اعرض الرسومات البيانية
- [ ] اشرح الميزات الرئيسية
- [ ] كن واثقاً في إجاباتك
- [ ] ارجع للتوثيق عند الحاجة

---

## 💡 نصائح للمناقشة

### 1. كن واثقاً
- أنت تعرف المشروع أكثر من أي شخص
- التوثيق يحتوي على كل الإجابات
- تدرب على الإجابات قبل المناقشة

### 2. استخدم الرسومات
- الرسومات توضح أكثر من الكلام
- اعرض ERD عند الحديث عن قاعدة البيانات
- اعرض Architecture عند الحديث عن التصميم

### 3. اشرح "لماذا" وليس فقط "ماذا"
- لا تقل فقط "استخدمنا MySQL"
- قل "استخدمنا MySQL لأن..." واذكر الأسباب

### 4. أمثلة عملية
- عند الحديث عن DECIMAL vs FLOAT، أعط مثال
- عند الحديث عن Transactions، اشرح سيناريو الرواتب

### 5. كن صادقاً
- إذا لم تعرف إجابة، قل "سأراجع هذه النقطة"
- لا تخترع إجابات

---

## 📞 مراجع سريعة

### أهم الأقسام

**للفهم السريع**:
1. `PROJECT_DOCUMENTATION_AR.md` - القسم 1 (نظرة عامة)
2. `SOFTWARE_DESIGN.md` - Section 1.1 (رسم معماري)
3. `SRS_DOCUMENT.md` - Section 2.2 (الوظائف)

**للتفاصيل التقنية**:
1. `SOFTWARE_DESIGN.md` - Section 2 (قاعدة البيانات)
2. `PROJECT_DOCUMENTATION_AR.md` - القسم 4 (قاعدة البيانات)
3. `SRS_DOCUMENT.md` - Section 3 (الميزات)

**للتنفيذ**:
1. `PROJECT_DOCUMENTATION_AR.md` - القسم 7 (الإعداد)
2. `SRS_DOCUMENT.md` - Section 5 (المتطلبات)
3. `SOFTWARE_DESIGN.md` - Section 3 (المكونات)

---

## ✅ ملخص سريع للمشروع

### ما هو المشروع؟
نظام شامل لإدارة الموارد البشرية (HRMS) للشركات الصغيرة والمتوسطة

### التقنيات الرئيسية؟
- **Backend**: Laravel 12 + PHP 8.3
- **Database**: MySQL 5.7+
- **Frontend**: Livewire 4 + Tailwind CSS 3
- **Real-time**: Laravel Reverb (WebSocket)
- **AI**: N8n Automation

### الميزات الرئيسية؟
1. نظام توظيف ذكي (ATS) مع AI
2. إدارة حضور تلقائية مع GPS
3. معالجة رواتب مع حساب ضرائب
4. إدارة مستندات آمنة
5. إدارة مهام مع تتبع وقت
6. دردشة فورية
7. تقويم وفعاليات

### لماذا MySQL؟
- ACID للمعاملات المالية
- DECIMAL للدقة في الأموال
- علاقات قوية
- أداء ممتاز
- دعم واسع

---

## 🎓 بالتوفيق في المناقشة!

تذكر:
- ✅ أنت مستعد
- ✅ التوثيق شامل
- ✅ المشروع قوي
- ✅ ثق بنفسك

**Good Luck! 🍀**

---

**آخر تحديث**: 2026
**الإصدار**: 1.0
