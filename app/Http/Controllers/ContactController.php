<?php

namespace App\Http\Controllers;

use App\Mail\NewContactMessageMail;
use App\Models\ContactMessage;
use App\Notifications\ContactMessageReceivedNotification;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Notification;

class ContactController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        if ($request->filled('website_url')) {
            Log::warning('Contact form honeypot triggered.', [
                'ip' => $request->ip(),
                'user_agent' => $request->userAgent(),
            ]);

            return redirect()
                ->route('home')
                ->with('success', 'Your message has been sent successfully.');
        }

        $data = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'email' => ['required', 'email', 'max:150'],
            'phone' => ['nullable', 'string', 'max:60'],
            'company_name' => ['nullable', 'string', 'max:150'],
            'service' => ['nullable', 'string', 'max:150'],
            'message' => ['required', 'string', 'max:5000'],
            'phone_country_code' => ['nullable', 'string', 'max:10'],
            'phone_number' => ['nullable', 'string', 'max:60'],
        ]);

        if ($request->filled('phone_country_code') || $request->filled('phone_number')) {
            $data['phone'] = trim(($request->input('phone_country_code') ?? '') . ' ' . ($request->input('phone_number') ?? ''));
        }

        unset($data['phone_country_code'], $data['phone_number']);

        $contactMessage = ContactMessage::create($data);

        try {
            Mail::to(config('mail.admin_notify_email', 'info@randottravel.co.uk'))
                ->send(new NewContactMessageMail($contactMessage));
        } catch (\Throwable $exception) {
            Log::error('Contact message admin email failed.', [
                'contact_message_id' => $contactMessage->id,
                'error' => $exception->getMessage(),
            ]);
        }

        try {
            if ($contactMessage->email) {
                Notification::route('mail', $contactMessage->email)
                    ->notify(new ContactMessageReceivedNotification($contactMessage));
            }
        } catch (\Throwable $exception) {
            Log::error('Contact message client confirmation email failed.', [
                'contact_message_id' => $contactMessage->id,
                'error' => $exception->getMessage(),
            ]);
        }

        return redirect()
            ->route('home')
            ->with('success', 'Your message has been sent successfully.');
    }
}
