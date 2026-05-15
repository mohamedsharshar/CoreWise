<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('employee_onboarding_tasks', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('employee_onboarding_id')->index();
            $table->unsignedBigInteger('template_item_id')->nullable()->index();
            $table->string('title');
            $table->text('description')->nullable();
            $table->boolean('is_required')->default(true);
            $table->boolean('is_completed')->default(false);
            $table->timestamp('completed_at')->nullable();
            $table->unsignedBigInteger('completed_by')->nullable();
            $table->text('notes')->nullable();
            $table->unsignedSmallInteger('order')->default(0);
            $table->timestamps();

            $table->foreign('employee_onboarding_id')->references('id')->on('employee_onboardings')->onDelete('cascade');
            $table->foreign('template_item_id')->references('id')->on('onboarding_template_items')->onDelete('set null');
        });
    }

    public function down()
    {
        Schema::dropIfExists('employee_onboarding_tasks');
    }
};
