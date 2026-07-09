<?php

use App\Models\Service;
use App\Models\User;
use Illuminate\Http\UploadedFile;

function packageUploadTestPayload(array $overrides = []): array
{
    $service = Service::query()->create([
        'name' => 'EU Tours',
        'slug' => 'eu-tours-upload',
        'subtitle' => 'European group routes',
        'description' => 'Corporate European travel service.',
        'sort_order' => 10,
        'is_active' => true,
    ]);

    return array_merge([
        'service_id' => $service->id,
        'title' => 'Safe Package Upload Test',
        'subtitle' => 'Test package',
        'description' => 'Package description used for validation testing.',
        'duration_days' => 8,
        'destination' => 'Europe',
        'price_range' => 'On request',
        'sort_order' => 10,
        'is_active' => 1,
    ], $overrides);
}

test('admin package image upload rejects non image files', function () {
    $admin = User::factory()->create([
        'role' => 'admin',
        'email_verified_at' => now(),
    ]);

    $payload = packageUploadTestPayload([
        'image' => UploadedFile::fake()->create('shell.php', 4, 'text/plain'),
    ]);

    $response = $this
        ->actingAs($admin)
        ->from(route('admin.packages.create'))
        ->post(route('admin.packages.store'), $payload);

    $response
        ->assertRedirect(route('admin.packages.create'))
        ->assertSessionHasErrors('image');
});

test('admin package image upload rejects files larger than two megabytes', function () {
    $admin = User::factory()->create([
        'role' => 'admin',
        'email_verified_at' => now(),
    ]);

    $payload = packageUploadTestPayload([
        'title' => 'Large Image Upload Test',
        'image' => UploadedFile::fake()->image('large.jpg')->size(3072),
    ]);

    $response = $this
        ->actingAs($admin)
        ->from(route('admin.packages.create'))
        ->post(route('admin.packages.store'), $payload);

    $response
        ->assertRedirect(route('admin.packages.create'))
        ->assertSessionHasErrors('image');
});
