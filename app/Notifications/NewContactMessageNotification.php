<?php

namespace App\Notifications;

use App\Models\ContactMessage;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class NewContactMessageNotification extends Notification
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
        $mail = new MailMessage;

        if ($message->email) {
            $mail->replyTo($message->email, $message->name ?? null);
        }

        return $mail
            ->subject('New Randot Travel Contact Message')
            ->greeting('New contact message received')
            ->line('A visitor has submitted a message through the Randot Travel website.')
            ->line('Name: ' . ($message->name ?? 'N/A'))
            ->line('Email: ' . ($message->email ?? 'N/A'))
            ->line('Phone: ' . ($message->phone ?? 'N/A'))
            ->line('Company: ' . ($message->company_name ?? 'N/A'))
            ->line('Service: ' . ($message->service ?? 'N/A'))
            ->action('Open Contact Messages', route('admin.messages.index'))
            ->line('Message:')
            ->line($message->message ?? 'No message provided.');
    }
}
