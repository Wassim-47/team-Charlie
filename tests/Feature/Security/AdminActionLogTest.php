<?php

use App\Models\AdminActionLog;
use App\Models\User;

test('admin client profile changes are logged', function () {
    $admin = User::factory()->create([
        'role' => 'admin',
        'email_verified_at' => now(),
    ]);

    $client = User::factory()->create([
        'role' => 'client',
        'email_verified_at' => now(),
    ]);

    $response = $this->actingAs($admin)->patch(route('admin.clients.update', $client), [
        'admin_private_badge' => 'Agency partner',
        'admin_private_note' => 'Important client for B2B travel.',
        'client_badge' => 'priority',
    ]);

    $response->assertRedirect();

    $this->assertDatabaseHas('admin_action_logs', [
        'admin_user_id' => $admin->id,
        'action' => 'client.updated',
        'subject_type' => User::class,
        'subject_id' => $client->id,
    ]);

    expect(AdminActionLog::query()->count())->toBe(1);
});
