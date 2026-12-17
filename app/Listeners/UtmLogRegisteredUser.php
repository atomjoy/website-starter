<?php

namespace App\Listeners;

use Illuminate\Auth\Events\Registered;
use App\Models\UtmLog;

class UtmLogRegisteredUser
{
    public function handle(Registered $event): void
    {
        UtmLog::createWithUser($event->user);
    }
}
