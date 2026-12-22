<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('site_settings', function (Blueprint $table) {
            $table->string('pricing_source', 20)->default('manual')->after('crm_webhook_body_template');
            $table->string('pricing_api_url', 500)->default('https://clients.247marketing.in/api/v1/pricing')->after('pricing_source');
        });
    }

    public function down(): void
    {
        Schema::table('site_settings', function (Blueprint $table) {
            $table->dropColumn(['pricing_source', 'pricing_api_url']);
        });
    }
};
