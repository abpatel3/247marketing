<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('events', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('slug')->unique();
            $table->string('status_type', 20)->default('upcoming');
            $table->boolean('is_featured')->default(false);
            $table->string('badge', 80)->default('LIVE WEBINAR');
            $table->date('event_date');
            $table->string('time_label', 80)->nullable();
            $table->string('location_meta', 150)->nullable();
            $table->string('host_name', 120)->nullable();
            $table->string('host_note', 180)->nullable();
            $table->text('description');
            $table->string('image_path')->nullable();
            $table->string('cta_text', 80)->default('Register Now');
            $table->string('cta_url')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('events');
    }
};
