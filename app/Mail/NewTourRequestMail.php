<?php

namespace App\Mail;

use App\Models\TourRequest;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class NewTourRequestMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public TourRequest $tourRequest)
    {
        //
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'New ' . $this->tourRequest->typeLabel() . ' - ' . $this->tourRequest->name
        );
    }

    public function content(): Content
    {
        return new Content(
            markdown: 'emails.new-tour-request',
            with: [
                'tourRequest' => $this->tourRequest,
            ]
        );
    }

    public function attachments(): array
    {
        return [];
    }
}