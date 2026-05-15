<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('onboarding_template_items', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('template_id')->index();
            $table->string('title');
            $table->text('description')->nullable();
            $table->boolean('is_required')->default(true);
            $table->unsignedSmallInteger('order')->default(0);
            $table->timestamps();

            $table->foreign('template_id')->references('id')->on('onboarding_templates')->onDelete('cascade');
        });
    }

    public function down()
    {
        Schema::dropIfExists('onboarding_template_items');
    }
};
