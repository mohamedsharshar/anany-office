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
        Schema::create('investment_opportunities', function (Blueprint $table) {
            $table->id();
            $table->string('title_ar');
            $table->string('title_en')->nullable();
            $table->string('slug')->unique();
            $table->text('description_ar')->nullable();
            $table->text('description_en')->nullable();
            $table->longText('full_analysis_ar')->nullable();
            $table->longText('full_analysis_en')->nullable();
            $table->string('sector_ar')->nullable();
            $table->string('sector_en')->nullable();
            $table->string('investment_type')->nullable(); // hospital, industrial...
            $table->decimal('initial_investment', 20, 2)->nullable();
            $table->decimal('expected_roi_percentage', 8, 2)->nullable();
            $table->decimal('roi_period_years', 8, 2)->nullable();
            $table->string('risk_level')->default('medium'); // low, medium, high
            $table->string('featured_image')->nullable();
            $table->json('gallery')->nullable();
            $table->json('financial_summary')->nullable(); // key metrics
            $table->boolean('is_featured')->default(false);
            $table->boolean('is_active')->default(true);
            $table->timestamp('published_at')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('investment_opportunities');
    }
};
