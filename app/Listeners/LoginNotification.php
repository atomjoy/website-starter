<?php

namespace App\Listeners;

use App\Notifications\Messages\UserNotificationMessage;
use App\Notifications\UserNotification;
use Illuminate\Auth\Events\Login;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Log;
use Throwable;

class LoginNotification
{
    public function __construct()
    {
        //
    }

    public function handle(Login $event): void
    {
        try {
            Log::info('User logged', ['user' => $event->user->id ?? null]);

            $msg = new UserNotificationMessage();
            $msg->image('/default/notifications/guardbot.webp');
            $msg->name('GuardBot');
            $msg->link('/blog', 'See blog');
            $msg->title('Login confirmation');
            $msg->content(trans('You are logged in from IP address') . ': ' . request()->ip());

            $event->user->notifyNow(new UserNotification($msg));
        } catch (Throwable $e) {
            report($e);
        }
    }
}
