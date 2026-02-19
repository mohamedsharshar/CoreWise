<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // 1. Salary Package Templates (قوالب الرواتب)
        Schema::create('salary_templates', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // اسم القالب (مثال: "مدير مبيعات - مصر")
            $table->string('job_title')->nullable(); // المسمى الوظيفي
            $table->string('department')->nullable(); // القسم
            $table->string('country_code', 2)->default('EG'); // كود الدولة (EG, SA, AE, etc.)
            $table->decimal('basic_salary', 10, 2); // الراتب الأساسي
            $table->text('description')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        // 2. Allowances (البدلات)
        Schema::create('salary_allowances', function (Blueprint $table) {
            $table->id();
            $table->foreignId('template_id')->constrained('salary_templates')->onDelete('cascade');
            $table->string('name'); // اسم البدل (مثال: "بدل سكن")
            $table->string('type')->default('fixed'); // fixed, percentage
            $table->decimal('amount', 10, 2); // المبلغ أو النسبة
            $table->boolean('is_taxable')->default(true); // خاضع للضريبة؟
            $table->boolean('is_social_insurance')->default(true); // خاضع للتأمينات؟
            $table->timestamps();
        });

        // 3. Deductions (الخصومات)
        Schema::create('salary_deductions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('template_id')->constrained('salary_templates')->onDelete('cascade');
            $table->string('name'); // اسم الخصم (مثال: "تأمينات اجتماعية")
            $table->string('type')->default('fixed'); // fixed, percentage
            $table->decimal('amount', 10, 2); // المبلغ أو النسبة
            $table->boolean('is_mandatory')->default(false); // إلزامي؟
            $table->timestamps();
        });

        // 4. Country Tax Rules (قواعد الضرائب حسب الدولة)
        Schema::create('country_tax_rules', function (Blueprint $table) {
            $table->id();
            $table->string('country_code', 2); // EG, SA, AE, etc.
            $table->string('country_name');
            $table->decimal('tax_threshold', 10, 2)->default(0); // الحد الأدنى المعفى من الضريبة
            $table->json('tax_brackets'); // شرائح الضريبة (JSON)
            $table->decimal('social_insurance_employee', 5, 2)->default(0); // نسبة تأمينات الموظف
            $table->decimal('social_insurance_employer', 5, 2)->default(0); // نسبة تأمينات صاحب العمل
            $table->boolean('has_wps')->default(false); // يدعم WPS؟
            $table->boolean('has_gosi')->default(false); // يدعم GOSI؟
            $table->text('notes')->nullable();
            $table->timestamps();
        });

        // 5. Employee Salaries (رواتب الموظفين)
        Schema::create('employee_salaries', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('template_id')->nullable()->constrained('salary_templates')->onDelete('set null');
            $table->decimal('basic_salary', 10, 2);
            $table->decimal('gross_salary', 10, 2); // الراتب الإجمالي
            $table->decimal('net_salary', 10, 2); // الراتب الصافي
            $table->decimal('total_allowances', 10, 2)->default(0);
            $table->decimal('total_deductions', 10, 2)->default(0);
            $table->decimal('income_tax', 10, 2)->default(0);
            $table->decimal('social_insurance', 10, 2)->default(0);
            $table->string('currency', 3)->default('EGP');
            $table->string('payment_method')->default('bank_transfer'); // bank_transfer, cash, wps
            $table->string('bank_name')->nullable();
            $table->string('bank_account')->nullable();
            $table->string('iban')->nullable();
            $table->date('effective_date'); // تاريخ السريان
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        // 6. Employee Allowances (بدلات الموظف)
        Schema::create('employee_allowances', function (Blueprint $table) {
            $table->id();
            $table->foreignId('employee_salary_id')->constrained()->onDelete('cascade');
            $table->string('name');
            $table->string('type')->default('fixed');
            $table->decimal('amount', 10, 2);
            $table->boolean('is_taxable')->default(true);
            $table->boolean('is_social_insurance')->default(true);
            $table->timestamps();
        });

        // 7. Employee Deductions (خصومات الموظف)
        Schema::create('employee_deductions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('employee_salary_id')->constrained()->onDelete('cascade');
            $table->string('name');
            $table->string('type')->default('fixed');
            $table->decimal('amount', 10, 2);
            $table->boolean('is_mandatory')->default(false);
            $table->timestamps();
        });

        // 8. Payroll Runs (دورات الرواتب الشهرية)
        Schema::create('payroll_runs', function (Blueprint $table) {
            $table->id();
            $table->string('period'); // مثال: "2026-02"
            $table->date('start_date');
            $table->date('end_date');
            $table->date('payment_date');
            $table->string('status')->default('draft'); // draft, processing, approved, paid
            $table->decimal('total_gross', 12, 2)->default(0);
            $table->decimal('total_net', 12, 2)->default(0);
            $table->decimal('total_tax', 12, 2)->default(0);
            $table->decimal('total_insurance', 12, 2)->default(0);
            $table->integer('employee_count')->default(0);
            $table->foreignId('approved_by')->nullable()->constrained('users')->onDelete('set null');
            $table->timestamp('approved_at')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
        });

        // 9. Payslips (كشوف الرواتب)
        Schema::create('payslips', function (Blueprint $table) {
            $table->id();
            $table->foreignId('payroll_run_id')->constrained()->onDelete('cascade');
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('employee_salary_id')->constrained()->onDelete('cascade');
            $table->string('payslip_number')->unique();
            $table->decimal('basic_salary', 10, 2);
            $table->decimal('total_allowances', 10, 2)->default(0);
            $table->decimal('total_deductions', 10, 2)->default(0);
            $table->decimal('gross_salary', 10, 2);
            $table->decimal('income_tax', 10, 2)->default(0);
            $table->decimal('social_insurance', 10, 2)->default(0);
            $table->decimal('net_salary', 10, 2);
            $table->json('allowances_breakdown'); // تفاصيل البدلات
            $table->json('deductions_breakdown'); // تفاصيل الخصومات
            $table->integer('working_days')->default(0);
            $table->integer('absent_days')->default(0);
            $table->integer('late_days')->default(0);
            $table->decimal('overtime_hours', 5, 2)->default(0);
            $table->decimal('overtime_amount', 10, 2)->default(0);
            $table->decimal('late_deduction', 10, 2)->default(0);
            $table->decimal('absent_deduction', 10, 2)->default(0);
            $table->string('status')->default('pending'); // pending, sent, viewed
            $table->timestamp('sent_at')->nullable();
            $table->timestamp('viewed_at')->nullable();
            $table->timestamps();
        });

        // 10. Payroll Adjustments (تعديلات الرواتب)
        Schema::create('payroll_adjustments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('payroll_run_id')->nullable()->constrained()->onDelete('cascade');
            $table->string('type'); // bonus, deduction, adjustment
            $table->string('reason');
            $table->decimal('amount', 10, 2);
            $table->boolean('is_recurring')->default(false);
            $table->date('effective_date');
            $table->foreignId('created_by')->constrained('users')->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payroll_adjustments');
        Schema::dropIfExists('payslips');
        Schema::dropIfExists('payroll_runs');
        Schema::dropIfExists('employee_deductions');
        Schema::dropIfExists('employee_allowances');
        Schema::dropIfExists('employee_salaries');
        Schema::dropIfExists('country_tax_rules');
        Schema::dropIfExists('salary_deductions');
        Schema::dropIfExists('salary_allowances');
        Schema::dropIfExists('salary_templates');
    }
};
