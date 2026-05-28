<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('statistics', function (Blueprint $table) {
            $table->string('type')->default('manual')->after('label'); // manual, auto
            $table->string('source_model')->nullable()->after('type'); // Model class name
            $table->string('calculation_method')->nullable()->after('source_model'); // count, sum, avg, etc.
            $table->string('suffix')->nullable()->after('value'); // +, K, M, etc.
        });
    }

    public function down(): void
    {
        Schema::table('statistics', function (Blueprint $table) {
            $table->dropColumn(['type', 'source_model', 'calculation_method', 'suffix']);
        });
    }
};
