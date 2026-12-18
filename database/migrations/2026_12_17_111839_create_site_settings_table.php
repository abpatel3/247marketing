<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('site_settings', function (Blueprint $table) {
            $table->id();
            $table->string('login_url')->default('#footer');
            $table->string('register_url')->default('/contact');
            $table->string('book_demo_url')->default('/contact');
            $table->string('start_trial_url')->default('/contact');
            $table->string('support_email')->default('support@24x7marketing.in');
            $table->string('general_email')->default('contact@24x7marketing.in');
            $table->string('phone_number', 50)->default('+91 87993 13219');
            $table->text('address');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('site_settings');
    }
};
