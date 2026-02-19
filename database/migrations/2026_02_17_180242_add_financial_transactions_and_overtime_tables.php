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
        // 1. Financial Transactions (المعاملات المالية)
        Schema::create('financial_transactions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('payroll_run_id')->nullable()->constrained()->onDelete('set null');
            $table->string('type'); // allowance, deduction, bonus, penalty
            $table->string('category'); // housing, transport, food, overtime, late, absent, etc.
            $table->string('name'); // اسم المعاملة
            $table->decimal('amount', 10, 2);
            $table->string('calculation_type')->default('inside_payroll'); // inside_payroll, outside_payroll
            $table->boolean('is_taxable')->default(true);
            $table->boolean('is_social_insurance')->default(true);
            $table->boolean('is_recurring')->default(false); // متكررة شهرياً؟
            $table->string('status')->default('pending'); // pending, approved, processed, cancelled
            $table->date('effective_date');
            $table->date('end_date')->nullable(); // للمعاملات المتكررة
            $table->text('notes')->nullable();
            $table->string('source')->default('manual'); // manual, imported, system
            $table->foreignId('created_by')->constrained('users')->onDelete('cascade');
            $table->foreignId('approved_by')->nullable()->constrained('users')->onDelete('set null');
            $table->timestamp('approved_at')->nullable();
            $table->timestamps();
            
            $table->index(['user_id', 'effective_date']);
            $table->index(['status', 'calculation_type']);
        });

        // 2. Overtime Records (سجلات الوقت الإضافي)
        Schema::create('overtime_records', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('payroll_run_id')->nullable()->constrained()->onDelete('set null');
            $table->date('overtime_date');
            $table->time('start_time')->nullable();
            $table->time('end_time')->nullable();
            $table->decimal('hours', 5, 2); // عدد الساعات
            $table->string('overtime_type')->default('regular'); // regular, holiday, weekend
            $table->decimal('rate_multiplier', 3, 2)->default(1.5); // معامل الضرب (1.5x, 2x, etc.)
            $table->decimal('hourly_rate', 10, 2); // سعر الساعة
            $table->decimal('total_amount', 10, 2); // المبلغ الإجمالي
            $table->string('status')->default('pending'); // pending, approved, processed, rejected
            $table->text('reason')->nullable();
            $table->text('notes')->nullable();
            $table->foreignId('created_by')->constrained('users')->onDelete('cascade');
            $table->foreignId('approved_by')->nullable()->constrained('users')->onDelete('set null');
            $table->timestamp('approved_at')->nullable();
            $table->timestamps();
            
            $table->index(['user_id', 'overtime_date']);
            $table->index('status');
        });

        // 3. Payroll Calculations (حسابات الرواتب المفصلة)
        Schema::create('payroll_calculations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('payroll_run_id')->constrained()->onDelete('cascade');
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('calculation_step'); // basic, allowances, deductions, tax, insurance, net
            $table->json('calculation_data'); // تفاصيل الحساب
            $table->decimal('amount', 10, 2);
            $table->text('notes')->nullable();
            $table->timestamps();
        });

        // 4. Payslip Approvals (اعتمادات كشوف الرواتب)
        Schema::create('payslip_approvals', function (Blueprint $table) {
            $table->id();
            $table->foreignId('payslip_id')->constrained()->onDelete('cascade');
            $table->foreignId('approved_by')->constrained('users')->onDelete('cascade');
            $table->string('action'); // approved, rejected, sent
            $table->text('notes')->nullable();
            $table->timestamps();
        });

        // 5. Payroll Import History (سجل الاستيراد من Excel)
        Schema::create('payroll_imports', function (Blueprint $table) {
            $table->id();
            $table->string('file_name');
            $table->string('file_path');
            $table->string('import_type'); // financial_transactions, overtime, adjustments
            $table->integer('total_rows')->default(0);
            $table->integer('successful_rows')->default(0);
            $table->integer('failed_rows')->default(0);
            $table->json('errors')->nullable();
            $table->string('status')->default('processing'); // processing, completed, failed
            $table->foreignId('imported_by')->constrained('users')->onDelete('cascade');
            $table->timestamps();
        });

        // 6. Payroll Settings (إعدادات الرواتب)
        Schema::create('payroll_settings', function (Blueprint $table) {
            $table->id();
            $table->string('key')->unique();
            $table->text('value')->nullable();
            $table->string('type')->default('string'); // string, number, boolean, json
            $table->text('description')->nullable();
            $table->timestamps();
        });

        // إضافة حقول جديدة لجدول payroll_runs
        Schema::table('payroll_runs', function (Blueprint $table) {
            $table->string('branch')->nullable()->after('period'); // الفرع
            $table->string('department')->nullable()->after('branch'); // القسم
            $table->boolean('include_pending_transactions')->default(false)->after('status');
            $table->boolean('move_pending_to_next_month')->default(false)->after('include_pending_transactions');
            $table->json('calculation_summary')->nullable()->after('notes'); // ملخص الحسابات
            $table->foreignId('calculated_by')->nullable()->constrained('users')->onDelete('set null')->after('approved_by');
            $table->timestamp('calculated_at')->nullable()->after('approved_at');
        });

        // إضافة حقول جديدة لجدول payslips
        Schema::table('payslips', function (Blueprint $table) {
            $table->json('financial_transactions')->nullable()->after('deductions_breakdown'); // المعاملات المالية
            $table->decimal('total_bonuses', 10, 2)->default(0)->after('overtime_amount');
            $table->decimal('total_penalties', 10, 2)->default(0)->after('total_bonuses');
            $table->boolean('is_approved')->default(false)->after('status');
            $table->boolean('is_locked')->default(false)->after('is_approved'); // مقفل من التعديل
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('payslips', function (Blueprint $table) {
            $table->dropColumn([
                'financial_transactions',
                'total_bonuses',
                'total_penalties',
                'is_approved',
                'is_locked',
            ]);
        });

        Schema::table('payroll_runs', function (Blueprint $table) {
            $table->dropColumn([
                'branch',
                'department',
                'include_pending_transactions',
                'move_pending_to_next_month',
                'calculation_summary',
                'calculated_by',
                'calculated_at',
            ]);
        });

        Schema::dropIfExists('payroll_settings');
        Schema::dropIfExists('payroll_imports');
        Schema::dropIfExists('payslip_approvals');
        Schema::dropIfExists('payroll_calculations');
        Schema::dropIfExists('overtime_records');
        Schema::dropIfExists('financial_transactions');
    }
};
