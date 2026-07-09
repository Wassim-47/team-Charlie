<?php

namespace App\Support;

use Illuminate\Notifications\Notifiable;

class AdminEmailNotifiable
{
    use Notifiable;

    public function routeNotificationForMail(): string
    {
        return config('mail.admin_notify_email', 'info@randottravel.co.uk');
    }
}