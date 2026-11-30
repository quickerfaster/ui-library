<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('whats_new_items', function (Blueprint $table) {
            $table->unsignedBigInteger('company_id')->nullable()->after('version');
            $table->index('company_id');
        });
    }

    public function down(): void
    {
        Schema::table('whats_new_items', function (Blueprint $table) {
            $table->dropIndex(['company_id']);
            $table->dropColumn('company_id');
        });
    }
};