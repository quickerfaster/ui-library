<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('announcements', function (Blueprint $table) {
            // Drop the JSON column and re-add as unsignedBigInteger (nullable = all companies)
            $table->dropColumn('target_companies');
        });

        Schema::table('announcements', function (Blueprint $table) {
            $table->unsignedBigInteger('target_companies')->nullable()->after('target_roles');
        });
    }

    public function down(): void
    {
        Schema::table('announcements', function (Blueprint $table) {
            $table->dropColumn('target_companies');
        });

        Schema::table('announcements', function (Blueprint $table) {
            $table->json('target_companies')->nullable()->after('target_roles');
        });
    }
};