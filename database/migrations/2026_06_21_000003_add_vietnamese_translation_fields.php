<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $serviceFields = [
            'name' => 'string',
            'subtitle' => 'string',
            'marketing_badge' => 'string',
            'description' => 'text',
            'detailed_description' => 'text',
        ];

        Schema::table('services', function (Blueprint $table) use ($serviceFields) {
            foreach ($serviceFields as $field => $type) {
                $column = $field . '_vi';
                if (! Schema::hasColumn('services', $column)) {
                    $type === 'string'
                        ? $table->string($column)->nullable()
                        : $table->text($column)->nullable();
                }
            }
        });

        $packageFields = [
            'title' => 'string',
            'subtitle' => 'string',
            'description' => 'text',
            'long_description' => 'text',
            'destination' => 'string',
            'highlights' => 'text',
            'itinerary' => 'text',
            'inclusions' => 'text',
            'exclusions' => 'text',
        ];

        Schema::table('tour_packages', function (Blueprint $table) use ($packageFields) {
            foreach ($packageFields as $field => $type) {
                $column = $field . '_vi';
                if (! Schema::hasColumn('tour_packages', $column)) {
                    $type === 'string'
                        ? $table->string($column)->nullable()
                        : $table->text($column)->nullable();
                }
            }
        });

        foreach (array_keys($serviceFields) as $field) {
            if (Schema::hasColumn('services', $field . '_fil') && Schema::hasColumn('services', $field . '_vi')) {
                DB::table('services')
                    ->whereNull($field . '_vi')
                    ->update([$field . '_vi' => DB::raw($field . '_fil')]);
            }
        }

        foreach (array_keys($packageFields) as $field) {
            if (Schema::hasColumn('tour_packages', $field . '_fil') && Schema::hasColumn('tour_packages', $field . '_vi')) {
                DB::table('tour_packages')
                    ->whereNull($field . '_vi')
                    ->update([$field . '_vi' => DB::raw($field . '_fil')]);
            }
        }
    }

    public function down(): void
    {
        $serviceColumns = collect(['name', 'subtitle', 'marketing_badge', 'description', 'detailed_description'])
            ->map(fn ($field) => $field . '_vi')
            ->filter(fn ($column) => Schema::hasColumn('services', $column))
            ->values()
            ->all();

        if (! empty($serviceColumns)) {
            Schema::table('services', function (Blueprint $table) use ($serviceColumns) {
                $table->dropColumn($serviceColumns);
            });
        }

        $packageColumns = collect(['title', 'subtitle', 'description', 'long_description', 'destination', 'highlights', 'itinerary', 'inclusions', 'exclusions'])
            ->map(fn ($field) => $field . '_vi')
            ->filter(fn ($column) => Schema::hasColumn('tour_packages', $column))
            ->values()
            ->all();

        if (! empty($packageColumns)) {
            Schema::table('tour_packages', function (Blueprint $table) use ($packageColumns) {
                $table->dropColumn($packageColumns);
            });
        }
    }
};
