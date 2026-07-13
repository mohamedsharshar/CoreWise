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
        Schema::create('shifts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->constrained()->cascadeOnDelete();

            $table->string('name');
            $table->enum('shift_type', ['fixed', 'flexible'])->default('fixed'); // نوع الشيفت
            $table->string('color')->default('#00838f');

            $table->time('start_time');
            $table->time('end_time');
            $table->integer('expected_work_minutes'); // مدة الشيفت المحسوبة
            $table->boolean('is_overnight')->default(false);

            // فترات تسجيل الحضور والانصراف
            $table->integer('grace_before')->default(15);
            $table->integer('grace_after')->default(15);
            $table->integer('attendance_cutoff_minutes')->default(120); // حد السماح بتسجيل الحضور بعد بداية الشيفت

            // التأخير والانصراف المبكر
            $table->integer('late_grace_time')->default(15);
            $table->integer('early_leave_grace_time')->default(0);

            // الراحة
            $table->integer('break_duration')->default(0);

            // أيام العمل (باستخدام أرقام الأيام 0-6)
            $table->json('working_days')->nullable();

            // الإضافي
            $table->boolean('is_overtime_allowed')->default(true);

            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }



    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('shifts');
    }
};
