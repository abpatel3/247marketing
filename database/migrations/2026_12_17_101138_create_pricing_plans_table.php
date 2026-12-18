<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pricing_plans', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('billing_cycle', 20)->default('annual');
            $table->boolean('is_recommended')->default(false);
            $table->string('price', 50);
            $table->string('period', 50)->default('/ year');
            $table->string('gst_note')->default('+ 18% GST applicable');
            $table->text('description');
            $table->json('features');
            $table->string('cta_text', 80)->default('Get it now');
            $table->string('cta_url')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pricing_plans');
    }
};
