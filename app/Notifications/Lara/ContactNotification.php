<?php

namespace App\Notifications\Lara;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class ContactNotification extends Notification
{
    use Queueable;

    public function __construct()
    {
        //
    }

    // Database
    public function databaseType(object $notifiable): string
    {
        return 'contact-notification';
    }

    public function via(object $notifiable): array
    {
        return ['mail']; // database
    }

    // Email
    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->salutation('Welcome')
            ->subject('Contact message!')
            ->line('New contact message has been created! (' . config('app.name', 'Website') . ')')
            ->action('Our website', url('/'))
            ->line('Thank you for contact.');
        // ->theme('lara::theme.mini')
        // ->markdown('lara::email.mini', []);
    }

    // Database
    public function toArray(object $notifiable): array
    {
        return [
            //
        ];
    }
}
