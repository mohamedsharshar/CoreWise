# 🚀 نظام الرواتب - دليل البدء السريع

## ✅ ما تم إنجازه

### 1. قاعدة البيانات
تم إنشاء 10 جداول:
- ✅ `salary_templates` - قوالب الرواتب
- ✅ `salary_allowances` - بدلات القوالب
- ✅ `salary_deductions` - خصومات القوالب
- ✅ `country_tax_rules` - قواعد الضرائب (7 دول)
- ✅ `employee_salaries` - رواتب الموظفين
- ✅ `employee_allowances` - بدلات الموظفين
- ✅ `employee_deductions` - خصومات الموظفين
- ✅ `payroll_runs` - دورات الرواتب الشهرية
- ✅ `payslips` - كشوف الرواتب
- ✅ `payroll_adjustments` - التعديلات

### 2. قواعد الضرائب
تم إضافة قوانين 7 دول:
- 🇪🇬 **مصر**: ضريبة تصاعدية 0-25% + تأمينات 14%
- 🇸🇦 **السعودية**: لا ضرائب + GOSI 10% + WPS
- 🇦🇪 **الإمارات**: لا ضرائب + تأمينات 5% + WPS
- 🇰🇼 **الكويت**: لا ضرائب + تأمينات 10.5%
- 🇶🇦 **قطر**: لا ضرائب + تأمينات 5% + WPS
- 🇧🇭 **البحرين**: لا ضرائب + تأمينات 7%
- 🇴🇲 **عُمان**: لا ضرائب + تأمينات 7%

### 3. Models
تم إنشاء:
- ✅ `SalaryTemplate`
- ✅ `EmployeeSalary`
- ✅ `CountryTaxRule`
- ✅ `PayrollRun`
- ✅ `Payslip`

### 4. Controllers
- ✅ `PayrollController`

---

## 🎯 المميزات الرئيسية

### 1. قوالب الرواتب (Salary Templates)
- إنشاء قوالب جاهزة حسب الوظيفة/القسم
- تحديد الراتب الأساسي + البدلات + الخصومات
- ربط القالب بدولة معينة (لتطبيق قوانينها)

### 2. Localized (حسب الدولة)
- قوانين ضرائب مختلفة لكل دولة
- نسب تأمينات مختلفة
- دعم WPS (السعودية، الإمارات، قطر)
- دعم GOSI (السعودية)

### 3. حساب تلقائي
- حساب الضريبة التصاعدية
- حساب التأمينات الاجتماعية
- حساب الراتب الصافي
- Gross-Up (حساب عكسي)

### 4. ربط مع الحضور
- خصم الغياب تلقائياً
- خصم التأخير
- إضافة الوقت الإضافي

### 5. كشوف رواتب احترافية
- كشف راتب مفصل لكل موظف
- تفاصيل البدلات والخصومات
- تحميل PDF
- إرسال بالبريد الإلكتروني

---

## 📋 مثال عملي - مصر

### إنشاء قالب راتب
```php
$template = SalaryTemplate::create([
    'name' => 'مدير مبيعات - مصر',
    'job_title' => 'Sales Manager',
    'department' => 'Sales',
    'country_code' => 'EG',
    'basic_salary' => 15000.00,
]);

// إضافة بدلات
$template->allowances()->create([
    'name' => 'بدل سكن',
    'type' => 'fixed',
    'amount' => 3000,
    'is_taxable' => true,
    'is_social_insurance' => true,
]);

$template->allowances()->create([
    'name' => 'بدل انتقال',
    'type' => 'fixed',
    'amount' => 1000,
    'is_taxable' => true,
    'is_social_insurance' => false,
]);
```

### تعيين راتب لموظف
```php
$salary = EmployeeSalary::create([
    'user_id' => $employee->id,
    'template_id' => $template->id,
    'basic_salary' => 15000,
    'gross_salary' => 19000, // 15000 + 3000 + 1000
    'net_salary' => 15500, // بعد الضرائب والتأمينات
    'total_allowances' => 4000,
    'income_tax' => 2100,
    'social_insurance' => 1400,
    'currency' => 'EGP',
    'effective_date' => now(),
]);
```

### إنشاء دورة رواتب
```php
$payrollRun = PayrollRun::create([
    'period' => '2026-02',
    'start_date' => '2026-02-01',
    'end_date' => '2026-02-28',
    'payment_date' => '2026-03-01',
    'status' => 'draft',
]);

// معالجة الدورة (حساب تلقائي)
$payrollRun->process();

// اعتماد الدورة
$payrollRun->approve(auth()->id());

// إرسال كشوف الرواتب
$payrollRun->sendPayslips();
```

