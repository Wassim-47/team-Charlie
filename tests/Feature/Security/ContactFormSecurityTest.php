<?php

use App\Mail\NewContactMessageMail;
use App\Models\ContactMessage;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Notification;

test('contact form saves message and sends exactly one admin email', function () {
    Mail::fake();
    Notification::fake();

    $response = $this->post(route('contact.store'), [
        'name' => 'Visitor Example',
        'email' => 'visitor@example.com',
        'phone' => '+212 600000000',
        'company_name' => 'Visitor Company',
        'service' => 'Corporate Travel',
        'message' => 'We need information about group travel.',
    ]);

    $response->assertRedirect(route('home'));

    $this->assertDatabaseHas('contact_messages', [
        'email' => 'visitor@example.com',
        'service' => 'Corporate Travel',
        'status' => 'new',
    ]);

    Mail::assertSent(NewContactMessageMail::class, 1);
});

test('contact form honeypot blocks bots without saving or sending email', function () {
    Mail::fake();
    Notification::fake();

    $response = $this->post(route('contact.store'), [
        'website_url' => 'https://spam.example',
        'name' => 'Spam Bot',
        'email' => 'bot@example.com',
        'message' => 'Spam',
    ]);

    $response->assertRedirect(route('home'));

    expect(ContactMessage::query()->count())->toBe(0);
    Mail::assertNothingSent();
});

test('contact form is rate limited', function () {
    Mail::fake();
    Notification::fake();

    $payload = [
        'name' => 'Visitor Example',
        'email' => 'visitor@example.com',
        'message' => 'Rate limit test message.',
    ];

    for ($i = 0; $i < 5; $i++) {
        $this->post(route('contact.store'), $payload)->assertRedirect(route('home'));
    }

    $this->post(route('contact.store'), $payload)->assertTooManyRequests();
});
