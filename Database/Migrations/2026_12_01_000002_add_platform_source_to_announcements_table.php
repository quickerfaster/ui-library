<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('announcements', function (Blueprint $table) {
            $table->string('source', 20)->default('local')->after('id');
            $table->unsignedBigInteger('platform_announcement_id')->nullable()->after('source');
            $table->boolean('is_mandatory')->default(false)->after('is_active');

            $table->index('source');
            $table->index('platform_announcement_id');
        });
    }

    public function down(): void
    {
        Schema::table('announcements', function (Blueprint $table) {
            $table->dropIndex(['source']);
            $table->dropIndex(['platform_announcement_id']);
            $table->dropColumn('source');
            $table->dropColumn('platform_announcement_id');
            $table->dropColumn('is_mandatory');
        });
    }
};