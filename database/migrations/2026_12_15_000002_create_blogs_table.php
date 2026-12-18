<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('blogs', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('slug')->unique();
            $table->string('category')->index();
            $table->string('read_time')->default('5 min read');
            $table->date('published_at')->nullable();
            $table->text('excerpt');
            $table->string('image')->nullable();
            $table->json('intro')->nullable();
            $table->json('sections')->nullable();
            $table->string('cta_title')->default('Personalize at Scale');
            $table->text('cta_desc')->nullable();
            $table->boolean('is_featured')->default(false);
            $table->boolean('is_published')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('blogs');
    }
};
