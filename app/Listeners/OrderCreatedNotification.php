<?php

namespace App\Listeners;

use App\Events\OrderCreated;

class OrderCreatedNotification
{
    public function handle(OrderCreated $event): void
    {
        // $order = $event->order;
        // Mail::to($order->user->email)->send(new OrderCreatedMail($order));
    }
}
