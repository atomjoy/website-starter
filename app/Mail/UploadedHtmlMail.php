<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class UploadedHtmlMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public string $mailSubject,
        public string $htmlContent,
        public string $userName = ''
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: $this->mailSubject,
            // from: new Address('jeffrey@example.com', 'Jeffrey Way'),
        );
    }

    public function content(): Content
    {
        $html = str_replace('{{$name}}', $this->userName, $this->htmlContent);

        return new Content(
            htmlString: $html,
            // view: 'emails.minimal',
        );
    }
}
