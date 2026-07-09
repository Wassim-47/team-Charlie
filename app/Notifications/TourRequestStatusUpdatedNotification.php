<?php

namespace App\Notifications;

use App\Models\TourRequest;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class TourRequestStatusUpdatedNotification extends Notification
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
        $statusLabel = ucfirst(str_replace('_', ' ', $request->status));

        $mail = (new MailMessage)
            ->replyTo(config('mail.admin_notify_email', 'info@randottravel.co.uk'), 'Randot Travel')
            ->subject('Randot Travel request status updated')
            ->greeting('Hello ' . ($request->name ?? 'there') . ',')
            ->line('Your Randot Travel tour request has been updated.')
            ->line('New status: ' . $statusLabel)
            ->line('Selected package: ' . ($package?->title ?? 'No package selected'))
            ->line('Destination: ' . ($request->destination ?? 'N/A'))
            ->line('Preferred dates: ' . ($request->preferred_dates ?? 'N/A'));

        if ($request->client_message) {
            $mail->line('Message from Randot Travel:')
                ->line($request->client_message);
        }

        return $mail
            ->action('View Your Dashboard', route('client.dashboard'))
            ->line('You can reply directly to this email if you need more information.')
            ->line('Randot Travel Ltd');
    }
}
