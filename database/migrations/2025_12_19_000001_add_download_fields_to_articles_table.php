<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('articles', function (Blueprint $table) {
            $table->string('downloadable_file')->nullable()->after('featured_image');
            $table->string('file_name')->nullable()->after('downloadable_file');
            $table->integer('download_count')->default(0)->after('views_count');
            $table->boolean('is_downloadable')->default(false)->after('is_featured');
        });
    }

    public function down(): void
    {
        Schema::table('articles', function (Blueprint $table) {
            $table->dropColumn(['downloadable_file', 'file_name', 'download_count', 'is_downloadable']);
        });
    }
};
