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
        Schema::table('users', function (Blueprint $table) {
            // Personal Information
            $table->string('name_en')->nullable()->after('name');
            $table->string('avatar')->nullable()->after('email');
            $table->date('birth_date')->nullable();
            $table->string('nationality')->nullable();
            $table->enum('gender', ['male', 'female'])->nullable();
            $table->enum('marital_status', ['single', 'married', 'divorced', 'widowed'])->nullable();
            $table->string('national_id')->nullable();

            // Contact Information
            $table->string('phone')->nullable();
            $table->string('phone_secondary')->nullable();
            $table->string('linkedin')->nullable();

            // Address
            $table->string('city')->nullable();
            $table->string('district')->nullable();
            $table->string('street')->nullable();
            $table->string('building_number')->nullable();
            $table->string('zip_code')->nullable();
            $table->string('country')->nullable();

            // Job Information
            $table->string('job_title')->nullable();
            $table->string('job_title_en')->nullable();
            $table->string('department')->nullable();
            $table->string('employee_id')->nullable();
            $table->date('hire_date')->nullable();
            $table->enum('employment_type', ['full_time', 'part_time', 'contract', 'freelance'])->nullable();
            $table->enum('employment_status', ['active', 'on_leave', 'suspended', 'terminated'])->default('active');

            // Manager
            $table->foreignId('manager_id')->nullable()->constrained('users')->nullOnDelete();

            // Salary & Benefits (encrypted/protected)
            $table->decimal('salary', 12, 2)->nullable();
            $table->string('salary_currency', 3)->default('EGP');
            $table->integer('vacation_balance')->default(21);

            // Skills (JSON array)
            $table->json('skills')->nullable();

            // Additional
            $table->text('bio')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign(['manager_id']);
            $table->dropColumn([
                'name_en', 'avatar', 'birth_date', 'nationality', 'gender',
                'marital_status', 'national_id', 'phone', 'phone_secondary',
                'linkedin', 'city', 'district', 'street', 'building_number',
                'zip_code', 'country', 'job_title', 'job_title_en', 'department',
                'employee_id', 'hire_date', 'employment_type', 'employment_status',
                'manager_id', 'salary', 'salary_currency', 'vacation_balance',
                'skills', 'bio',
            ]);
        });
    }
};
