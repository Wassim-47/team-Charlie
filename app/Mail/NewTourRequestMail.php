<?php

namespace App\Mail;

use App\Models\TourRequest;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class NewTourRequestMail extends Mailable
{
    use Queueable, SerializesModels;

    public TourRequest $tourRequest;

    public function __construct(TourRequest $tourRequest)
    {
        $this->tourRequest = $tourRequest;
    }

    public function build()
    {
        return $this
            ->subject('New Tour Request - Randot Travel')
            ->view('emails.new-tour-request');
    }
}