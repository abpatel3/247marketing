<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('events', function (Blueprint $table) {
            $table->boolean('show_resources')->default(false)->after('gallery_images');
            $table->string('resources_heading')->default('Resources Shared at the Booth')->after('show_resources');
            $table->json('resources_items')->nullable()->after('resources_heading');
        });
    }

    public function down(): void
    {
        Schema::table('events', function (Blueprint $table) {
            $table->dropColumn([
                'show_resources',
                'resources_heading',
                'resources_items',
            ]);
        });
    }
};
