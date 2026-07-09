<?php

namespace App\Notifications;

use App\Models\TourRequest;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class TourRequestReceivedNotification extends Notification
{
    use Queueable;

    public function __construct(public TourRequest $tourRequest)
    {
    }

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $request = $this->tourRequest;
        $package = $request->package;

        return (new MailMessage)
            ->replyTo(config('mail.admin_notify_email', 'info@randottravel.co.uk'), 'Randot Travel')
            ->subject('We received your Randot Travel request')
            ->greeting('Hello ' . ($request->name ?? 'there') . ',')
            ->line('Thank you for contacting Randot Travel.')
            ->line('We received your European group tour request and our team will review it soon.')
            ->line('Selected package: ' . ($package?->title ?? 'No package selected'))
            ->line('Destination: ' . ($request->destination ?? 'N/A'))
            ->line('Travelers: ' . ($request->travelers_count ?? 'N/A'))
            ->line('Preferred dates: ' . ($request->preferred_dates ?? 'N/A'))
            ->action('View Your Dashboard', route('client.dashboard'))
            ->line('If you need to add more details, you can reply directly to this email.')
            ->line('Randot Travel Ltd');
    }
}
