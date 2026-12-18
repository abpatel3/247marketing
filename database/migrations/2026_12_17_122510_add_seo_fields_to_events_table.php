<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('events', function (Blueprint $table) {
            $table->longText('overview')->nullable()->change();
            $table->string('meta_title', 255)->nullable()->after('sidebar_cta_btn');
            $table->string('focus_keyword', 120)->nullable()->after('meta_title');
            $table->text('meta_description')->nullable()->after('focus_keyword');
            $table->string('meta_keywords', 255)->nullable()->after('meta_description');
            $table->string('canonical_url', 255)->nullable()->after('meta_keywords');
            $table->string('robots', 60)->default('index, follow')->after('canonical_url');
        });
    }

    public function down(): void
    {
        Schema::table('events', function (Blueprint $table) {
            $table->dropColumn([
                'meta_title',
                'focus_keyword',
                'meta_description',
                'meta_keywords',
                'canonical_url',
                'robots',
            ]);
        });
    }
};
