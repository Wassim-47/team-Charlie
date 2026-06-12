<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('tour_requests', function (Blueprint $table) {
            $table->foreignId('user_id')
                ->nullable()
                ->after('id')
                ->constrained('users')
                ->nullOnDelete();

            // This replaces VIP checkboxes in the form.
            // Example: "I want private cars, luxury hotels, security, and a private guide."
            $table->text('vip_desires')->nullable()->after('message');

            // Admin can write internal notes later from dashboard.
            $table->text('admin_notes')->nullable()->after('status');

            // Useful for user history.
            $table->timestamp('viewed_at')->nullable()->after('admin_notes');
            $table->timestamp('completed_at')->nullable()->after('viewed_at');
        });
    }

    public function down(): void
    {
        Schema::table('tour_requests', function (Blueprint $table) {
            $table->dropForeign(['user_id']);

            $table->dropColumn([
                'user_id',
                'vip_desires',
                'admin_notes',
                'viewed_at',
                'completed_at',
            ]);
        });
    }
};