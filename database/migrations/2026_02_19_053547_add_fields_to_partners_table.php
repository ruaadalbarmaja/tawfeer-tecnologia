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
        Schema::table('partners', function (Blueprint $table) {
            $table->string('name')->nullable()->after('id');
            $table->text('description')->nullable()->after('logo');
            $table->string('website')->nullable()->after('description');
        });

        // Rename column separately for SQLite compatibility
        Schema::table('partners', function (Blueprint $table) {
            $table->renameColumn('image', 'logo');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('partners', function (Blueprint $table) {
            $table->dropColumn(['name', 'description', 'website']);
            $table->renameColumn('logo', 'image');
        });
    }
};
