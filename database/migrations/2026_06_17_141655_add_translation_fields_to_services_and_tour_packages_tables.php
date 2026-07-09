<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('services', function (Blueprint $table) {
            $table->string('name_fr')->nullable()->after('name');
            $table->string('name_fil')->nullable()->after('name_fr');
            $table->string('name_ar')->nullable()->after('name_fil');

            $table->string('subtitle_fr')->nullable()->after('subtitle');
            $table->string('subtitle_fil')->nullable()->after('subtitle_fr');
            $table->string('subtitle_ar')->nullable()->after('subtitle_fil');

            $table->string('marketing_badge_fr')->nullable()->after('marketing_badge');
            $table->string('marketing_badge_fil')->nullable()->after('marketing_badge_fr');
            $table->string('marketing_badge_ar')->nullable()->after('marketing_badge_fil');

            $table->text('description_fr')->nullable()->after('description');
            $table->text('description_fil')->nullable()->after('description_fr');
            $table->text('description_ar')->nullable()->after('description_fil');

            $table->text('detailed_description_fr')->nullable()->after('detailed_description');
            $table->text('detailed_description_fil')->nullable()->after('detailed_description_fr');
            $table->text('detailed_description_ar')->nullable()->after('detailed_description_fil');
        });

        Schema::table('tour_packages', function (Blueprint $table) {
            $table->string('title_fr')->nullable()->after('title');
            $table->string('title_fil')->nullable()->after('title_fr');
            $table->string('title_ar')->nullable()->after('title_fil');

            $table->string('subtitle_fr')->nullable()->after('subtitle');
            $table->string('subtitle_fil')->nullable()->after('subtitle_fr');
            $table->string('subtitle_ar')->nullable()->after('subtitle_fil');

            $table->text('description_fr')->nullable()->after('description');
            $table->text('description_fil')->nullable()->after('description_fr');
            $table->text('description_ar')->nullable()->after('description_fil');

            $table->text('long_description_fr')->nullable()->after('long_description');
            $table->text('long_description_fil')->nullable()->after('long_description_fr');
            $table->text('long_description_ar')->nullable()->after('long_description_fil');

            $table->string('destination_fr')->nullable()->after('destination');
            $table->string('destination_fil')->nullable()->after('destination_fr');
            $table->string('destination_ar')->nullable()->after('destination_fil');

            $table->text('highlights_fr')->nullable()->after('highlights');
            $table->text('highlights_fil')->nullable()->after('highlights_fr');
            $table->text('highlights_ar')->nullable()->after('highlights_fil');

            $table->text('itinerary_fr')->nullable()->after('itinerary');
            $table->text('itinerary_fil')->nullable()->after('itinerary_fr');
            $table->text('itinerary_ar')->nullable()->after('itinerary_fil');

            $table->text('inclusions_fr')->nullable()->after('inclusions');
            $table->text('inclusions_fil')->nullable()->after('inclusions_fr');
            $table->text('inclusions_ar')->nullable()->after('inclusions_fil');

            $table->text('exclusions_fr')->nullable()->after('exclusions');
            $table->text('exclusions_fil')->nullable()->after('exclusions_fr');
            $table->text('exclusions_ar')->nullable()->after('exclusions_fil');
        });
    }

    public function down(): void
    {
        Schema::table('services', function (Blueprint $table) {
            $table->dropColumn([
                'name_fr',
                'name_fil',
                'name_ar',
                'subtitle_fr',
                'subtitle_fil',
                'subtitle_ar',
                'marketing_badge_fr',
                'marketing_badge_fil',
                'marketing_badge_ar',
                'description_fr',
                'description_fil',
                'description_ar',
                'detailed_description_fr',
                'detailed_description_fil',
                'detailed_description_ar',
            ]);
        });

        Schema::table('tour_packages', function (Blueprint $table) {
            $table->dropColumn([
                'title_fr',
                'title_fil',
                'title_ar',
                'subtitle_fr',
                'subtitle_fil',
                'subtitle_ar',
                'description_fr',
                'description_fil',
                'description_ar',
                'long_description_fr',
                'long_description_fil',
                'long_description_ar',
                'destination_fr',
                'destination_fil',
                'destination_ar',
                'highlights_fr',
                'highlights_fil',
                'highlights_ar',
                'itinerary_fr',
                'itinerary_fil',
                'itinerary_ar',
                'inclusions_fr',
                'inclusions_fil',
                'inclusions_ar',
                'exclusions_fr',
                'exclusions_fil',
                'exclusions_ar',
            ]);
        });
    }
};