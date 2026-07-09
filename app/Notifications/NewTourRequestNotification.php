<?php

namespace App\Notifications;

use App\Models\TourRequest;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class NewTourRequestNotification extends Notification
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

        $mail = new MailMessage;

        if ($request->email) {
            $mail->replyTo($request->email, $request->name ?? null);
        }

        return $mail
            ->subject('New Randot Travel Tour Request')
            ->greeting('New tour request received')
            ->line('A client has submitted a new European group tour request.')
            ->line('Name: ' . ($request->name ?? 'N/A'))
            ->line('Email: ' . ($request->email ?? 'N/A'))
            ->line('Phone: ' . ($request->phone ?? 'N/A'))
            ->line('Company: ' . ($request->company_name ?? 'N/A'))
            ->line('Selected package: ' . ($package?->title ?? 'No package selected'))
            ->line('Destination: ' . ($request->destination ?? 'N/A'))
            ->line('Travelers: ' . ($request->travelers_count ?? 'N/A'))
            ->line('Preferred dates: ' . ($request->preferred_dates ?? 'N/A'))
            ->line('Budget range: ' . ($request->budget_range ?? 'N/A'))
            ->action('Open Admin Dashboard', route('admin.requests.index'))
            ->line('Message:')
            ->line($request->message ?? 'No message provided.');
    }
}
