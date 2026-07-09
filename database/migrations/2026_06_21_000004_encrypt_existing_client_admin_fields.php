<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('users')) {
            return;
        }

        DB::table('users')
            ->where(function ($query) {
                $query->whereNotNull('admin_private_badge')
                    ->orWhereNotNull('admin_private_note');
            })
            ->orderBy('id')
            ->chunkById(100, function ($users) {
                foreach ($users as $user) {
                    $updates = [];

                    foreach (['admin_private_badge', 'admin_private_note'] as $field) {
                        if ($user->{$field} === null || $this->isAlreadyEncrypted($user->{$field})) {
                            continue;
                        }

                        $updates[$field] = Crypt::encryptString($user->{$field});
                    }

                    if (! empty($updates)) {
                        DB::table('users')->where('id', $user->id)->update($updates);
                    }
                }
            });
    }

    public function down(): void
    {
        // Encryption is intentionally not reversed automatically.
    }

    private function isAlreadyEncrypted(string $value): bool
    {
        try {
            Crypt::decryptString($value);
            return true;
        } catch (\Throwable) {
            return false;
        }
    }
};
