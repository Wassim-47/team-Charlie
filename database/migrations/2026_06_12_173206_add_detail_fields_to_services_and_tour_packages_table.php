<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('services', function (Blueprint $table) {
            $table->text('detailed_description')->nullable()->after('description');
            $table->string('marketing_badge')->nullable()->after('subtitle');
        });

        Schema::table('tour_packages', function (Blueprint $table) {
            $table->text('long_description')->nullable()->after('description');
            $table->text('itinerary')->nullable()->after('highlights');
            $table->text('inclusions')->nullable()->after('itinerary');
            $table->text('exclusions')->nullable()->after('inclusions');
        });
    }

    public function down(): void
    {
        Schema::table('services', function (Blueprint $table) {
            $table->dropColumn([
                'detailed_description',
                'marketing_badge',
            ]);
        });

        Schema::table('tour_packages', function (Blueprint $table) {
            $table->dropColumn([
                'long_description',
                'itinerary',
                'inclusions',
                'exclusions',
            ]);
        });
    }
};