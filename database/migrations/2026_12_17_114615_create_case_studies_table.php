<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('case_studies', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->unique();
            $table->string('badge', 80);
            $table->string('title');
            $table->text('subtitle');
            $table->string('hero_image')->nullable();
            $table->text('intro')->nullable();
            $table->json('sections')->nullable();
            $table->string('workflows_heading')->nullable();
            $table->text('workflows_intro')->nullable();
            $table->json('workflows')->nullable();
            $table->string('cta_title')->default('Automate Your Business at Scale');
            $table->text('cta_description')->nullable();
            $table->string('faq_heading')->default('Frequently Asked Questions');
            $table->text('faq_subtitle')->nullable();
            $table->string('faq_box_title')->default('Need a custom workflow?');
            $table->text('faq_box_desc')->nullable();
            $table->json('faqs')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('case_studies');
    }
};
