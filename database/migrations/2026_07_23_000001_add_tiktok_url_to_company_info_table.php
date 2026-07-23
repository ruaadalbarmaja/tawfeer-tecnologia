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
        if (Schema::hasTable('company_info') && !Schema::hasColumn('company_info', 'tiktok_url')) {
            Schema::table('company_info', function (Blueprint $table) {
                $table->string('tiktok_url')->nullable()->after('instagram_url');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasTable('company_info') && Schema::hasColumn('company_info', 'tiktok_url')) {
            Schema::table('company_info', function (Blueprint $table) {
                $table->dropColumn('tiktok_url');
            });
        }
    }
};
