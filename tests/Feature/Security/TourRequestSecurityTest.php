<?php

use App\Mail\NewTourRequestMail;
use App\Models\Service;
use App\Models\TourPackage;
use App\Models\TourRequest;
use App\Models\User;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Notification;

function createSecurityTestPackage(): TourPackage
{
    $service = Service::query()->create([
        'name' => 'EU Tours',
        'slug' => 'eu-tours',
        'subtitle' => 'European group routes',
        'description' => 'Corporate European travel service.',
        'sort_order' => 10,
        'is_active' => true,
    ]);

    return TourPackage::query()->create([
        'service_id' => $service->id,
        'title' => 'Western Europe 8 Days',
        'slug' => 'western-europe-8-days',
        'description' => 'A compact European group route.',
        'duration_days' => 8,
        'destination' => 'Western Europe',
        'sort_order' => 10,
        'is_featured' => true,
        'is_active' => true,
    ]);
}

test('tour request sends exactly one admin email and creates one pending request', function () {
    Mail::fake();
    Notification::fake();

    $client = User::factory()->create(['role' => 'client']);
    $package = createSecurityTestPackage();

    $response = $this->actingAs($client)->post(route('tour-request.store'), [
        'type' => 'normal_package',
        'tour_package_id' => $package->id,
        'name' => 'Client Example',
        'email' => 'client@example.com',
        'phone' => '+212 600000000',
        'company_name' => 'Client Company',
        'destination' => 'France and Spain',
        'travelers_count' => 12,
        'preferred_dates' => 'September 2026',
        'budget_range' => '€8000 - €12000',
        'message' => 'We need a corporate group tour.',
    ]);

    $response->assertRedirect(route('home'));

    $this->assertDatabaseHas('tour_requests', [
        'user_id' => $client->id,
        'tour_package_id' => $package->id,
        'status' => 'pending',
        'email' => 'client@example.com',
    ]);

    Mail::assertSent(NewTourRequestMail::class, 1);
});

test('tour request honeypot blocks bots without saving or sending email', function () {
    Mail::fake();
    Notification::fake();

    $client = User::factory()->create(['role' => 'client']);
    $package = createSecurityTestPackage();

    $response = $this->actingAs($client)->post(route('tour-request.store'), [
        'website_url' => 'https://spam.example',
        'type' => 'normal_package',
        'tour_package_id' => $package->id,
        'name' => 'Spam Bot',
        'email' => 'bot@example.com',
        'message' => 'Spam',
    ]);

    $response->assertRedirect(route('home'));

    expect(TourRequest::query()->count())->toBe(0);
    Mail::assertNothingSent();
});

test('client cannot create more than two active requests', function () {
    Mail::fake();
    Notification::fake();

    $client = User::factory()->create(['role' => 'client']);
    $package = createSecurityTestPackage();

    TourRequest::query()->create([
        'user_id' => $client->id,
        'type' => 'normal_package',
        'tour_package_id' => $package->id,
        'name' => 'Client Example',
        'email' => 'client@example.com',
        'status' => 'pending',
    ]);

    TourRequest::query()->create([
        'user_id' => $client->id,
        'type' => 'normal_package',
        'tour_package_id' => $package->id,
        'name' => 'Client Example',
        'email' => 'client@example.com',
        'status' => 'viewed',
    ]);

    $response = $this->actingAs($client)->post(route('tour-request.store'), [
        'type' => 'normal_package',
        'tour_package_id' => $package->id,
        'name' => 'Client Example',
        'email' => 'client@example.com',
        'message' => 'Third request should be blocked.',
    ]);

    $response->assertRedirect(route('home'));
    $response->assertSessionHas('error');

    expect(TourRequest::query()->count())->toBe(2);
    Mail::assertNothingSent();
});
