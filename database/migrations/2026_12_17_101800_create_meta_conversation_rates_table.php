<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('meta_conversation_rates', function (Blueprint $table) {
            $table->id();
            $table->string('title')->default('META CONVERSATION RATES');
            $table->string('subtitle')->default('Marketing, Utility & Authentication – Additional Charges Applicable.');
            $table->string('authentication_rate', 30)->default('₹0.12');
            $table->string('utility_rate', 30)->default('₹0.12');
            $table->string('marketing_rate', 30)->default('₹0.87');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('meta_conversation_rates');
    }
};
