<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            if (! Schema::hasColumn('users', 'admin_private_badge')) {
                $table->string('admin_private_badge')->nullable()->after('role');
            }

            if (! Schema::hasColumn('users', 'admin_private_note')) {
                $table->text('admin_private_note')->nullable()->after('admin_private_badge');
            }

            if (! Schema::hasColumn('users', 'client_badge')) {
                $table->string('client_badge')->nullable()->after('admin_private_note');
            }
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $columns = [];

            foreach (['admin_private_badge', 'admin_private_note', 'client_badge'] as $column) {
                if (Schema::hasColumn('users', $column)) {
                    $columns[] = $column;
                }
            }

            if (! empty($columns)) {
                $table->dropColumn($columns);
            }
        });
    }
};
