<?php

namespace App\Mail;

use App\Models\Subscriber;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class VerifySubscriberMail extends Mailable
{
    use Queueable, SerializesModels;

    public Subscriber $user;

    public string $url;

    public function __construct(Subscriber $user)
    {
        $this->user = $user;

        $this->url = route('subscribe.verify', ['hash' => $user->hash]);
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: '🎯 Potwierdź adres email',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.subscribers.verify',
        );
    }
}
