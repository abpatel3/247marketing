<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('case_studies', function (Blueprint $table) {
            $table->string('meta_title')->nullable()->after('faqs');
            $table->text('meta_description')->nullable()->after('meta_title');
            $table->string('focus_keyword')->nullable()->after('meta_description');
            $table->string('meta_keywords')->nullable()->after('focus_keyword');
            $table->string('canonical_url')->nullable()->after('meta_keywords');
            $table->string('robots', 50)->default('index, follow')->after('canonical_url');
        });
    }

    public function down(): void
    {
        Schema::table('case_studies', function (Blueprint $table) {
            $table->dropColumn([
                'meta_title',
                'meta_description',
                'focus_keyword',
                'meta_keywords',
                'canonical_url',
                'robots',
            ]);
        });
    }
};
