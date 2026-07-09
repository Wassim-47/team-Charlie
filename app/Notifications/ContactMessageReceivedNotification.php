<?php

namespace App\Notifications;

use App\Models\ContactMessage;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class ContactMessageReceivedNotification extends Notification
{
    use Queueable;

    public function __construct(public ContactMessage $contactMessage)
    {
    }

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $message = $this->contactMessage;

        return (new MailMessage)
            ->replyTo(config('mail.admin_notify_email', 'info@randottravel.co.uk'), 'Randot Travel')
            ->subject('We received your Randot Travel message')
            ->greeting('Hello ' . ($message->name ?? 'there') . ',')
            ->line('Thank you for contacting Randot Travel.')
            ->line('We received your message and our team will review it soon.')
            ->line('Service: ' . ($message->service ?? 'N/A'))
            ->line('Company: ' . ($message->company_name ?? 'N/A'))
            ->line('If you need to add more details, you can reply directly to this email.')
            ->line('Randot Travel Ltd');
    }
}