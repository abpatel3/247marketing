<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('events', function (Blueprint $table) {
            $table->string('location_short', 120)->nullable()->after('location_meta');
            $table->string('booth_label', 120)->nullable()->after('location_short');
            $table->string('visitors_badge', 120)->nullable()->after('booth_label');
            $table->string('venue')->nullable()->after('visitors_badge');
            $table->text('overview')->nullable()->after('description');

            $table->boolean('show_takeaways')->default(false)->after('overview');
            $table->string('takeaways_heading')->default('Three Key Takeaways from the Showcase')->after('show_takeaways');
            $table->json('takeaways')->nullable()->after('takeaways_heading');

            $table->boolean('show_numbers')->default(false)->after('takeaways');
            $table->string('numbers_heading')->default('Expo by the Numbers')->after('show_numbers');
            $table->json('numbers')->nullable()->after('numbers_heading');

            $table->boolean('show_gallery')->default(false)->after('numbers');
            $table->string('gallery_heading')->default('Photos from the Event')->after('show_gallery');
            $table->json('gallery_images')->nullable()->after('gallery_heading');

            $table->string('sidebar_cta_title')->default('Missed us at the Event?')->after('gallery_images');
            $table->text('sidebar_cta_desc')->nullable()->after('sidebar_cta_title');
            $table->string('sidebar_cta_btn', 80)->default('Book a 1-on-1 Demo')->after('sidebar_cta_desc');
        });
    }

    public function down(): void
    {
        Schema::table('events', function (Blueprint $table) {
            $table->dropColumn([
                'location_short',
                'booth_label',
                'visitors_badge',
                'venue',
                'overview',
                'show_takeaways',
                'takeaways_heading',
                'takeaways',
                'show_numbers',
                'numbers_heading',
                'numbers',
                'show_gallery',
                'gallery_heading',
                'gallery_images',
                'sidebar_cta_title',
                'sidebar_cta_desc',
                'sidebar_cta_btn',
            ]);
        });
    }
};