---

## 🔐 الصلاحيات

### HR/Admin
```php
// في routes/web.php
Route::middleware(['auth', 'role:hr|admin'])->group(function () {
    Route::prefix('hr/payroll')->group(function () {
        Route::get('/templates', [PayrollController::class, 'templates']);
        Route::get('/employees', [PayrollController::class, 'employees']);
        Route::get('/runs', [PayrollController::class, 'runs']);
        Route::post('/runs/create', [PayrollController::class, 'createRun']);
        Route::post('/runs/{id}/approve', [PayrollController::class, 'approveRun']);
    });
});
```

### الموظفين
```php
Route::middleware(['auth'])->group(function () {
    Route::get('/payroll', [PayrollController::class, 'myPayroll']);
    Route::get('/payroll/{id}', [PayrollController::class, 'viewPayslip']);
    Route::get('/payroll/{id}/download', [PayrollController::class, 'downloadPayslip']);
});
```

---

## 📱 واجهة المستخدم

### Sidebar للموظفين
```html
<a href="/dashboard/payroll" class="sidebar-link">
    <i class="fa-solid fa-money-bill-wave"></i>
    <span>{{ __('payroll.my_salary') }}</span>
</a>
```

### Sidebar للـ HR
```html
<a href="/dashboard/hr/payroll" class="sidebar-link">
    <i class="fa-solid fa-money-check-dollar"></i>
    <span>{{ __('payroll.payroll_management') }}</span>
</a>
```

---

## 🧮 معادلات الحساب

### 1. الراتب الإجمالي
```
Gross = Basic + Allowances
```

### 2. التأمينات (مصر)
```
Insurance = min(Basic, 10900) × 14%
```

### 3. الضريبة (مصر - تصاعدية)
```
Annual Taxable = (Basic + Taxable Allowances) × 12

Tax Brackets:
0 - 15,000: 0%
15,001 - 30,000: 2.5%
30,001 - 45,000: 10%
45,001 - 60,000: 15%
60,001 - 200,000: 20%
200,001 - 400,000: 22.5%
400,001+: 25%

Monthly Tax = Annual Tax / 12
```

### 4. الراتب الصافي
```
Net = Gross - Tax - Insurance - Deductions
```

---

## 📊 مثال حساب كامل

**موظف في مصر**:
- الراتب الأساسي: 10,000 جنيه
- بدل سكن: 2,000 جنيه
- بدل انتقال: 500 جنيه

**الحسابات**:
```
1. Gross = 10,000 + 2,000 + 500 = 12,500 جنيه

2. Insurance = 10,000 × 14% = 1,400 جنيه

3. Annual Taxable = 12,500 × 12 = 150,000 جنيه
   Tax = 22,470 جنيه سنوياً
   Monthly Tax = 1,872.50 جنيه

4. Net = 12,500 - 1,400 - 1,872.50 = 9,227.50 جنيه
```

---

## 🎨 الألوان المقترحة

- **الراتب الأساسي**: أزرق (#3B82F6)
- **البدلات**: أخضر (#10B981)
- **الخصومات**: أحمر (#EF4444)
- **الضرائب**: برتقالي (#F59E0B)
- **التأمينات**: بنفسجي (#8B5CF6)
- **الراتب الصافي**: أخضر داكن (#059669)

---

## 📝 الخطوات التالية

1. **إنشاء واجهة قوالب الرواتب**
2. **إنشاء واجهة رواتب الموظفين**
3. **إنشاء واجهة دورات الرواتب**
4. **إنشاء صفحة كشف الراتب للموظف**
5. **إضافة محرك الحسابات**
6. **ربط مع نظام الحضور**
7. **إضافة التقارير**
8. **إضافة تصدير PDF/Excel**

---

## 🔗 الملفات المهمة

- 📄 `PAYROLL_SYSTEM_DOCUMENTATION.md` - التوثيق الكامل
- 📄 `database/migrations/2026_02_17_175404_create_payroll_system_tables.php` - Migration
- 📄 `database/seeders/CountryTaxRulesSeeder.php` - قواعد الضرائب
- 📄 `app/Http/Controllers/PayrollController.php` - Controller

---

**الحالة**: البنية الأساسية جاهزة ✅
**التالي**: بناء الواجهات والحسابات 🚧
