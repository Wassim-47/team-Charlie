<?php

namespace App\Http\Controllers;

use App\Mail\NewTourRequestMail;
use App\Models\TourRequest;
use App\Notifications\TourRequestReceivedNotification;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Notification;

class TourRequestController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        if ($request->filled('website_url')) {
            Log::warning('Tour request honeypot triggered.', [
                'ip' => $request->ip(),
                'user_agent' => $request->userAgent(),
            ]);

            return redirect()
                ->route('home')
                ->with('success', 'Your tour request has been sent successfully.');
        }

        if (! auth()->check()) {
            return redirect()
                ->route('login')
                ->with('error', 'Please log in before sending a tour request.');
        }

        $activeRequestsCount = TourRequest::query()
            ->where('user_id', auth()->id())
            ->whereNull('client_deleted_at')
            ->whereIn('status', ['pending', 'viewed'])
            ->count();

        if ($activeRequestsCount >= 2) {
            return redirect()
                ->route('home')
                ->with('error', 'You already have 2 active requests. Please wait until one is approved or delete one request before sending another.');
        }

        $data = $request->validate([
            'type' => ['required', 'in:normal_package,tailor_made,vip'],
            'tour_package_id' => ['nullable', 'exists:tour_packages,id'],
            'name' => ['required', 'string', 'max:150'],
            'email' => ['required', 'email', 'max:150'],
            'phone' => ['nullable', 'string', 'max:60'],
            'company_name' => ['nullable', 'string', 'max:150'],
            'destination' => ['nullable', 'string', 'max:150'],
            'travelers_count' => ['nullable', 'integer', 'min:1'],
            'preferred_dates' => ['nullable', 'string', 'max:150'],
            'preferred_date' => ['nullable', 'date'],
            'budget_range' => ['nullable', 'string', 'max:150'],
            'message' => ['nullable', 'string', 'max:5000'],
            'vip_desires' => ['nullable', 'string', 'max:5000'],
            'phone_country_code' => ['nullable', 'string', 'max:10'],
            'phone_number' => ['nullable', 'string', 'max:60'],
            'currency' => ['nullable', 'string', 'max:10'],
            'budget_min' => ['nullable', 'numeric', 'min:0'],
            'budget_max' => ['nullable', 'numeric', 'min:0'],
        ]);

        if ($request->filled('phone_country_code') || $request->filled('phone_number')) {
            $data['phone'] = trim(($request->input('phone_country_code') ?? '') . ' ' . ($request->input('phone_number') ?? ''));
        }

        if ($request->filled('preferred_date')) {
            $data['preferred_dates'] = Carbon::parse($request->input('preferred_date'))->format('d/m/Y');
        }

        if ($request->filled('currency') || $request->filled('budget_min') || $request->filled('budget_max')) {
            $currency = $request->input('currency', '$');
            $min = $request->input('budget_min');
            $max = $request->input('budget_max');

            if ($min && $max) {
                $data['budget_range'] = $currency . $min . ' - ' . $currency . $max;
            } elseif ($min) {
                $data['budget_range'] = 'From ' . $currency . $min;
            } elseif ($max) {
                $data['budget_range'] = 'Up to ' . $currency . $max;
            }
        }

        $data['user_id'] = auth()->id();
        $data['status'] = 'pending';
        $data['needs_security'] = false;
        $data['needs_maids'] = false;
        $data['needs_private_cars'] = false;
        $data['needs_private_jet'] = false;

        unset(
            $data['phone_country_code'],
            $data['phone_number'],
            $data['preferred_date'],
            $data['currency'],
            $data['budget_min'],
            $data['budget_max']
        );

        $tourRequest = TourRequest::create($data);
        $tourRequest->load('package.service');

        try {
            Mail::to(config('mail.admin_notify_email', 'info@randottravel.co.uk'))
                ->send(new NewTourRequestMail($tourRequest));
        } catch (\Throwable $exception) {
            Log::error('Failed to send new tour request admin email.', [
                'request_id' => $tourRequest->id,
                'error' => $exception->getMessage(),
            ]);
        }

        try {
            $clientEmail = $tourRequest->email ?: $tourRequest->user?->email;

            if ($clientEmail) {
                Notification::route('mail', $clientEmail)
                    ->notify(new TourRequestReceivedNotification($tourRequest));
            }
        } catch (\Throwable $exception) {
            Log::error('Tour request client confirmation email failed.', [
                'request_id' => $tourRequest->id,
                'error' => $exception->getMessage(),
            ]);
        }

        return redirect()
            ->route('home')
            ->with('success', 'Your tour request has been sent successfully.');
    }
}
