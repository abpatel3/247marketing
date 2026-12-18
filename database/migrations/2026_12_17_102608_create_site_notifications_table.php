<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('site_notifications', function (Blueprint $table) {
            $table->id();
            $table->boolean('is_active')->default(false);
            $table->string('type', 30)->default('warning');
            $table->string('badge_text', 60)->default('SYSTEM NOTICE');
            $table->text('message');
            $table->string('link_text', 80)->nullable();
            $table->string('link_url', 255)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('site_notifications');
    }
};
