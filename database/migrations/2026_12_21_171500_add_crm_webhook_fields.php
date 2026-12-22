<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('site_settings', function (Blueprint $table) {
            $table->boolean('crm_webhook_enabled')->default(false)->after('instagram_url');
            $table->string('crm_webhook_url', 500)->nullable()->after('crm_webhook_enabled');
            $table->text('crm_webhook_headers')->nullable()->after('crm_webhook_url');
            $table->longText('crm_webhook_body_template')->nullable()->after('crm_webhook_headers');
        });

        Schema::table('contact_inquiries', function (Blueprint $table) {
            $table->string('crm_status', 20)->nullable()->after('ip_address');
            $table->text('crm_response')->nullable()->after('crm_status');
        });
    }

    public function down(): void
    {
        Schema::table('site_settings', function (Blueprint $table) {
            $table->dropColumn([
                'crm_webhook_enabled',
                'crm_webhook_url',
                'crm_webhook_headers',
                'crm_webhook_body_template',
            ]);
        });

        Schema::table('contact_inquiries', function (Blueprint $table) {
            $table->dropColumn(['crm_status', 'crm_response']);
        });
    }
};
