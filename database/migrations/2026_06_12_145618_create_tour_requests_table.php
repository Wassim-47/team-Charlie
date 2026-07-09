<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tour_requests', function (Blueprint $table) {
            $table->id();

            // normal_package, tailor_made, vip
            $table->string('type');

            $table->foreignId('tour_package_id')
                ->nullable()
                ->constrained('tour_packages')
                ->nullOnDelete();

            $table->string('name');
            $table->string('email');
            $table->string('phone')->nullable();
            $table->string('company_name')->nullable();

            $table->string('destination')->nullable();
            $table->integer('travelers_count')->nullable();
            $table->string('preferred_dates')->nullable();
            $table->string('budget_range')->nullable();

            $table->text('message')->nullable();

            $table->boolean('needs_security')->default(false);
            $table->boolean('needs_maids')->default(false);
            $table->boolean('needs_private_cars')->default(false);
            $table->boolean('needs_private_jet')->default(false);

            $table->string('status')->default('pending');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tour_requests');
    }
};