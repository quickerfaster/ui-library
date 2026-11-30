<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('whats_new_items', function (Blueprint $table) {
            $table->id();
            $table->string('version', 50);
            $table->string('title');
            $table->text('description');
            $table->string('icon', 100)->nullable();
            $table->integer('order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->index('version');
            $table->index('order');
        });

        Schema::create('whats_new_user_seen', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->string('version', 50);
            $table->timestamp('seen_at')->useCurrent();

            $table->unique(['user_id', 'version']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('whats_new_user_seen');
        Schema::dropIfExists('whats_new_items');
    }
};
