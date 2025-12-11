<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('iso_standards', function (Blueprint $table) {
            $table->id();
            $table->string('code')->nullable(); // ISO 9001
            $table->string('name_ar');
            $table->string('name_en')->nullable();
            $table->string('category_ar')->nullable();
            $table->string('category_en')->nullable();
            $table->text('description_ar')->nullable();
            $table->text('description_en')->nullable();
            $table->text('benefits_ar')->nullable();
            $table->text('benefits_en')->nullable();
            $table->json('implementation_steps_ar')->nullable();
            $table->json('implementation_steps_en')->nullable();
            $table->integer('training_duration_hours')->default(0);
            $table->decimal('certification_fee', 10, 2)->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('iso_standards');
    }
};
