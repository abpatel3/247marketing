<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('promotional_popups', function (Blueprint $table) {
            $table->id();
            $table->boolean('is_active')->default(false);
            $table->string('image_path')->nullable();
            $table->string('form_title')->default('Claim Your Offer');
            $table->string('form_subtitle')->default('Share your details and our team will reach out to you shortly.');
            $table->string('thank_you_title')->default('Thank You!');
            $table->string('thank_you_message')->default('We have received your details. Our team will contact you shortly.');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('promotional_popups');
    }
};
