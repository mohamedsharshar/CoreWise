<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('disciplinary_actions', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('company_id')->nullable()->index();
            $table->unsignedBigInteger('employee_id')->index();
            $table->unsignedBigInteger('action_by')->nullable()->index();
            $table->string('action_type')->index(); // verbal_warning, written_warning, final_warning, suspension, termination
            $table->string('violation_type')->nullable()->index();
            $table->text('description');
            $table->string('status')->default('pending_acknowledgment')->index(); // pending_acknowledgment, acknowledged, disputed, closed
            $table->timestamp('acknowledged_at')->nullable();
            $table->text('employee_notes')->nullable();
            $table->integer('suspension_days')->nullable();
            $table->date('suspension_start_date')->nullable();
            $table->date('suspension_end_date')->nullable();
            $table->text('hr_notes')->nullable();
            $table->boolean('is_immediate')->default(false);
            $table->timestamps();
            $table->softDeletes();

            $table->foreign('employee_id')->references('id')->on('users')->onDelete('cascade');
        });
    }

    public function down()
    {
        Schema::dropIfExists('disciplinary_actions');
    }
};
