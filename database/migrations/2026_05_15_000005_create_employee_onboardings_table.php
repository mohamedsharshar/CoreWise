<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('employee_onboardings', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('company_id')->nullable()->index();
            $table->unsignedBigInteger('employee_id')->index();
            $table->unsignedBigInteger('template_id')->nullable()->index();
            $table->string('type')->default('onboarding')->index(); // onboarding, offboarding
            $table->string('status')->default('pending')->index(); // pending, in_progress, completed, cancelled
            $table->date('start_date')->nullable();
            $table->date('completed_date')->nullable();
            $table->unsignedBigInteger('assigned_by')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->foreign('employee_id')->references('id')->on('users')->onDelete('cascade');
            $table->foreign('template_id')->references('id')->on('onboarding_templates')->onDelete('set null');
        });
    }

    public function down()
    {
        Schema::dropIfExists('employee_onboardings');
    }
};
