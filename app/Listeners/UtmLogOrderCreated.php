<?php

namespace App\Listeners;

use App\Events\OrderCreated;
use App\Models\UtmLog;

class UtmLogOrderCreated
{
    public function handle(OrderCreated $event): void
    {
        UtmLog::createWithOrder($event->order);
    }
}
