<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * 
     * Drops 5 unused payroll-related tables that have no Model,
     * Controller, Route, or View usage anywhere in the codebase.
     */
    public function up(): void
    {
        Schema::dropIfExists('payroll_calculations');
        Schema::dropIfExists('payslip_approvals');
        Schema::dropIfExists('payroll_imports');
        Schema::dropIfExists('payroll_settings');
        Schema::dropIfExists('payroll_adjustments');
    }

    /**
     * Reverse the migrations.
     * 
     * Recreates the dropped tables with their original structure.
     */
    public function down(): void
    {
        // Payroll Calculations (حسابات الرواتب المفصلة)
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

        // Payslip Approvals (اعتمادات كشوف الرواتب)
        Schema::create('payslip_approvals', function (Blueprint $table) {
            $table->id();
            $table->foreignId('payslip_id')->constrained()->onDelete('cascade');
            $table->foreignId('approved_by')->constrained('users')->onDelete('cascade');
            $table->string('action'); // approved, rejected, sent
            $table->text('notes')->nullable();
            $table->timestamps();
        });

        // Payroll Import History (سجل الاستيراد من Excel)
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

        // Payroll Settings (إعدادات الرواتب)
        Schema::create('payroll_settings', function (Blueprint $table) {
            $table->id();
            $table->string('key')->unique();
            $table->text('value')->nullable();
            $table->string('type')->default('string'); // string, number, boolean, json
            $table->text('description')->nullable();
            $table->timestamps();
        });

        // Payroll Adjustments (تعديلات الرواتب)
        Schema::create('payroll_adjustments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('payslip_id')->constrained()->onDelete('cascade');
            $table->enum('type', ['bonus', 'deduction', 'reimbursement', 'correction']);
            $table->string('description');
            $table->decimal('amount', 12, 2);
            $table->foreignId('approved_by')->nullable()->constrained('users')->onDelete('set null');
            $table->timestamp('approved_at')->nullable();
            $table->timestamps();
        });
    }
};
