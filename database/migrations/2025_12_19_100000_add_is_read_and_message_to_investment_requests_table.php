<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('investment_requests', function (Blueprint $table) {
            $table->text('message')->nullable()->after('company');
            $table->string('ip_address')->nullable()->after('message');
            $table->boolean('is_read')->default(false)->after('ip_address');
        });
    }

    public function down(): void
    {
        Schema::table('investment_requests', function (Blueprint $table) {
            $table->dropColumn(['message', 'ip_address', 'is_read']);
        });
    }
};
